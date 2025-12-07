<?php
/**
 * Peserta Module Controller
 * Handle module viewing and completion
 */

class PesertaModuleController extends Controller {
    private $modulModel;
    private $pendaftaranModel;
    private $kursusModel;
    
    public function __construct() {
        if (!Auth::isPeserta()) {
            redirect(base_url('/login'));
            exit;
        }
        
        $this->modulModel = new Modul();
        $this->pendaftaranModel = new Pendaftaran();
        $this->kursusModel = new Kursus();
    }
    
    /**
     * View module content
     */
    /**
     * View module content
     */
    public function show($moduleId) {
        $module = $this->modulModel->find($moduleId);
        
        if (!$module) {
            Session::flash('error', 'Modul tidak ditemukan');
            redirect(base_url('/peserta/courses'));
            exit;
        }
        
        // Check if user can access this module
        if (!$this->canAccessModule($moduleId)) {
            $this->view('peserta/module/locked', [
                'module' => $module,
                'reason' => $this->getAccessDeniedReason($moduleId)
            ]);
            return;
        }
        
        // Get course info
        $course = $this->kursusModel->find($module['id_kursus']);
        
        // Get all modules in course for navigation
        $allModules = $this->modulModel->where('id_kursus', $module['id_kursus'], 'urutan ASC');
        
        // Find previous and next module
        $currentIndex = array_search($moduleId, array_column($allModules, 'id_modul'));
        $previousModule = $currentIndex > 0 ? $allModules[$currentIndex - 1] : null;
        $nextModule = $currentIndex < count($allModules) - 1 ? $allModules[$currentIndex + 1] : null;
        
        // Get module access record
        $accessRecord = $this->getModuleAccess($moduleId);
        
        // Update last accessed
        $this->updateLastAccessed($moduleId);
        
        // Get quiz for this module if exists
        $quiz = $this->getModuleQuiz($moduleId);
        
        $this->view('peserta/module/view', [
            'module' => $module,
            'course' => $course,
            'allModules' => $allModules,
            'previousModule' => $previousModule,
            'nextModule' => $nextModule,
            'accessRecord' => $accessRecord,
            'quiz' => $quiz,
            'isCompleted' => $accessRecord && $accessRecord['is_completed']
        ]);
    }
    
    /**
     * Mark module as complete
     */
    public function complete($moduleId) {
        $this->validateCsrf();
        
        if (!$this->canAccessModule($moduleId)) {
            Session::flash('error', 'Anda tidak memiliki akses ke modul ini');
            redirect(base_url('/peserta/courses'));
            exit;
        }
        
        $module = $this->modulModel->find($moduleId);
        $timeSpent = $this->input('time_spent', 0);
        
        // Mark module as complete
        $this->markModuleComplete(Auth::id(), $moduleId, $timeSpent);
        
        // Award points
        $this->awardPoints(Auth::id(), $module['poin_modul']);
        
        // Update course progress
        $this->updateCourseProgress(Auth::id(), $module['id_kursus']);
        
        // Check if course is now 100% complete
        $progress = $this->calculateCourseProgress(Auth::id(), $module['id_kursus']);
        
        if ($progress >= 100) {
            $this->handleCourseCompletion(Auth::id(), $module['id_kursus']);
        }
        
        Session::flash('success', 'Modul selesai! +' . $module['poin_modul'] . ' poin');
        
        // Redirect to next module or course page
        $nextModule = $this->getNextModule($moduleId);
        if ($nextModule) {
            redirect(base_url('/peserta/module/' . $nextModule['id_modul']));
        } else {
            redirect(base_url('/peserta/courses'));
        }
    }
    
    /**
     * Download module file
     */
    public function downloadFile($moduleId) {
        if (!$this->canAccessModule($moduleId)) {
            Session::flash('error', 'Akses ditolak');
            redirect(base_url('/peserta/courses'));
            exit;
        }
        
        $module = $this->modulModel->find($moduleId);
        
        if (!$module || !$module['file_path']) {
            Session::flash('error', 'File tidak ditemukan');
            redirect(base_url('/peserta/module/' . $moduleId));
            exit;
        }
        
        $filePath = PUBLIC_PATH . '/uploads/modules/' . $module['file_path'];
        
        if (!file_exists($filePath)) {
            Session::flash('error', 'File tidak ditemukan di server');
            redirect(base_url('/peserta/module/' . $moduleId));
            exit;
        }
        
        // Force download
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="' . basename($module['file_path']) . '"');
        header('Content-Length: ' . filesize($filePath));
        readfile($filePath);
        exit;
    }
    
    /**
     * Check if user can access module
     */
    private function canAccessModule($moduleId) {
        $module = $this->modulModel->find($moduleId);
        
        // 1. Check enrollment
        $stmt = $this->pendaftaranModel->query(
            "SELECT * FROM pendaftaran WHERE id_peserta = ? AND id_kursus = ? AND status_verifikasi = 'verified'",
            [Auth::id(), $module['id_kursus']]
        );
        $enrollment = $stmt->fetch();
        
        if (!$enrollment) {
            return false;
        }
        
        // 2. Check if previous module completed (sequential learning)
        $previousModule = $this->getPreviousModule($moduleId);
        if ($previousModule) {
            $previousAccess = $this->getModuleAccess($previousModule['id_modul']);
            if (!$previousAccess || !$previousAccess['is_completed']) {
                return false; // Must complete previous module first
            }
        }
        
        return true;
    }
    
