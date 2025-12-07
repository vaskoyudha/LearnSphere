<?php
/**
 * Pengajar Course Controller
 * Handle instructor's course management
 */

class PengajarCourseController extends Controller {
    private $kursusModel;
    private $modulModel;
    private $kategoriModel;
    
    public function __construct() {
        // Check if user is pengajar
        if (!Auth::isPengajar()) {
            redirect(base_url('/login'));
            exit;
        }
        
        $this->kursusModel = new Kursus();
        $this->modulModel = new Modul();
        $this->kategoriModel = new Kategori();
    }
    
    /**
     * List instructor's courses
     */
    public function index() {
        $instructorId = Auth::id();
        
        // Get all courses by this instructor
        $courses = $this->kursusModel->where('id_pengajar', $instructorId, 'tanggal_dibuat DESC');
        
        // Get statistics for each course
        foreach ($courses as &$course) {
            // Count modules
            $course['total_modules'] = $this->modulModel->count("id_kursus = {$course['id_kursus']}");
            
            // Count students
            $sql = "SELECT COUNT(DISTINCT id_peserta) as total 
                    FROM pendaftaran 
                    WHERE id_kursus = ? AND status_verifikasi = 'verified'";
            $stmt = $this->kursusModel->query($sql, [$course['id_kursus']]);
            $result = $stmt->fetch();
            $course['total_students'] = $result['total'] ?? 0;
            
            // Calculate revenue
            $sql = "SELECT COALESCE(SUM(t.jumlah_pembayaran), 0) as total
                    FROM transaksi t
                    JOIN pendaftaran pend ON t.id_pendaftaran = pend.id_pendaftaran
                    WHERE pend.id_kursus = ? AND t.status_pembayaran = 'verified'";
            $stmt = $this->kursusModel->query($sql, [$course['id_kursus']]);
            $result = $stmt->fetch();
            $course['revenue'] = $result['total'] ?? 0;
        }
        
        $this->view('pengajar/courses/index', [
            'courses' => $courses
        ]);
    }
    
    /**
     * Show create course form
     */
    public function create() {
        $categories = $this->kategoriModel->all();
        
        $this->view('pengajar/courses/create', [
            'categories' => $categories
        ]);
    }
    
    /**
     * Store new course
     */
    public function store() {
        $this->validateCsrf();
        
        $data = [
            'nama_kursus' => $this->input('nama_kursus'),
            'deskripsi' => $this->input('deskripsi'),
            'id_kategori' => $this->input('id_kategori'),
            'id_pengajar' => Auth::id(),
            'harga' => $this->input('harga', 0),
            'tingkat_kesulitan' => $this->input('tingkat_kesulitan'),
            'poin_kursus' => $this->input('poin_kursus', 50),
            'durasi_menit' => $this->input('durasi_menit', 0),
            'status' => 'draft'
        ];
        
        // Handle thumbnail upload
        if (isset($_FILES['thumbnail']) && $_FILES['thumbnail']['error'] === 0) {
            $uploadDir = PUBLIC_PATH . '/assets/uploads/courses/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            
            $filename = time() . '_' . $_FILES['thumbnail']['name'];
            $filepath = $uploadDir . $filename;
            
            if (move_uploaded_file($_FILES['thumbnail']['tmp_name'], $filepath)) {
                $data['gambar_thumbnail'] = $filename;
            }
        }
        
        $courseId = $this->kursusModel->create($data);
        
        if ($courseId) {
            Session::flash('success', 'Kursus berhasil dibuat!');
            redirect(base_url('/pengajar/courses'));
        } else {
            Session::flash('error', 'Gagal membuat kursus');
            redirect(base_url('/pengajar/courses/create'));
        }
    }
    
    /**
     * Show edit course form
     */
    public function edit($id) {
        $course = $this->kursusModel->find($id);
        
        // Check ownership
        if ($course['id_pengajar'] != Auth::id()) {
            Session::flash('error', 'Akses ditolak');
            redirect(base_url('/pengajar/courses'));
            exit;
        }
        
        $categories = $this->kategoriModel->all();
        
        $this->view('pengajar/courses/edit', [
            'course' => $course,
            'categories' => $categories
        ]);
    }
    
    /**
     * Update course
     */
    public function update($id) {
        $this->validateCsrf();
        
        $course = $this->kursusModel->find($id);
        
        // Check ownership
        if ($course['id_pengajar'] != Auth::id()) {
            $this->json(['error' => 'Akses ditolak'], 403);
        }
        
        $data = [
            'nama_kursus' => $this->input('nama_kursus'),
            'deskripsi' => $this->input('deskripsi'),
            'id_kategori' => $this->input('id_kategori'),
            'harga' => $this->input('harga'),
            'tingkat_kesulitan' => $this->input('tingkat_kesulitan'),
            'poin_kursus' => $this->input('poin_kursus'),
            'durasi_menit' => $this->input('durasi_menit')
        ];
        
        // Handle thumbnail upload
        if (isset($_FILES['thumbnail']) && $_FILES['thumbnail']['error'] === 0) {
            $uploadDir = PUBLIC_PATH . '/assets/uploads/courses/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            
            $filename = time() . '_' . $_FILES['thumbnail']['name'];
            $filepath = $uploadDir . $filename;
            
            if (move_uploaded_file($_FILES['thumbnail']['tmp_name'], $filepath)) {
                $data['gambar_thumbnail'] = $filename;
                
                // Delete old thumbnail
                if ($course['gambar_thumbnail'] && file_exists($uploadDir . $course['gambar_thumbnail'])) {
                    unlink($uploadDir . $course['gambar_thumbnail']);
                }
            }
        }
        
        if ($this->kursusModel->update($id, $data)) {
            Session::flash('success', 'Kursus berhasil diupdate!');
        } else {
            Session::flash('error', 'Gagal mengupdate kursus');
        }
        
        redirect(base_url('/pengajar/courses'));
    }
    
    /**
     * Delete course
     */
    public function delete() {
        $this->validateCsrf();
        
        $id = $this->input('id');
        $course = $this->kursusModel->find($id);
        
        // Check ownership
        if ($course['id_pengajar'] != Auth::id()) {
            $this->json(['error' => 'Akses ditolak'], 403);
        }
        
        if ($this->kursusModel->delete($id)) {
            Session::flash('success', 'Kursus berhasil dihapus');
        } else {
            Session::flash('error', 'Gagal menghapus kursus');
        }
        
        redirect(base_url('/pengajar/courses'));
    }
    
    /**
     * View course details with modules
     */
    public function show($id) {
        $course = $this->kursusModel->getWithDetails($id);
        
        // Check ownership
        if ($course['id_pengajar'] != Auth::id()) {
            Session::flash('error', 'Akses ditolak');
            redirect(base_url('/pengajar/courses'));
            exit;
        }
        
        // Get modules
        $modules = $this->modulModel->where('id_kursus', $id, 'urutan ASC');
        
        $this->view('pengajar/courses/show', [
            'course' => $course,
            'modules' => $modules
        ]);
    }
}
