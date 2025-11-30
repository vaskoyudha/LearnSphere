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
}
