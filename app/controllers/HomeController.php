<?php
/**
 * HomeController - Handles landing page and public pages
 */

class HomeController extends Controller {
    private $kursusModel;
    private $kategoriModel;
    
    public function __construct() {
        $this->kursusModel = new Kursus();
        $this->kategoriModel = new Kategori();
    }
    
    /**
     * Landing page
     */
    public function index() {
        $featuredCourses = $this->kursusModel->getPublished(6);
        $categories = $this->kategoriModel->getAllWithCount();
        
        $this->view('home/index', [
            'featuredCourses' => $featuredCourses,
            'categories' => $categories
        ]);
    }
    
    /**
     * Browse all courses
     */
    public function courses() {
        $courses = $this->kursusModel->getPublished();
        $categories = $this->kategoriModel->all();
        
        $this->view('home/courses', [
            'courses' => $courses,
            'categories' => $categories
        ]);
    }
    
    /**
     * Course detail page
     */
    public function courseDetail($id) {
        $course = $this->kursusModel->getWithDetails($id);
        
        if (!$course) {
            $this->redirect(base_url());
            return;
        }
        
        // Get modules
        $modulModel = new Modul();
        $modules = $modulModel->where('id_kursus', $id);
        
        $this->view('home/course-detail', [
            'course' => $course,
            'modules' => $modules
        ]);
    }
    
    /**
     * Browse all categories
     */
    public function categories() {
        $categories = $this->kategoriModel->getAllWithCount();
        
        $this->view('home/categories', [
            'categories' => $categories
        ]);
    }
    
    /**
     * Category detail - show courses in category
     */
    public function categoryDetail($slug) {
        $category = $this->kategoriModel->where('slug', $slug, 'urutan ASC');
        
        if (empty($category)) {
            $this->redirect(base_url('/categories'));
            return;
        }
        
        $category = $category[0];
        
        // Get courses in this category
        $courses = $this->kursusModel->getByCategory($category['id_kategori']);
        
        $this->view('home/category-detail', [
            'category' => $category,
            'courses' => $courses
        ]);
    }
    
    /**
     * About page
     */
    public function about() {
        $this->view('home/about');
    }
    
    /**
     * User profile page
     */
    public function profile() {
        if (!Auth::check()) {
            redirect(base_url('/login'));
            exit;
        }
        
        $user = Auth::user();
        $this->view('home/profile', [
            'user' => $user
        ]);
    }
    
    /**
     * Settings page
     */
    public function settings() {
        if (!Auth::check()) {
            redirect(base_url('/login'));
            exit;
        }
        
        $user = Auth::user();
        $this->view('home/settings', [
            'user' => $user
        ]);
    }
    
    /**
     * Update user profile
     */
    public function updateProfile() {
        if (!Auth::check()) {
            redirect(base_url('/login'));
            exit;
        }
        
        $this->validateCsrf();
        
        $user = Auth::user();
        $role = Auth::type();
        
        // Get role-specific user ID
        if ($role === 'admin') {
            $userId = $user['id_admin'];
        } elseif ($role === 'pengajar') {
            $userId = $user['id_pengajar'];
        } else {
            $userId = $user['id_peserta'];
        }
        
        $data = [
            'nama' => $this->input('nama'),
            'email' => $this->input('email'),
            'telepon' => $this->input('telepon')
        ];
        
        // Add keahlian for pengajar
        if ($role === 'pengajar') {
            $data['keahlian'] = $this->input('keahlian');
        }
        
        // Check if email already exists for other users
        $model = null;
        if ($role === 'admin') {
            $model = new Admin();
        } elseif ($role === 'pengajar') {
            $model = new Pengajar();
        } else {
            $model = new Peserta();
        }
        
        // Check email uniqueness
        $primaryKey = $model->primaryKey ?? 'id';
        $existingUser = $model->where('email', $data['email']);
        if (!empty($existingUser) && $existingUser[0][$primaryKey] != $userId) {
            Session::flash('error', 'Email sudah digunakan oleh user lain');
            redirect(base_url('/settings'));
            exit;
        }
        
        // Update profile
        if ($model->updateProfile($userId, $data)) {
            // Update session data
            $updatedUser = $model->find($userId);
            if ($updatedUser) {
                Session::set('user_name', $updatedUser['nama']);
                Session::set('user_email', $updatedUser['email']);
            }
            
            Session::flash('success', 'Profile berhasil diperbarui!');
        } else {
            Session::flash('error', 'Gagal memperbarui profile');
        }
        
        redirect(base_url('/settings'));
    }
    
    /**
     * Change user password
     */
    public function changePassword() {
        if (!Auth::check()) {
            redirect(base_url('/login'));
            exit;
        }
        
        $this->validateCsrf();
        
        $user = Auth::user();
        $role = Auth::type();
        
        // Get role-specific user ID
        if ($role === 'admin') {
            $userId = $user['id_admin'];
        } elseif ($role === 'pengajar') {
            $userId = $user['id_pengajar'];
        } else {
            $userId = $user['id_peserta'];
        }
        
        $currentPassword = $this->input('current_password');
        $newPassword = $this->input('new_password');
        $confirmPassword = $this->input('confirm_password');
        
        // Get user model
        $model = null;
        if ($role === 'admin') {
            $model = new Admin();
        } elseif ($role === 'pengajar') {
            $model = new Pengajar();
        } else {
            $model = new Peserta();
        }
        
        $userData = $model->find($userId);
        
        // Verify current password
        if (!password_verify($currentPassword, $userData['password'])) {
            Session::flash('error', 'Password saat ini salah');
            redirect(base_url('/settings'));
            exit;
        }
        
        // Verify password confirmation
        if ($newPassword !== $confirmPassword) {
            Session::flash('error', 'Konfirmasi password tidak cocok');
            redirect(base_url('/settings'));
            exit;
        }
        
        // Update password
        $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
        if ($model->update($userId, ['password' => $hashedPassword])) {
            Session::flash('success', 'Password berhasil diubah!');
        } else {
            Session::flash('error', 'Gagal mengubah password');
        }
        
        redirect(base_url('/settings'));
    }
}
