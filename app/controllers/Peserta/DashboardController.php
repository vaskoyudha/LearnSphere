<?php
/**
 * Peserta Dashboard Controller
 */

class PesertaDashboardController extends Controller {
    private $pesertaModel;
    private $pendaftaranModel;
    private $badgeModel;
    
    public function __construct() {
        // Check if user is peserta
        if (!Auth::isPeserta()) {
            redirect(base_url('/login'));
            exit;
        }
        
        $this->pesertaModel = new Peserta();
        $this->pendaftaranModel = new Pendaftaran();
        $this->badgeModel = new Badge();
    }
    
    /**
     * Student Dashboard
     */
    public function index() {
        $userId = Auth::id();
        
        // Get student data with stats
        $student = $this->pesertaModel->getWithStats($userId);
        
        // Get enrolled courses
        $enrolledCourses = $this->pendaftaranModel->getUserEnrollments($userId);
        
        // Get user badges
        $userBadges = $this->getUserBadges($userId);
        
        // Get recent activity
        $recentActivity = $this->getRecentActivity($userId);
        
        // Calculate next level points
        $nextLevelPoints = $this->calculateNextLevel($student['total_poin']);
        
        $this->view('peserta/dashboard', [
            'student' => $student,
            'enrolledCourses' => $enrolledCourses,
            'userBadges' => $userBadges,
            'recentActivity' => $recentActivity,
            'nextLevelPoints' => $nextLevelPoints
        ]);
    }
    
    /**
     * Get user badges
     */
    private function getUserBadges($userId) {
        $sql = "SELECT b.*, pb.tanggal_diperoleh, pb.poin_saat_diperoleh
                FROM badge b
                JOIN pencapaian_badge pb ON b.id_badge = pb.id_badge
                WHERE pb.id_peserta = ?
                ORDER BY pb.tanggal_diperoleh DESC";
        
        $stmt = $this->pesertaModel->query($sql, [$userId]);
        return $stmt->fetchAll();
    }
    
    /**
     * Get recent activity
     */
    private function getRecentActivity($userId) {
        $sql = "SELECT 'module' as type, m.nama_modul as title, am.tanggal_selesai as date
                FROM akses_modul am
                JOIN modul m ON am.id_modul = m.id_modul
                WHERE am.id_peserta = ? AND am.is_completed = 1
                ORDER BY am.tanggal_selesai DESC
                LIMIT 5";
        
        $stmt = $this->pesertaModel->query($sql, [$userId]);
        return $stmt->fetchAll();
    }
    
    /**
     * Calculate next level points needed
     */
    private function calculateNextLevel($currentPoints) {
        if ($currentPoints < 100) {
            return ['next_level' => 'Explorer', 'points_needed' => 100 - $currentPoints];
        } elseif ($currentPoints < 500) {
            return ['next_level' => 'Master', 'points_needed' => 500 - $currentPoints];
        } elseif ($currentPoints < 1000) {
            return ['next_level' => 'Legend', 'points_needed' => 1000 - $currentPoints];
        } else {
            return ['next_level' => 'Legend', 'points_needed' => 0];
        }
    }
}
