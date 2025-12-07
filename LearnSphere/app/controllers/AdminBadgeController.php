<?php
/**
 * AdminBadgeController - Manage badges in admin panel
 */

class AdminBadgeController extends Controller {
    private $badgeModel;
    
    public function __construct() {
        // Check if user is admin
        if (!Auth::isAdmin()) {
            redirect(base_url('/login'));
            exit;
        }
        
        $this->badgeModel = new Badge();
    }
    
    /**
     * List all badges
     */
    public function index() {
        $badges = $this->badgeModel->all();
        
        $this->view('admin/badges/index', [
            'badges' => $badges
        ]);
    }
    
    /**
     * Show create form
     */
    public function create() {
        $this->view('admin/badges/create');
    }
    
    /**
     * Store new badge
     */
    public function store() {
        $this->validateCsrf();
        
        $nama = $this->input('nama_badge');
        $deskripsi = $this->input('deskripsi');
        $icon = $this->input('icon');
        $tingkat = $this->input('tingkat', 'bronze');
        $poin_minimum = $this->input('poin_minimum', 0);
        $is_active = $this->input('is_active', 1);
        
        $data = [
            'nama_badge' => $nama,
            'deskripsi' => $deskripsi,
            'icon' => $icon,
            'tingkat' => $tingkat,
            'poin_minimum' => $poin_minimum,
            'is_active' => $is_active ? 1 : 0
        ];
        
        if ($this->badgeModel->create($data)) {
            Session::flash('success', 'Badge berhasil ditambahkan');
            redirect(base_url('/admin/badges'));
        } else {
            Session::flash('error', 'Gagal menambahkan badge');
            redirect(base_url('/admin/badges/create'));
        }
    }
    
    /**
     * Show edit form
     */
    public function edit($id) {
        $badge = $this->badgeModel->find($id);
        
        if (!$badge) {
            Session::flash('error', 'Badge tidak ditemukan');
            redirect(base_url('/admin/badges'));
            exit;
        }
        
        $this->view('admin/badges/edit', [
            'badge' => $badge
        ]);
    }
    
    /**
     * Update badge
     */
    public function update($id) {
        $this->validateCsrf();
        
        $nama = $this->input('nama_badge');
        $deskripsi = $this->input('deskripsi');
        $icon = $this->input('icon');
        $tingkat = $this->input('tingkat', 'bronze');
        $poin_minimum = $this->input('poin_minimum', 0);
        $is_active = $this->input('is_active', 1);
        
        $data = [
            'nama_badge' => $nama,
            'deskripsi' => $deskripsi,
            'icon' => $icon,
            'tingkat' => $tingkat,
            'poin_minimum' => $poin_minimum,
            'is_active' => $is_active ? 1 : 0
        ];
        
        if ($this->badgeModel->update($id, $data)) {
            Session::flash('success', 'Badge berhasil diperbarui');
        } else {
            Session::flash('error', 'Gagal memperbarui badge');
        }
        
        redirect(base_url('/admin/badges'));
    }
    
    /**
     * Delete badge
     */
    public function delete() {
        $this->validateCsrf();
        
        $id = $this->input('id');
        
        if ($this->badgeModel->delete($id)) {
            Session::flash('success', 'Badge berhasil dihapus');
        } else {
            Session::flash('error', 'Gagal menghapus badge');
        }
        
        redirect(base_url('/admin/badges'));
    }
}

