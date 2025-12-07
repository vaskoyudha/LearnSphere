<?php
/**
 * AdminCourseController - Manage courses in admin panel
 */

class AdminCourseController extends Controller {
    private $kursusModel;
    private $kategoriModel;
    private $pengajarModel;
    
    public function __construct() {
        // Check if user is admin
        if (!Auth::isAdmin()) {
            redirect(base_url('/login'));
            exit;
        }
        
        $this->kursusModel = new Kursus();
        $this->kategoriModel = new Kategori();
        $this->pengajarModel = new Pengajar();
    }
    
    /**
     * List all courses
     */
    public function index() {
        // Get filter parameters
        $status = $this->query('status');
        $kategori = $this->query('kategori');
        $search = $this->query('search');
        
        // Build query
        $sql = "SELECT k.*, 
                p.nama as nama_pengajar,
                kat.nama_kategori,
                COUNT(DISTINCT CASE WHEN pend.status_verifikasi = 'verified' THEN pend.id_peserta END) as jumlah_peserta_aktif
                FROM kursus k
                LEFT JOIN pengajar p ON k.id_pengajar = p.id_pengajar
                LEFT JOIN kategori kat ON k.id_kategori = kat.id_kategori
                LEFT JOIN pendaftaran pend ON k.id_kursus = pend.id_kursus
                WHERE 1=1";
        
        $params = [];
        
        if ($status) {
            $sql .= " AND k.status = ?";
            $params[] = $status;
        }
        
        if ($kategori) {
            $sql .= " AND k.id_kategori = ?";
            $params[] = $kategori;
        }
        
        if ($search) {
            $sql .= " AND (k.nama_kursus LIKE ? OR p.nama LIKE ?)";
            $params[] = "%$search%";
            $params[] = "%$search%";
        }
        
        $sql .= " GROUP BY k.id_kursus ORDER BY k.tanggal_dibuat DESC";
        
        $stmt = $this->kursusModel->query($sql, $params);
        $courses = $stmt->fetchAll();
        
        // Get categories for filter
        $categories = $this->kategoriModel->all();
        
        $this->view('admin/courses/index', [
            'courses' => $courses,
            'categories' => $categories,
            'currentStatus' => $status,
            'currentKategori' => $kategori,
            'currentSearch' => $search
        ]);
    }
    
    /**
     * Show course details
     */
    public function show($id) {
        $course = $this->kursusModel->getWithDetails($id);
        
        if (!$course) {
            Session::flash('error', 'Kursus tidak ditemukan');
            redirect(base_url('/admin/courses'));
            exit;
        }
        
        // Get modules
        $modulModel = new Modul();
        $modules = $modulModel->where('id_kursus', $id);
        
        // Get enrollments
        $pendaftaranModel = new Pendaftaran();
        $sql = "SELECT pend.*, pes.nama as nama_peserta, pes.email
                FROM pendaftaran pend
                JOIN peserta pes ON pend.id_peserta = pes.id_peserta
                WHERE pend.id_kursus = ?
                ORDER BY pend.tanggal_daftar DESC";
        $stmt = $pendaftaranModel->query($sql, [$id]);
        $enrollments = $stmt->fetchAll();
        
        $this->view('admin/courses/show', [
            'course' => $course,
            'modules' => $modules,
            'enrollments' => $enrollments
        ]);
    }
    
    /**
     * Show edit form
     */
    public function edit($id) {
        $course = $this->kursusModel->find($id);
        
        if (!$course) {
            Session::flash('error', 'Kursus tidak ditemukan');
            redirect(base_url('/admin/courses'));
            exit;
        }
        
        $categories = $this->kategoriModel->all();
        $pengajars = $this->pengajarModel->all();
        
        $this->view('admin/courses/edit', [
            'course' => $course,
            'categories' => $categories,
            'pengajars' => $pengajars
        ]);
    }
    
    /**
     * Update course
     */
    public function update($id) {
        $this->validateCsrf();
        
        $data = [
            'nama_kursus' => $this->input('nama_kursus'),
            'deskripsi' => $this->input('deskripsi'),
            'id_kategori' => $this->input('id_kategori'),
            'harga' => $this->input('harga'),
            'tingkat_kesulitan' => $this->input('tingkat_kesulitan'),
            'status' => $this->input('status')
        ];
        
        if ($this->kursusModel->update($id, $data)) {
            Session::flash('success', 'Kursus berhasil diperbarui');
        } else {
            Session::flash('error', 'Gagal memperbarui kursus');
        }
        
        redirect(base_url('/admin/courses/' . $id));
    }
    
    /**
     * Delete course
     */
    public function delete() {
        $this->validateCsrf();
        
        $id = $this->input('id');
        
        if ($this->kursusModel->delete($id)) {
            Session::flash('success', 'Kursus berhasil dihapus');
        } else {
            Session::flash('error', 'Gagal menghapus kursus');
        }
        
        redirect(base_url('/admin/courses'));
    }
}
