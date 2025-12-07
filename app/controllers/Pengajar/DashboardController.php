<?php
/**
 * Pengajar Dashboard Controller
 */

class PengajarDashboardController extends Controller {
    private $pengajarModel;
    private $kursusModel;
    
    public function __construct() {
        // Check if user is pengajar
        if (!Auth::isPengajar()) {
            redirect(base_url('/login'));
            exit;
        }
        
        $this->pengajarModel = new Pengajar();
        $this->kursusModel = new Kursus();
    }
    
    /**
     * Instructor Dashboard
     */
    public function index() {
        $userId = Auth::id();
        
        // Get instructor data with stats
        $instructor = $this->pengajarModel->getWithStats($userId);
        
        // Get instructor courses
        $myCourses = $this->kursusModel->where('id_pengajar', $userId);
        
        // Get recent enrollments
        $recentEnrollments = $this->getRecentEnrollments($userId);
        
        // Calculate total revenue
        $totalRevenue = $this->calculateRevenue($userId);
        
        // Get course stats
        $courseStats = $this->getCourseStats($userId);
        
        $this->view('pengajar/dashboard', [
            'instructor' => $instructor,
            'myCourses' => $myCourses,
            'recentEnrollments' => $recentEnrollments,
            'totalRevenue' => $totalRevenue,
            'courseStats' => $courseStats
        ]);
    }
    
    /**
     * Get recent enrollments for instructor courses
     */
    private function getRecentEnrollments($instructorId) {
        $sql = "SELECT pend.*, p.nama as nama_peserta, k.nama_kursus
                FROM pendaftaran pend
                JOIN peserta p ON pend.id_peserta = p.id_peserta
                JOIN kursus k ON pend.id_kursus = k.id_kursus
                WHERE k.id_pengajar = ?
                ORDER BY pend.tanggal_daftar DESC
                LIMIT 5";
        
        $stmt = $this->pengajarModel->query($sql, [$instructorId]);
        return $stmt->fetchAll();
    }
    
    /**
     * Calculate total revenue from instructor courses
     */
    private function calculateRevenue($instructorId) {
        $sql = "SELECT COALESCE(SUM(t.jumlah_pembayaran), 0) as total
                FROM transaksi t
                JOIN pendaftaran pend ON t.id_pendaftaran = pend.id_pendaftaran
                JOIN kursus k ON pend.id_kursus = k.id_kursus
                WHERE k.id_pengajar = ? AND t.status_pembayaran = 'verified'";
        
        $stmt = $this->pengajarModel->query($sql, [$instructorId]);
        $result = $stmt->fetch();
        return $result['total'] ?? 0;
    }
    
    /**
     * Get course statistics
     */
    private function getCourseStats($instructorId) {
        $sql = "SELECT 
                COUNT(DISTINCT k.id_kursus) as total_courses,
                COUNT(DISTINCT CASE WHEN k.status = 'published' THEN k.id_kursus END) as published_courses,
                COUNT(DISTINCT CASE WHEN k.status = 'draft' THEN k.id_kursus END) as draft_courses,
                COUNT(DISTINCT pend.id_peserta) as total_students
                FROM kursus k
                LEFT JOIN pendaftaran pend ON k.id_kursus = pend.id_kursus AND pend.status_verifikasi = 'verified'
                WHERE k.id_pengajar = ?";
        
        $stmt = $this->pengajarModel->query($sql, [$instructorId]);
        return $stmt->fetch();
    }
    
    /**
     * Students page - list all students enrolled in instructor courses
     */
    public function students() {
        $userId = Auth::id();
        
        // Get all students from instructor courses
        $sql = "SELECT DISTINCT p.*, COUNT(DISTINCT pend.id_kursus) as total_courses_enrolled,
                AVG(pend.progress_belajar) as avg_progress
                FROM peserta p
                JOIN pendaftaran pend ON p.id_peserta = pend.id_peserta
                JOIN kursus k ON pend.id_kursus = k.id_kursus
                WHERE k.id_pengajar = ? AND pend.status_verifikasi = 'verified'
                GROUP BY p.id_peserta
                ORDER BY pend.tanggal_daftar DESC";
        
        $stmt = $this->pengajarModel->query($sql, [$userId]);
        $students = $stmt->fetchAll();
        
        // Get instructor courses for filtering
        $myCourses = $this->kursusModel->where('id_pengajar', $userId);
        
        $this->view('pengajar/students', [
            'students' => $students,
            'courses' => $myCourses
        ]);
    }
    
    /**
     * Revenue page - show earnings and transactions
     */
    public function revenue() {
        $userId = Auth::id();
        
        // Get detailed revenue data
        $sql = "SELECT t.*, k.nama_kursus, p.nama as nama_peserta, pend.tanggal_daftar
                FROM transaksi t
                JOIN pendaftaran pend ON t.id_pendaftaran = pend.id_pendaftaran
                JOIN kursus k ON pend.id_kursus = k.id_kursus
                JOIN peserta p ON pend.id_peserta = p.id_peserta
                WHERE k.id_pengajar = ?
                ORDER BY t.tanggal_dibuat DESC";
        
        $stmt = $this->pengajarModel->query($sql, [$userId]);
        $transactions = $stmt->fetchAll();
        
        // Calculate revenue stats
        $totalRevenue = 0;
        $verifiedRevenue = 0;
        $pendingRevenue = 0;
        
        foreach ($transactions as $t) {
            if ($t['status_pembayaran'] == 'verified') {
                $verifiedRevenue += $t['jumlah_pembayaran'];
            } elseif ($t['status_pembayaran'] == 'pending') {
                $pendingRevenue += $t['jumlah_pembayaran'];
            }
            $totalRevenue += $t['jumlah_pembayaran'];
        }
        
        $this->view('pengajar/revenue', [
            'transactions' => $transactions,
            'totalRevenue' => $totalRevenue,
            'verifiedRevenue' => $verifiedRevenue,
            'pendingRevenue' => $pendingRevenue
        ]);
    }
}
