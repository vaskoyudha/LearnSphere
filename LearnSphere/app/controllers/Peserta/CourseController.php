<?php
/**
 * Peserta Course Controller
 */

class PesertaCourseController extends Controller {
    private $pendaftaranModel;
    private $kursusModel;
    
    public function __construct() {
        if (!Auth::isPeserta()) {
            redirect(base_url('/login'));
            exit;
        }
        
        $this->pendaftaranModel = new Pendaftaran();
        $this->kursusModel = new Kursus();
    }
    
    /**
     * My Courses Page
     */
    public function index() {
        $userId = Auth::id();
        
        // Get all enrolled courses
        $enrolledCourses = $this->pendaftaranModel->getUserEnrollments($userId);
        
        // Separate by status
        $activeCourses = array_filter($enrolledCourses, function($course) {
            return $course['progress_belajar'] < 100 && $course['status_verifikasi'] === 'verified';
        });
        
        $completedCourses = array_filter($enrolledCourses, function($course) {
            return $course['progress_belajar'] >= 100;
        });
        
        $pendingCourses = array_filter($enrolledCourses, function($course) {
            return $course['status_verifikasi'] === 'pending';
        });
        
        $this->view('peserta/courses/index', [
            'activeCourses' => $activeCourses,
            'completedCourses' => $completedCourses,
            'pendingCourses' => $pendingCourses
        ]);
    }
    
    /**
     * Badges page - show earned badges
     */
    public function badges() {
        $userId = Auth::id();
        $badgeModel = new Badge();
        
        // Get user's badges
        $sql = "SELECT b.*, pb.tanggal_diperoleh
                FROM pencapaian_badge pb
                JOIN badge b ON pb.id_badge = b.id_badge
                WHERE pb.id_peserta = ?
                ORDER BY pb.tanggal_diperoleh DESC";
        
        $stmt = $badgeModel->query($sql, [$userId]);
        $earnedBadges = $stmt->fetchAll();
        
        // Get all available badges
        $allBadges = $badgeModel->where('is_active', 1);
        
        $this->view('peserta/badges', [
            'earnedBadges' => $earnedBadges,
            'allBadges' => $allBadges
        ]);
    }
    
    /**
     * Certificates page - show earned certificates
     */
    public function certificates() {
        $userId = Auth::id();
        
        // Get completed courses
        $sql = "SELECT k.*, p.progress_belajar, p.poin_terkumpul, p.tanggal_daftar,
                peng.nama as nama_pengajar
                FROM pendaftaran p
                JOIN kursus k ON p.id_kursus = k.id_kursus
                JOIN pengajar peng ON k.id_pengajar = peng.id_pengajar
                WHERE p.id_peserta = ? 
                AND p.progress_belajar >= 100
                AND p.status_verifikasi = 'verified'
                ORDER BY p.tanggal_daftar DESC";
        
        $stmt = $this->kursusModel->query($sql, [$userId]);
        $completedCourses = $stmt->fetchAll();
        
        $this->view('peserta/certificates', [
            'completedCourses' => $completedCourses
        ]);
    }
    
    /**
     * Course learning page - display course content and modules
     */
    public function learn($courseId) {
        $userId = Auth::id();
        
        // Check if user is enrolled
        $sql = "SELECT pend.*, k.*, p.nama as nama_pengajar
                FROM pendaftaran pend
                JOIN kursus k ON pend.id_kursus = k.id_kursus
                JOIN pengajar p ON k.id_pengajar = p.id_pengajar
                WHERE pend.id_peserta = ? AND pend.id_kursus = ?";
        
        $stmt = $this->kursusModel->query($sql, [$userId, $courseId]);
        $enrollment = $stmt->fetch();
        
        if (!$enrollment) {
            Session::flash('error', 'Anda belum terdaftar di kursus ini');
            redirect(base_url('/courses'));
            exit;
        }
        
        // Get course modules
        $modulModel = new Modul();
        $modules = $modulModel->where('id_kursus', $courseId, 'urutan ASC');
        
        // Get user progress for each module
        foreach ($modules as &$module) {
            $progressSql = "SELECT * FROM progress_modul 
                           WHERE id_modul = ? AND id_pendaftaran = ?";
            $progressStmt = $modulModel->query($progressSql, [$module['id_modul'], $enrollment['id_pendaftaran']]);
            $module['progress'] = $progressStmt->fetch();
        }
        
        $this->view('peserta/courses/learn', [
            'course' => $enrollment,
            'modules' => $modules,
            'enrollment' => $enrollment
        ]);
    }

    /**
     * Enroll in a course
     */
    public function enroll($courseId) {
        $userId = Auth::id();
        
        // Check if course exists
        $course = $this->kursusModel->find($courseId);
        if (!$course) {
            Session::flash('error', 'Kursus tidak ditemukan');
            redirect(base_url('/courses'));
            exit;
        }
        
        // Check if already enrolled
        $sql = "SELECT * FROM pendaftaran WHERE id_peserta = ? AND id_kursus = ?";
        $stmt = $this->pendaftaranModel->query($sql, [$userId, $courseId]);
        $existingEnrollment = $stmt->fetch();
        
        if ($existingEnrollment) {
            Session::flash('info', 'Anda sudah terdaftar di kursus ini');
            redirect(base_url('/peserta/courses/' . $courseId . '/learn'));
            exit;
        }
        
        // Create enrollment
        $data = [
            'id_peserta' => $userId,
            'id_kursus' => $courseId,
            'tanggal_daftar' => date('Y-m-d'),
            'status_verifikasi' => 'verified', // Auto-verify for now (or check price)
            'progress_belajar' => 0,
            'poin_terkumpul' => 0
        ];
        
        // If course is paid, set status to pending (logic can be expanded)
        if ($course['harga'] > 0) {
            $data['status_verifikasi'] = 'pending';
            $message = 'Pendaftaran berhasil! Silakan selesaikan pembayaran.';
            $redirectUrl = base_url('/peserta/courses'); // Or payment page
        } else {
            $message = 'Berhasil mendaftar kursus!';
            $redirectUrl = base_url('/peserta/courses/' . $courseId . '/learn');
        }
        
        if ($this->pendaftaranModel->create($data)) {
            // Update course student count
            $newCount = $course['jumlah_peserta'] + 1;
            $this->kursusModel->update($courseId, ['jumlah_peserta' => $newCount]);
            
            Session::flash('success', $message);
            redirect($redirectUrl);
        } else {
            Session::flash('error', 'Gagal mendaftar kursus');
            redirect(base_url('/course/' . $courseId));
        }
    }
}
