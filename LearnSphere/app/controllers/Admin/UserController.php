<?php
/**
 * Admin User Management Controller
 */

class AdminUserController extends Controller {
    private $pesertaModel;
    private $pengajarModel;
    
    public function __construct() {
        if (!Auth::isAdmin()) {
            redirect(base_url('/login'));
            exit;
        }
        
        $this->pesertaModel = new Peserta();
        $this->pengajarModel = new Pengajar();
    }
    
    /**
     * List all users
     */
    public function index() {
        $type = $this->query('type', 'all');
        
        $peserta = $this->pesertaModel->all();
        $pengajar = $this->pengajarModel->all();
        
        $this->view('admin/users/index', [
            'peserta' => $peserta,
            'pengajar' => $pengajar,
            'type' => $type
        ]);
    }
    
    /**
     * Delete user
     */
    public function delete() {
        $this->validateCsrf();
        
        $userId = $this->input('user_id');
        $userType = $this->input('user_type');
        
        if ($userType === 'peserta') {
            $this->pesertaModel->delete($userId);
        } elseif ($userType === 'pengajar') {
            $this->pengajarModel->delete($userId);
        }
        
        Session::flash('success', 'User berhasil dihapus');
        redirect(base_url('/admin/users'));
    }
}
