<?php
// src/Controllers/CommentController.php - FIXED VERSION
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
    
    // Edit comment (comment owner or admin/moderator)
    public function edit($id = null) {
        if (!$this->auth->check()) {
            header('Location: /login');
            exit;
        }
    
        // Get the comment first
        $response = $this->apiClient->get("/comments/{$id}");
        
        if (!$response['success']) {
            http_response_code(404);
            View::render('errors.404', [
                'user' => $this->auth->user(),
                'config' => $this->config
            ]);
            return;
        }
    
        $comment = $response['data'];
        $user = $this->auth->user();
    
        // FIXED: Check user ID properly - use 'userId' field from comment
        if ($comment['userId'] !== $user['id'] && !in_array($user['role'], ['admin', 'mod'])) {
            $_SESSION['error'] = 'You can only edit your own comments';
            header('Location: ' . ($_SERVER['HTTP_REFERER'] ?? '/posts'));
            exit;
        }
    
        // Get the post for context
        $postResponse = $this->apiClient->get("/posts/{$comment['postId']}");
        $post = $postResponse['success'] ? $postResponse['data'] : null;
    
        View::render('comments.edit', [
            'user' => $user,
            'config' => $this->config,
            'comment' => $comment,
            'post' => $post
        ]);
    }
    
    // Update comment (comment owner or admin/moderator)
    public function update($id = null) {
        if (!$this->auth->check()) {
            header('Location: /login');
            exit;
        }
    
        // Verify ownership first
        $commentResponse = $this->apiClient->get("/comments/{$id}");
        if (!$commentResponse['success']) {
            http_response_code(404);
            View::render('errors.404', [
                'user' => $this->auth->user(),
                'config' => $this->config
            ]);
            return;
        }
    
        $comment = $commentResponse['data'];
        $user = $this->auth->user();
    
        // FIXED: Check user ID properly
        if ($comment['userId'] !== $user['id'] && !in_array($user['role'], ['admin', 'mod'])) {
            $_SESSION['error'] = 'You can only edit your own comments';
            header('Location: ' . ($_SERVER['HTTP_REFERER'] ?? '/posts'));
            exit;
        }
    
        $commentData = [
            'content' => $_POST['content'] ?? ''
        ];
    
        $response = $this->apiClient->put("/comments/{$id}", $commentData, $this->auth->getToken());
    
        if ($response['success']) {
            $_SESSION['success'] = 'Comment updated successfully!';
            header('Location: /posts/' . $comment['postId']);
            exit;
        } else {
            $_SESSION['error'] = $response['error'] ?? 'Failed to update comment';
            header('Location: /comments/' . $id . '/edit');
            exit;
        }
    }
    
    // Delete comment (comment owner or admin/moderator)
    public function destroy($id = null) {
        if (!$this->auth->check()) {
            header('Location: /login');
            exit;
        }
    
        // Verify ownership first
        $commentResponse = $this->apiClient->get("/comments/{$id}");
        if (!$commentResponse['success']) {
            http_response_code(404);
            View::render('errors.404', [
                'user' => $this->auth->user(),
                'config' => $this->config
            ]);
            return;
        }
    
        $comment = $commentResponse['data'];
        $user = $this->auth->user();
    
        // FIXED: Check user ID properly
        if ($comment['userId'] !== $user['id'] && !in_array($user['role'], ['admin', 'mod'])) {
            $_SESSION['error'] = 'You can only delete your own comments';
            header('Location: ' . ($_SERVER['HTTP_REFERER'] ?? '/posts'));
            exit;
        }
    
        $response = $this->apiClient->delete("/comments/{$id}", $this->auth->getToken());
    
        if ($response['success']) {
            $_SESSION['success'] = 'Comment deleted successfully!';
        } else {
            $_SESSION['error'] = $response['error'] ?? 'Failed to delete comment';
        }
    
        header('Location: ' . ($_SERVER['HTTP_REFERER'] ?? '/posts'));
        exit;
    }
}
?>