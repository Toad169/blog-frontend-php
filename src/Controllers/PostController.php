<?php
// src/Controllers/PostController.php - Updated
namespace BlogFrontend\Controllers;

use BlogFrontend\Core\View;
use BlogFrontend\Core\Auth;

class PostController {
    private $config;
    private $auth;
    private $apiClient;
    
    public function __construct($config) {
        $this->config = $config;
        $this->auth = new Auth($config);
        $this->apiClient = new \BlogFrontend\Core\ApiClient($config['api_url']);
    }
    
    // Show all posts (public)
    public function index() {
        $response = $this->apiClient->get('/posts');
        $posts = $response['success'] ? $response['data']['posts'] : [];
        
        // Process posts to fix image URLs
        foreach ($posts as &$post) {
            $post = $this->processPost($post);
        }
        
        View::render('posts.index', [
            'user' => $this->auth->user(),
            'config' => $this->config,
            'posts' => $posts,
            'pagination' => $response['data']['pagination'] ?? null
        ]);
    }
    
    // Show single post (public)
    public function show($slug = null) {
        if (!$slug) {
            header('Location: /posts');
            exit;
        }
        
        $response = $this->apiClient->get("/posts/{$slug}");
        
        if (!$response['success']) {
            http_response_code(404);
            View::render('errors.404', [
                'user' => $this->auth->user(),
                'config' => $this->config
            ]);
            return;
        }
        
        $post = $this->processPost($response['data']);
        
        View::render('posts.show', [
            'user' => $this->auth->user(),
            'config' => $this->config,
            'post' => $post
        ]);
    }
    
    // Process post data to fix image URLs and other issues
    private function processPost($post) {
        // Fix image URL
        if (!empty($post['imageUrl']) && strpos($post['imageUrl'], 'http') !== 0) {
            $post['imageUrl'] = $this->config['api_url'] . $post['imageUrl'];
        }
        
        // Ensure arrays exist
        $post['tags'] = $post['tags'] ?? [];
        $post['categories'] = $post['categories'] ?? [];
        $post['comments'] = $post['comments'] ?? [];
        $post['_count'] = $post['_count'] ?? ['comments' => 0, 'votes' => 0];
        
        return $post;
    }
    
    // ... rest of your existing methods (create, store, etc.) ...
    
    // Show post creation form (verified users only)
    public function create() {
        if (!$this->auth->check()) {
            header('Location: /login');
            exit;
        }
        
        // Check if user is verified
        $user = $this->auth->user();
        if (!$user['emailVerified']) {
            $_SESSION['error'] = 'You need to verify your email to create posts';
            header('Location: /posts');
            exit;
        }
        
        // Get categories for dropdown
        $categoriesResponse = $this->apiClient->get('/categories');
        $categories = $categoriesResponse['success'] ? $categoriesResponse['data']['categories'] : [];
        
        View::render('posts.create', [
            'user' => $user,
            'config' => $this->config,
            'categories' => $categories
        ]);
    }
    
    // Store new post (verified users only)
    public function store() {
        if (!$this->auth->check()) {
            header('Location: /login');
            exit;
        }
        
        $user = $this->auth->user();
        if (!$user['emailVerified']) {
            $_SESSION['error'] = 'You need to verify your email to create posts';
            header('Location: /posts');
            exit;
        }
        
        $postData = [
            'title' => $_POST['title'] ?? '',
            'content' => $_POST['content'] ?? '',
            'tags' => isset($_POST['tags']) ? explode(',', $_POST['tags']) : [],
            'categories' => $_POST['categories'] ?? []
        ];
        
        $response = $this->apiClient->post('/posts', $postData, $this->auth->getToken());
        
        if ($response['success']) {
            $_SESSION['success'] = 'Post created successfully!';
            header('Location: /posts/' . $response['data']['slug']);
            exit;
        } else {
            $_SESSION['error'] = $response['error'] ?? 'Failed to create post';
            header('Location: /posts/create');
            exit;
        }
    }
    
    // Edit post (post owner or admin/moderator)
    public function edit($slug = null) {
        if (!$this->auth->check()) {
            header('Location: /login');
            exit;
        }
        
        // Implementation for edit form
        // You'll need to check if user owns the post or is admin/moderator
    }
    
    // Update post (post owner or admin/moderator)
    public function update($slug = null) {
        if (!$this->auth->check()) {
            header('Location: /login');
            exit;
        }
        
        // Implementation for updating post
    }
    
    // Delete post (post owner or admin/moderator)
    public function destroy($slug = null) {
        if (!$this->auth->check()) {
            header('Location: /login');
            exit;
        }
        
        // Implementation for deleting post
    }
}
?>