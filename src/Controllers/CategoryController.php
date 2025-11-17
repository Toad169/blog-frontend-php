<?php
// src/Controllers/CategoryController.php
namespace BlogFrontend\Controllers;

use BlogFrontend\Core\View;
use BlogFrontend\Core\Auth;

class CategoryController {
    private $config;
    private $auth;
    private $apiClient;
    
    public function __construct($config) {
        $this->config = $config;
        $this->auth = new Auth($config);
        $this->apiClient = new \BlogFrontend\Core\ApiClient($config['api_url']);
    }
    
    // Show all categories (public)
    public function index() {
        $response = $this->apiClient->get('/categories');
        $categories = $response['success'] ? $response['data']['categories'] : [];
        
        View::render('categories.index', [
            'user' => $this->auth->user(),
            'config' => $this->config,
            'categories' => $categories
        ]);
    }
    
    // Show single category (public)
    public function show($id = null) {
        if (!$id) {
            header('Location: /categories');
            exit;
        }
        
        $response = $this->apiClient->get("/categories/{$id}");
        
        if (!$response['success']) {
            http_response_code(404);
            View::render('errors.404', [
                'user' => $this->auth->user(),
                'config' => $this->config
            ]);
            return;
        }
        
        View::render('categories.show', [
            'user' => $this->auth->user(),
            'config' => $this->config,
            'category' => $response['data']
        ]);
    }
    
    // Show posts by category (public)
    public function posts($id = null) {
        if (!$id) {
            header('Location: /categories');
            exit;
        }
        
        $response = $this->apiClient->get("/categories/{$id}/posts");
        
        View::render('categories.posts', [
            'user' => $this->auth->user(),
            'config' => $this->config,
            'posts' => $response['success'] ? $response['data']['posts'] : [],
            'category' => $response['success'] ? $response['data']['category'] : null,
            'pagination' => $response['data']['pagination'] ?? null
        ]);
    }
}
?>