    /**
     * Get access denied reason
     */
    private function getAccessDeniedReason($moduleId) {
        $module = $this->modulModel->find($moduleId);
        
        // Check enrollment
        $stmt = $this->pendaftaranModel->query(
            "SELECT * FROM pendaftaran WHERE id_peserta = ? AND id_kursus = ? AND status_verifikasi = 'verified'",
            [Auth::id(), $module['id_kursus']]
        );
        $enrollment = $stmt->fetch();
        
        if (!$enrollment) {
            return 'Anda belum terdaftar di kursus ini';
        }
        
        // Check previous module
        $previousModule = $this->getPreviousModule($moduleId);
        if ($previousModule) {
            return 'Selesaikan modul "' . $previousModule['nama_modul'] . '" terlebih dahulu';
        }
        
        return 'Akses ditolak';
    }
    
    /**
     * Get module access record
     */
    private function getModuleAccess($moduleId) {
        $sql = "SELECT * FROM akses_modul WHERE id_peserta = ? AND id_modul = ?";
        $stmt = $this->modulModel->query($sql, [Auth::id(), $moduleId]);
        return $stmt->fetch();
    }
    
    /**
     * Update last accessed time
     */
    private function updateLastAccessed($moduleId) {
        $access = $this->getModuleAccess($moduleId);
        
        if ($access) {
            $sql = "UPDATE akses_modul SET tanggal_akses_terakhir = NOW() WHERE id_akses = ?";
            $this->modulModel->query($sql, [$access['id_akses']]);
        } else {
            $sql = "INSERT INTO akses_modul (id_peserta, id_modul, tanggal_akses_pertama, tanggal_akses_terakhir, is_completed)
                    VALUES (?, ?, NOW(), NOW(), 0)";
            $this->modulModel->query($sql, [Auth::id(), $moduleId]);
        }
    }
    
    /**
     * Mark module as complete
     */
    private function markModuleComplete($userId, $moduleId, $timeSpent) {
        $access = $this->getModuleAccess($moduleId);
        
        if ($access && !$access['is_completed']) {
            $sql = "UPDATE akses_modul 
                    SET is_completed = 1, tanggal_selesai = NOW(), waktu_belajar = ?
                    WHERE id_akses = ?";
            $this->modulModel->query($sql, [$timeSpent, $access['id_akses']]);
        }
    }
    
    /**
     * Award points to user
     */
    private function awardPoints($userId, $points) {
        $sql = "UPDATE peserta SET total_poin = total_poin + ? WHERE id_peserta = ?";
        $this->modulModel->query($sql, [$points, $userId]);
        
        // Update level if needed
        Auth::updateLevel();
    }
    
    /**
     * Update course progress
     */
    private function updateCourseProgress($userId, $courseId) {
        $progress = $this->calculateCourseProgress($userId, $courseId);
        
        $sql = "UPDATE pendaftaran SET progress_belajar = ? 
                WHERE id_peserta = ? AND id_kursus = ?";
        $this->modulModel->query($sql, [$progress, $userId, $courseId]);
    }
    
    /**
     * Calculate course progress
     */
    private function calculateCourseProgress($userId, $courseId) {
        $sql = "SELECT COUNT(*) as total FROM modul WHERE id_kursus = ?";
        $total = $this->modulModel->query($sql, [$courseId])->fetch()['total'];
        
        $sql = "SELECT COUNT(*) as completed 
                FROM akses_modul am
                JOIN modul m ON am.id_modul = m.id_modul
                WHERE am.id_peserta = ? AND m.id_kursus = ? AND am.is_completed = 1";
        $completed = $this->modulModel->query($sql, [$userId, $courseId])->fetch()['completed'];
        
        if ($total == 0) return 0;
        return ($completed / $total) * 100;
    }
    
    /**
     * Handle course completion
     */
    private function handleCourseCompletion($userId, $courseId) {
        // Update completion date
        $sql = "UPDATE pendaftaran SET tanggal_selesai = NOW() WHERE id_peserta = ? AND id_kursus = ?";
        $this->modulModel->query($sql, [$userId, $courseId]);
        
        // Generate certificate (will be implemented in certificate feature)
        // generateCertificate($userId, $courseId);
        
        // Award completion badge (will be implemented in gamification feature)
        // checkBadgeEligibility($userId);
        
        // Send notification
        $course = $this->kursusModel->find($courseId);
        Session::flash('success', 'Selamat! Anda telah menyelesaikan kursus: ' . $course['nama_kursus']);
    }
    
    /**
     * Get previous module
     */
    private function getPreviousModule($moduleId) {
        $module = $this->modulModel->find($moduleId);
        
        $sql = "SELECT * FROM modul 
                WHERE id_kursus = ? AND urutan < ? 
                ORDER BY urutan DESC LIMIT 1";
        
        $stmt = $this->modulModel->query($sql, [$module['id_kursus'], $module['urutan']]);
        return $stmt->fetch();
    }
    
    /**
     * Get next module
     */
    private function getNextModule($moduleId) {
        $module = $this->modulModel->find($moduleId);
        
        $sql = "SELECT * FROM modul 
                WHERE id_kursus = ? AND urutan > ? 
                ORDER BY urutan ASC LIMIT 1";
        
        $stmt = $this->modulModel->query($sql, [$module['id_kursus'], $module['urutan']]);
        return $stmt->fetch();
    }
    
    /**
     * Get quiz for module
     */
    private function getModuleQuiz($moduleId) {
        $sql = "SELECT * FROM kuis WHERE id_modul = ? AND is_active = 1 LIMIT 1";
        $stmt = $this->modulModel->query($sql, [$moduleId]);
        return $stmt->fetch();
    }
}
