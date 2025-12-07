<?php
/**
 * AuthController - Handles authentication
 */

class AuthController extends Controller {
    /**
     * Show login page
     */
    public function showLogin() {
        if (Auth::check()) {
            $this->redirectToDashboard();
            return;
        }
        
        $this->view('auth/login');
    }
    
    /**
     * Process login
     */
    public function login() {
        $this->validateCsrf();
        
        $email = $this->input('email');
        $password = $this->input('password');
        $userType = $this->input('user_type', 'peserta');
        
        $success = false;
        
        switch ($userType) {
            case 'peserta':
                $success = Auth::attemptPeserta($email, $password);
                break;
            case 'pengajar':
                $success = Auth::attemptPengajar($email, $password);
                break;
            case 'admin':
                $success = Auth::attemptAdmin($email, $password);
                break;
        }
        
        if ($success) {
            $this->redirectToDashboard();
        } else {
            Session::flash('error', 'Email atau password salah');
            $this->redirect(base_url('/login'));
        }
    }
    
    /**
     * Show register page
     */
    public function showRegister() {
        if (Auth::check()) {
            $this->redirectToDashboard();
            return;
        }
        
        $this->view('auth/register');
    }
    
    /**
     * Process registration
     */
    public function register() {
        $this->validateCsrf();
        
        $userType = $this->input('user_type', 'peserta');
        
        $validator = new Validator();
        $rules = [
            'nama' => 'required|min:3',
            'email' => 'required|email|unique:' . $userType,
            'password' => 'required|min:8|confirmed'
        ];
        
        $data = [
            'nama' => $this->input('nama'),
            'email' => $this->input('email'),
            'password' => $this->input('password'),
            'password_confirmation' => $this->input('password_confirmation')
        ];
        
        if (!$validator->validate($data, $rules)) {
            Session::flash('errors', $validator->errors());
            store_old_input($data);
            $this->redirect(base_url('/register'));
            return;
        }
        
        // Register user
        if ($userType === 'peserta') {
            $model = new Peserta();
            $model->register([
                'nama' => $data['nama'],
                'email' => $data['email'],
                'password' => $data['password']
            ]);
        } else {
            $model = new Pengajar();
            $model->register([
                'nama' => $data['nama'],
                'email' => $data['email'],
                'password' => $data['password'],
                'keahlian' => $this->input('keahlian', '')
            ]);
        }
        
        Session::flash('success', 'Registrasi berhasil! Silakan login.');
        $this->redirect(base_url('/login'));
    }
    
    /**
     * Logout
     */
    public function logout() {
        Auth::logout();
        $this->redirect(base_url());
    }
    
    /**
     * Redirect to appropriate dashboard
     */
    private function redirectToDashboard() {
        if (Auth::isPeserta()) {
            $this->redirect(base_url('/peserta/dashboard'));
        } elseif (Auth::isPengajar()) {
            $this->redirect(base_url('/pengajar/dashboard'));
        } elseif (Auth::isAdmin()) {
            $this->redirect(base_url('/admin/dashboard'));
        }
    }
}
