<?php
namespace BlogFrontend\Core;

class Auth {
    private $apiClient;
    private $config;
    
    public function __construct($config) {
        $this->config = $config;
        $this->apiClient = new ApiClient($config['api_url']);
    }
    
    public function user() {
        return $_SESSION['user'] ?? null;
    }
    
    public function check() {
        return !empty($_SESSION['user']);
    }
    
    public function isVerified() {
        $user = $this->user();
        return $user && $user['emailVerified'];
    }
    
    public function isAdmin() {
        $user = $this->user();
        return $user && in_array($user['role'], ['admin', 'mod']);
    }
    public function login($email, $password) {
        $response = $this->apiClient->post('/auth/login', [
            'email' => $email,
            'password' => $password
        ]);
        
        if ($response['success'] && isset($response['data']['token'])) {
            $_SESSION['user'] = $response['data']['user'];
            $_SESSION['token'] = $response['data']['token'];
            return true;
        }
        
        return false;
    }
    
    public function register($userData) {
        $response = $this->apiClient->post('/auth/register', $userData);
        return $response;
    }
    
    public function logout() {
        // Call logout endpoint
        if (isset($_SESSION['token'])) {
            $this->apiClient->post('/auth/logout', [], $_SESSION['token']);
        }
        
        // Clear session
        session_destroy();
        session_start();
    }
    
    public function updateProfile($userData) {
        $response = $this->apiClient->put('/users/profile', $userData, $_SESSION['token']);
        
        if ($response['success']) {
            $_SESSION['user'] = array_merge($_SESSION['user'], $response['data']);
        }
        
        return $response;
    }
    
    public function getToken() {
        return $_SESSION['token'] ?? null;
    }
}
?>