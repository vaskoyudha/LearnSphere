<?php
/**
 * Admin Dashboard Controller
 */

class AdminDashboardController extends Controller {
    private $pesertaModel;
    private $pengajarModel;
    private $kursusModel;
    
    public function __construct() {
        // Check if user is admin
        if (!Auth::isAdmin()) {
            redirect(base_url('/login'));
            exit;
        }
        
        $this->pesertaModel = new Peserta();
        $this->pengajarModel = new Pengajar();
        $this->kursusModel = new Kursus();
    }
    
    /**
     * Admin Dashboard
     */
    public function index() {
        // Get statistics
        $stats = [
            'total_peserta' => $this->pesertaModel->count(),
            'total_pengajar' => $this->pengajarModel->count(),
            'total_kursus' => $this->kursusModel->count(),
            'total_kursus_published' => $this->kursusModel->count("status = 'published'"),
        ];
        
        // Get recent courses
        $recentCourses = $this->kursusModel->query(
            "SELECT k.*, p.nama as nama_pengajar 
             FROM kursus k 
             JOIN pengajar p ON k.id_pengajar = p.id_pengajar 
             ORDER BY k.tanggal_dibuat DESC 
             LIMIT 5"
        )->fetchAll();
        
        // Get recent students
        $recentStudents = $this->pesertaModel->query(
            "SELECT * FROM peserta ORDER BY tanggal_daftar DESC LIMIT 5"
        )->fetchAll();
        
        // Get pending enrollments
        $pendaftaranModel = new Pendaftaran();
        $pendingEnrollments = $pendaftaranModel->query(
            "SELECT pend.*, p.nama as nama_peserta, k.nama_kursus 
             FROM pendaftaran pend
             JOIN peserta p ON pend.id_peserta = p.id_peserta
             JOIN kursus k ON pend.id_kursus = k.id_kursus
             WHERE pend.status_verifikasi = 'pending'
             ORDER BY pend.tanggal_daftar DESC
             LIMIT 5"
        )->fetchAll();
        
        $this->view('admin/dashboard', [
            'stats' => $stats,
            'recentCourses' => $recentCourses,
            'recentStudents' => $recentStudents,
            'pendingEnrollments' => $pendingEnrollments
        ]);
    }
}
