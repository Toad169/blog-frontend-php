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

        // Validate input
        if (empty($commentData['postId']) || empty($commentData['content'])) {
            $_SESSION['error'] = 'Post ID and content are required';
            header('Location: ' . ($_SERVER['HTTP_REFERER'] ?? '/posts'));
            exit;
        }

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
    // Edit comment (comment owner or admin/moderator)
    public function edit($id = null) {
        if (!$this->auth->check()) {
            header('Location: /login');
            exit;
        }
    
        // Get the comment first
        $response = $this->apiClient->get("/comments/{$id}");
        
        if (!$response['success']) {
            $_SESSION['error'] = 'Comment not found';
            header('Location: ' . ($_SERVER['HTTP_REFERER'] ?? '/posts'));
            exit;
        }
    
        $comment = $response['data'];
        $user = $this->auth->user();
    
        // Check if user owns the comment or is admin/moderator
        if ($comment['userId'] !== $user['id'] && !in_array($user['role'], ['admin', 'mod'])) {
            $_SESSION['error'] = 'You can only edit your own comments';
            header('Location: ' . ($_SERVER['HTTP_REFERER'] ?? '/posts'));
            exit;
        }
    
        // Get the post for context - FIXED: Get post by ID using the correct endpoint
        $postResponse = $this->apiClient->get("/posts/id/{$comment['postId']}");
        
        if (!$postResponse['success']) {
            // If post not found by ID, try to get all posts and find the right one
            $allPostsResponse = $this->apiClient->get('/posts');
            $post = null;
            
            if ($allPostsResponse['success']) {
                foreach ($allPostsResponse['data']['posts'] as $p) {
                    if ($p['id'] === $comment['postId']) {
                        $post = $p;
                        break;
                    }
                }
            }
            
            if (!$post) {
                $_SESSION['error'] = 'Post not found';
                header('Location: /posts');
                exit;
            }
        } else {
            $post = $postResponse['data'];
        }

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
    
        $commentData = [
            'content' => $_POST['content'] ?? ''
        ];

        if (empty($commentData['content'])) {
            $_SESSION['error'] = 'Comment content is required';
            header('Location: /comments/' . $id . '/edit');
            exit;
        }
    
        $response = $this->apiClient->put("/comments/{$id}", $commentData, $this->auth->getToken());
    
        if ($response['success']) {
            $_SESSION['success'] = 'Comment updated successfully!';
            
            // Get the comment to redirect to the correct post
            $commentResponse = $this->apiClient->get("/comments/{$id}");
            if ($commentResponse['success']) {
                header('Location: /posts/' . $commentResponse['data']['postId']);
            } else {
                header('Location: /posts');
            }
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
    
        $response = $this->apiClient->delete("/comments/{$id}", $this->auth->getToken());
    
        if ($response['success']) {
            $_SESSION['success'] = 'Comment deleted successfully!';
        } else {
            $_SESSION['error'] = $response['error'] ?? 'Failed to delete comment';
        }
    
        header('Location: ' . ($_SERVER['HTTP_REFERER'] ?? '/posts'));
        exit;
    }
    // Add this method to your CommentController.php
    // Add this method to CommentController.php
    public function debug() {
        echo "<pre>";
        echo "Comment Debug Info:\n";
        
        // Test API connection
        $response = $this->apiClient->get('/api/debug-comments');
        echo "API Response for /api/debug-comments:\n";
        print_r($response);
        
        echo "\nSession User:\n";
        print_r($_SESSION['user'] ?? 'No user');
        
        echo "\nToken:\n";
        echo $this->auth->getToken() ? 'Exists' : 'Missing';
        
        echo "</pre>";
        exit;
    }
}
?>