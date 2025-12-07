<?php
/**
 * AdminCertificateController - Manage certificates in admin panel
 */

class AdminCertificateController extends Controller {
    private $sertifikatModel;
    private $pendaftaranModel;
    
    public function __construct() {
        // Check if user is admin
        if (!Auth::isAdmin()) {
            redirect(base_url('/login'));
            exit;
        }
        
        $this->sertifikatModel = new Sertifikat();
        $this->pendaftaranModel = new Pendaftaran();
    }
    
    /**
     * List all certificates
     */
    public function index() {
        $status = $this->query('status');
        
        $sql = "SELECT s.*, p.id_peserta, p.id_kursus, p.progress_belajar, p.poin_terkumpul,
                k.nama_kursus, pes.nama as nama_peserta, pes.email,
                peng.nama as nama_pengajar
                FROM sertifikat s
                JOIN pendaftaran p ON s.id_pendaftaran = p.id_pendaftaran
                JOIN kursus k ON p.id_kursus = k.id_kursus
                JOIN peserta pes ON p.id_peserta = pes.id_peserta
                JOIN pengajar peng ON k.id_pengajar = peng.id_pengajar
                WHERE 1=1";
        
        $params = [];
        
        if ($status) {
            $sql .= " AND s.status = ?";
            $params[] = $status;
        }
        
        $sql .= " ORDER BY s.tanggal_dibuat DESC";
        
        $stmt = $this->sertifikatModel->query($sql, $params);
        $certificates = $stmt->fetchAll();
        
        // Get completed enrollments without certificates for potential issuance
        $sqlPending = "SELECT p.*, k.nama_kursus, pes.nama as nama_peserta, pes.email
                      FROM pendaftaran p
                      JOIN kursus k ON p.id_kursus = k.id_kursus
                      JOIN peserta pes ON p.id_peserta = pes.id_peserta
                      WHERE p.progress_belajar >= 100
                      AND p.status_verifikasi = 'verified'
                      AND NOT EXISTS (
                          SELECT 1 FROM sertifikat s WHERE s.id_pendaftaran = p.id_pendaftaran
                      )
                      ORDER BY p.tanggal_daftar DESC
                      LIMIT 10";
        
        $stmtPending = $this->pendaftaranModel->query($sqlPending);
        $pendingEnrollments = $stmtPending->fetchAll();
        
        $this->view('admin/certificates/index', [
            'certificates' => $certificates,
            'pendingEnrollments' => $pendingEnrollments,
            'currentStatus' => $status
        ]);
    }
    
    /**
     * Show certificate details
     */
    public function show($id) {
        $certificate = $this->sertifikatModel->getWithDetails($id);
        
        if (!$certificate) {
            Session::flash('error', 'Sertifikat tidak ditemukan');
            redirect(base_url('/admin/certificates'));
            exit;
        }
        
        $this->view('admin/certificates/show', [
            'certificate' => $certificate
        ]);
    }
    
    /**
     * Issue certificate for an enrollment
     */
    public function issue($id) {
        $this->validateCsrf();
        
        // $id is enrollment ID, not certificate ID
        $enrollment = $this->pendaftaranModel->find($id);
        
        if (!$enrollment) {
            Session::flash('error', 'Pendaftaran tidak ditemukan');
            redirect(base_url('/admin/certificates'));
            exit;
        }
        
        // Check if enrollment is completed
        if ($enrollment['progress_belajar'] < 100) {
            Session::flash('error', 'Kursus belum selesai. Progress harus 100%');
            redirect(base_url('/admin/certificates'));
            exit;
        }
        
        // Check if certificate already exists
        if ($this->sertifikatModel->enrollmentHasCertificate($id)) {
            Session::flash('error', 'Sertifikat untuk pendaftaran ini sudah ada');
            redirect(base_url('/admin/certificates'));
            exit;
        }
        
        // Generate certificate number
        $certNumber = $this->sertifikatModel->generateCertificateNumber();
        
        // Create certificate
        $data = [
            'id_pendaftaran' => $id,
            'nomor_sertifikat' => $certNumber,
            'tanggal_terbit' => date('Y-m-d'),
            'status' => 'issued'
        ];
        
        if ($this->sertifikatModel->create($data)) {
            Session::flash('success', 'Sertifikat berhasil diterbitkan');
        } else {
            Session::flash('error', 'Gagal menerbitkan sertifikat');
        }
        
        redirect(base_url('/admin/certificates'));
    }
}

