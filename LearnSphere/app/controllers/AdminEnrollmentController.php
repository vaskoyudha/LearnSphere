<?php
/**
 * AdminEnrollmentController - Manage enrollments in admin panel
 */

class AdminEnrollmentController extends Controller {
    private $pendaftaranModel;
    private $kursusModel;
    private $pesertaModel;
    
    public function __construct() {
        // Check if user is admin
        if (!Auth::isAdmin()) {
            redirect(base_url('/login'));
            exit;
        }
        
        $this->pendaftaranModel = new Pendaftaran();
        $this->kursusModel = new Kursus();
        $this->pesertaModel = new Peserta();
    }
    
    /**
     * List all enrollments
     */
    public function index() {
        $status = $this->query('status');
        $courseId = $this->query('course');
        
        $sql = "SELECT p.*, k.nama_kursus, pes.nama as nama_peserta, pes.email
                FROM pendaftaran p
                JOIN kursus k ON p.id_kursus = k.id_kursus
                JOIN peserta pes ON p.id_peserta = pes.id_peserta
                WHERE 1=1";
        
        $params = [];
        
        if ($status) {
            $sql .= " AND p.status_verifikasi = ?";
            $params[] = $status;
        }
        
        if ($courseId) {
            $sql .= " AND p.id_kursus = ?";
            $params[] = $courseId;
        }
        
        $sql .= " ORDER BY p.tanggal_daftar DESC";
        
        $stmt = $this->pendaftaranModel->query($sql, $params);
        $enrollments = $stmt->fetchAll();
        
        // Get courses for filter
        $courses = $this->kursusModel->all();
        
        $this->view('admin/enrollments/index', [
            'enrollments' => $enrollments,
            'courses' => $courses,
            'currentStatus' => $status,
            'currentCourse' => $courseId
        ]);
    }
    
    /**
     * Show enrollment details
     */
    public function show($id) {
        $sql = "SELECT p.*, k.nama_kursus, k.harga, pes.nama as nama_peserta, pes.email, pes.telepon,
                pg.nama as nama_pengajar
                FROM pendaftaran p
                JOIN kursus k ON p.id_kursus = k.id_kursus
                JOIN peserta pes ON p.id_peserta = pes.id_peserta
                JOIN pengajar pg ON k.id_pengajar = pg.id_pengajar
                WHERE p.id_pendaftaran = ?";
        
        $stmt = $this->pendaftaranModel->query($sql, [$id]);
        $enrollment = $stmt->fetch();
        
        if (!$enrollment) {
            Session::flash('error', 'Pendaftaran tidak ditemukan');
            redirect(base_url('/admin/enrollments'));
            exit;
        }
        
        // Get transaction info if exists
        // Get transaction info if exists
        $transaksiModel = new Transaksi();
        $transaction = $transaksiModel->getByEnrollmentId($id);
        
        $this->view('admin/enrollments/show', [
            'enrollment' => $enrollment,
            'transaction' => $transaction
        ]);
    }
    
    /**
     * Verify enrollment
     */
    public function verify($id) {
        $this->validateCsrf();
        
        $enrollment = $this->pendaftaranModel->find($id);
        
        if (!$enrollment) {
            Session::flash('error', 'Pendaftaran tidak ditemukan');
            redirect(base_url('/admin/enrollments'));
            exit;
        }
        
        if ($this->pendaftaranModel->update($id, ['status_verifikasi' => 'verified'])) {
            Session::flash('success', 'Pendaftaran berhasil diverifikasi');
        } else {
            Session::flash('error', 'Gagal memverifikasi pendaftaran');
        }
        
        redirect(base_url('/admin/enrollments/' . $id));
    }
}
