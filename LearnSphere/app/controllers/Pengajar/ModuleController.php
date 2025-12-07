<?php
/**
 * Pengajar Module Controller
 * Handle instructor's module management
 */

class PengajarModuleController extends Controller {
    private $modulModel;
    private $kursusModel;
    
    public function __construct() {
        // Check if user is pengajar
        if (!Auth::isPengajar()) {
            redirect(base_url('/login'));
            exit;
        }
        
        $this->modulModel = new Modul();
        $this->kursusModel = new Kursus();
    }
    
    /**
     * Show create module form
     */
    public function create() {
        $courseId = $this->query('course');
        
        if (!$courseId) {
            Session::flash('error', 'ID kursus tidak valid');
            redirect(base_url('/pengajar/courses'));
            exit;
        }
        
        $course = $this->kursusModel->find($courseId);
        
        // Check ownership
        if ($course['id_pengajar'] != Auth::id()) {
            Session::flash('error', 'Akses ditolak');
            redirect(base_url('/pengajar/courses'));
            exit;
        }
        
        // Get next order number
        $sql = "SELECT COALESCE(MAX(urutan), 0) + 1 as next_order FROM modul WHERE id_kursus = ?";
        $stmt = $this->modulModel->query($sql, [$courseId]);
        $nextOrder = $stmt->fetch()['next_order'];
        
        $this->view('pengajar/modules/create', [
            'course' => $course,
            'nextOrder' => $nextOrder
        ]);
    }
    
    /**
     * Store new module
     */
    public function store() {
        $this->validateCsrf();
        
        $courseId = $this->input('id_kursus');
        $course = $this->kursusModel->find($courseId);
        
        // Check ownership
        if ($course['id_pengajar'] != Auth::id()) {
            Session::flash('error', 'Akses ditolak');
            redirect(base_url('/pengajar/courses'));
            exit;
        }
        
        $data = [
            'id_kursus' => $courseId,
            'nama_modul' => $this->input('nama_modul'),
            'deskripsi' => $this->input('deskripsi'),
            'urutan' => $this->input('urutan'),
            'tipe_konten' => $this->input('tipe_konten'),
            'poin_modul' => $this->input('poin_modul', 10),
            'durasi_menit' => $this->input('durasi_menit', 0),
            'is_free' => $this->input('is_preview', 0)
        ];
        
        // Handle content based on type
        $tipeKonten = $this->input('tipe_konten');
        
        if ($tipeKonten === 'video' && $this->input('video_url')) {
            // Store video URL
            $data['konten_url'] = $this->input('video_url');
        } elseif ($tipeKonten === 'file' && isset($_FILES['file']) && $_FILES['file']['error'] === 0) {
            // Handle file upload
            $uploadDir = PUBLIC_PATH . '/assets/uploads/modules/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            
            $filename = time() . '_' . $_FILES['file']['name'];
            $filepath = $uploadDir . $filename;
            
            if (move_uploaded_file($_FILES['file']['tmp_name'], $filepath)) {
                // Store relative path to file
                $data['konten_url'] = 'uploads/modules/' . $filename;
            }
        } elseif ($tipeKonten === 'text' && $this->input('konten')) {
            // For text content, we'll store it as data URL or in database
            // Since we only have konten_url, we'll create a text file
            $uploadDir = PUBLIC_PATH . '/assets/uploads/modules/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            
            $filename = time() . '_content.html';
            $filepath = $uploadDir . $filename;
            file_put_contents($filepath, $this->input('konten'));
            $data['konten_url'] = 'uploads/modules/' . $filename;
        }
        
        $moduleId = $this->modulModel->create($data);
        
        if ($moduleId) {
            Session::flash('success', 'Modul berhasil ditambahkan!');
            redirect(base_url('/pengajar/courses/' . $courseId));
        } else {
            Session::flash('error', 'Gagal menambahkan modul');
            redirect(base_url('/pengajar/modules/create?course=' . $courseId));
        }
    }
    
    /**
     * Show edit module form
     */
    public function edit($id) {
        $module = $this->modulModel->find($id);
        
        if (!$module) {
            Session::flash('error', 'Modul tidak ditemukan');
            redirect(base_url('/pengajar/courses'));
            exit;
        }
        
        $course = $this->kursusModel->find($module['id_kursus']);
        
        // Check ownership
        if ($course['id_pengajar'] != Auth::id()) {
            Session::flash('error', 'Akses ditolak');
            redirect(base_url('/pengajar/courses'));
            exit;
        }
        
        $this->view('pengajar/modules/edit', [
            'module' => $module,
            'course' => $course
        ]);
    }
    
    /**
     * Update module
     */
    public function update($id) {
        $this->validateCsrf();
        
        $module = $this->modulModel->find($id);
        $course = $this->kursusModel->find($module['id_kursus']);
        
        // Check ownership
        if ($course['id_pengajar'] != Auth::id()) {
            Session::flash('error', 'Akses ditolak');
            redirect(base_url('/pengajar/courses'));
            exit;
        }
        
        $data = [
            'nama_modul' => $this->input('nama_modul'),
            'deskripsi' => $this->input('deskripsi'),
            'urutan' => $this->input('urutan'),
            'tipe_konten' => $this->input('tipe_konten'),
            'konten' => $this->input('konten'),
            'poin_modul' => $this->input('poin_modul'),
            'durasi_menit' => $this->input('durasi_menit'),
            'is_preview' => $this->input('is_preview', 0)
        ];
        
        // Handle file upload
        if (isset($_FILES['file']) && $_FILES['file']['error'] === 0) {
            $uploadDir = PUBLIC_PATH . '/assets/uploads/modules/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            
            $filename = time() . '_' . $_FILES['file']['name'];
            $filepath = $uploadDir . $filename;
            
            if (move_uploaded_file($_FILES['file']['tmp_name'], $filepath)) {
                $data['file_path'] = $filename;
                
                // Delete old file
                if ($module['file_path'] && file_exists($uploadDir . $module['file_path'])) {
                    unlink($uploadDir . $module['file_path']);
                }
            }
        }
        
        // Handle video URL
        if ($this->input('video_url')) {
            $data['video_url'] = $this->input('video_url');
        }
        
        if ($this->modulModel->update($id, $data)) {
            Session::flash('success', 'Modul berhasil diupdate!');
        } else {
            Session::flash('error', 'Gagal mengupdate modul');
        }
        
        redirect(base_url('/pengajar/courses/' . $module['id_kursus']));
    }
    
    /**
     * Delete module
     */
    public function delete() {
        $this->validateCsrf();
        
        $id = $this->input('id');
        $module = $this->modulModel->find($id);
        $course = $this->kursusModel->find($module['id_kursus']);
        
        // Check ownership
        if ($course['id_pengajar'] != Auth::id()) {
            $this->json(['error' => 'Akses ditolak'], 403);
        }
        
        if ($this->modulModel->delete($id)) {
            Session::flash('success', 'Modul berhasil dihapus');
        } else {
            Session::flash('error', 'Gagal menghapus modul');
        }
        
        redirect(base_url('/pengajar/courses/' . $module['id_kursus']));
    }
}
