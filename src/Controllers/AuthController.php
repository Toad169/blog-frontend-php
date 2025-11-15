<?php
namespace BlogFrontend\Controllers;

use BlogFrontend\Core\View;
use BlogFrontend\Core\Auth;

class AuthController {
    private $config;
    private $auth;
    
    public function __construct($config) {
        $this->config = $config;
        $this->auth = new Auth($config);
    }
    
    public function showLogin() {
        if ($this->auth->check()) {
            header('Location: /');
            exit;
        }
        
        View::render('auth.login', [
            'config' => $this->config
        ]);
    }
    
    public function showRegister() {
        if ($this->auth->check()) {
            header('Location: /');
            exit;
        }
        
        View::render('auth.register', [
            'config' => $this->config
        ]);
    }
    
    public function showProfile() {
        if (!$this->auth->check()) {
            header('Location: /login');
            exit;
        }
        
        View::render('auth.profile', [
            'user' => $this->auth->user(),
            'config' => $this->config
        ]);
    }
    
    public function login() {
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';
        
        if ($this->auth->login($email, $password)) {
            header('Location: /');
            exit;
        } else {
            View::render('auth.login', [
                'error' => 'Invalid credentials',
                'email' => $email,
                'config' => $this->config
            ]);
        }
    }
    
    public function register() {
        $username = trim($_POST['username'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $passwordConfirm = $_POST['password_confirm'] ?? '';
        
        // Validation
        $errors = [];
        
        if (empty($username) || empty($email) || empty($password)) {
            $errors[] = 'All fields are required';
        }
        
        if ($password !== $passwordConfirm) {
            $errors[] = 'Passwords do not match';
        }
        
        if (strlen($password) < 6) {
            $errors[] = 'Password must be at least 6 characters long';
        }
        
        if (!empty($errors)) {
            View::render('auth.register', [
                'errors' => $errors,
                'username' => $username,
                'email' => $email,
                'config' => $this->config
            ]);
            return;
        }
        
        $result = $this->auth->register([
            'username' => $username,
            'email' => $email,
            'password' => $password
        ]);
        
        if ($result['success']) {
            // Auto-login after registration
            if ($this->auth->login($email, $password)) {
                header('Location: /');
                exit;
            } else {
                header('Location: /login');
                exit;
            }
        } else {
            View::render('auth.register', [
                'errors' => [$result['error'] ?? 'Registration failed'],
                'username' => $username,
                'email' => $email,
                'config' => $this->config
            ]);
        }
    }
    
    public function updateProfile() {
        if (!$this->auth->check()) {
            header('Location: /login');
            exit;
        }
        
        $username = trim($_POST['username'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $currentPassword = $_POST['current_password'] ?? '';
        $newPassword = $_POST['new_password'] ?? '';
        
        $userData = [
            'username' => $username,
            'email' => $email
        ];
        
        if (!empty($newPassword)) {
            if (empty($currentPassword)) {
                View::render('auth.profile', [
                    'user' => $this->auth->user(),
                    'error' => 'Current password is required to change password',
                    'config' => $this->config
                ]);
                return;
            }
            
            $userData['currentPassword'] = $currentPassword;
            $userData['newPassword'] = $newPassword;
        }
        
        $result = $this->auth->updateProfile($userData);
        
        if ($result['success']) {
            View::render('auth.profile', [
                'user' => $this->auth->user(),
                'success' => 'Profile updated successfully',
                'config' => $this->config
            ]);
        } else {
            View::render('auth.profile', [
                'user' => $this->auth->user(),
                'error' => $result['error'] ?? 'Failed to update profile',
                'config' => $this->config
            ]);
        }
    }
    
    public function logout() {
        $this->auth->logout();
        header('Location: /');
        exit;
    }
}
?>