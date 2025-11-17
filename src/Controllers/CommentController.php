<?php
// src/Controllers/CommentController.php
namespace BlogFrontend\Controllers;

use BlogFrontend\Core\View;
use BlogFrontend\Core\Auth;

class CommentController {
    private $config;
    private $auth;
    private $apiClient;
    
    public function __construct($config) {
        $this->config = $config;
        $this->auth = new Auth($config);
        $this->apiClient = new \BlogFrontend\Core\ApiClient($config['api_url']);
    }
    
    // Store new comment (logged-in users only)
    public function store() {
        if (!$this->auth->check()) {
            header('Location: /login');
            exit;
        }
        
        $commentData = [
            'postId' => $_POST['postId'] ?? '',
            'content' => $_POST['content'] ?? ''
        ];
        
        $response = $this->apiClient->post('/comments', $commentData, $this->auth->getToken());
        
        if ($response['success']) {
            $_SESSION['success'] = 'Comment added successfully!';
        } else {
            $_SESSION['error'] = $response['error'] ?? 'Failed to add comment';
        }
        
        // Redirect back to the post
        header('Location: ' . ($_SERVER['HTTP_REFERER'] ?? '/posts'));
        exit;
    }
    
    // Update comment (comment owner or admin/moderator)
    public function update($id = null) {
        if (!$this->auth->check()) {
            header('Location: /login');
            exit;
        }
        
        // Implementation for updating comment
    }
    
    // Delete comment (comment owner or admin/moderator)
    public function destroy($id = null) {
        if (!$this->auth->check()) {
            header('Location: /login');
            exit;
        }
        
        // Implementation for deleting comment
    }
}
?>