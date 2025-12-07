<?php
/**
 * AdminCategoryController - Manage categories in admin panel
 */

class AdminCategoryController extends Controller {
    private $kategoriModel;
    
    public function __construct() {
        // Check if user is admin
        if (!Auth::isAdmin()) {
            redirect(base_url('/login'));
            exit;
        }
        
        $this->kategoriModel = new Kategori();
    }
    
    /**
     * List all categories
     */
    public function index() {
        $categories = $this->kategoriModel->getAllWithCount();
        
        $this->view('admin/categories/index', [
            'categories' => $categories
        ]);
    }
    
    /**
     * Show create form
     */
    public function create() {
        $this->view('admin/categories/create');
    }
    
    /**
     * Store new category
     */
    public function store() {
        $this->validateCsrf();
        
        $nama = $this->input('nama_kategori');
        $deskripsi = $this->input('deskripsi');
        $icon = $this->input('icon');
        $urutan = $this->input('urutan', 0);
        
        // Generate slug
        $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $nama)));
        
        $data = [
            'nama_kategori' => $nama,
            'deskripsi' => $deskripsi,
            'icon' => $icon,
            'slug' => $slug,
            'urutan' => $urutan
        ];
        
        if ($this->kategoriModel->create($data)) {
            Session::flash('success', 'Kategori berhasil ditambahkan');
            redirect(base_url('/admin/categories'));
        } else {
            Session::flash('error', 'Gagal menambahkan kategori');
            redirect(base_url('/admin/categories/create'));
        }
    }
    
    /**
     * Show edit form
     */
    public function edit($id) {
        $category = $this->kategoriModel->find($id);
        
        if (!$category) {
            Session::flash('error', 'Kategori tidak ditemukan');
            redirect(base_url('/admin/categories'));
            exit;
        }
        
        $this->view('admin/categories/edit', [
            'category' => $category
        ]);
    }
    
    /**
     * Update category
     */
    public function update($id) {
        $this->validateCsrf();
        
        $nama = $this->input('nama_kategori');
        $deskripsi = $this->input('deskripsi');
        $icon = $this->input('icon');
        $urutan = $this->input('urutan', 0);
        
        // Generate slug if name changed
        $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $nama)));
        
        $data = [
            'nama_kategori' => $nama,
            'deskripsi' => $deskripsi,
            'icon' => $icon,
            'slug' => $slug,
            'urutan' => $urutan
        ];
        
        if ($this->kategoriModel->update($id, $data)) {
            Session::flash('success', 'Kategori berhasil diperbarui');
        } else {
            Session::flash('error', 'Gagal memperbarui kategori');
        }
        
        redirect(base_url('/admin/categories'));
    }
    
    /**
     * Delete category
     */
    public function delete() {
        $this->validateCsrf();
        
        $id = $this->input('id');
        
        // Check if category has courses
        $kursusModel = new Kursus();
        $courses = $kursusModel->where('id_kategori', $id);
        
        if (!empty($courses)) {
            Session::flash('error', 'Tidak dapat menghapus kategori yang memiliki kursus');
            redirect(base_url('/admin/categories'));
            exit;
        }
        
        if ($this->kategoriModel->delete($id)) {
            Session::flash('success', 'Kategori berhasil dihapus');
        } else {
            Session::flash('error', 'Gagal menghapus kategori');
        }
        
        redirect(base_url('/admin/categories'));
    }
}
