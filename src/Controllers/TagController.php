<?php
// src/Controllers/TagController.php - FIXED VERSION
namespace BlogFrontend\Controllers;

use BlogFrontend\Core\View;
use BlogFrontend\Core\Auth;

class TagController {
    private $config;
    private $auth;
    private $apiClient;
    
    public function __construct($config) {
        $this->config = $config;
        $this->auth = new Auth($config);
        $this->apiClient = new \BlogFrontend\Core\ApiClient($config['api_url']);
    }
    
    // Show all tags (public)
    public function index() {
        $response = $this->apiClient->get('/posts');
        $posts = $response['success'] ? $response['data']['posts'] : [];
        
        // Extract unique tags from posts
        $tags = [];
        foreach ($posts as $post) {
            if (!empty($post['tags'])) {
                foreach ($post['tags'] as $postTag) {
                    $tagName = $postTag['tag']['name'];
                    if (!isset($tags[$tagName])) {
                        $tags[$tagName] = [
                            'name' => $tagName,
                            'count' => 0
                        ];
                    }
                    $tags[$tagName]['count']++;
                }
            }
        }
        
        View::render('tags.index', [
            'user' => $this->auth->user(),
            'config' => $this->config,
            'tags' => array_values($tags)
        ]);
    }
    
    // Show posts by tag (public)
    public function show($name = null) {
        if (!$name) {
            header('Location: /tags');
            exit;
        }
        
        // Use the tag parameter to filter posts
        $response = $this->apiClient->get('/posts', ['tag' => $name]);
        
        // Process posts
        $posts = [];
        if ($response['success'] && !empty($response['data']['posts'])) {
            foreach ($response['data']['posts'] as $post) {
                $posts[] = $this->processPost($post);
            }
        }
        
        View::render('tags.show', [
            'user' => $this->auth->user(),
            'config' => $this->config,
            'posts' => $posts,
            'tag' => $name,
            'pagination' => $response['data']['pagination'] ?? null
        ]);
    }
    
    private function processPost($post) {
        // Fix image URL
        if (!empty($post['imageUrl']) && strpos($post['imageUrl'], 'http') !== 0) {
            $post['imageUrl'] = $this->config['api_url'] . $post['imageUrl'];
        }
        
        // Ensure arrays exist
        $post['tags'] = $post['tags'] ?? [];
        $post['categories'] = $post['categories'] ?? [];
        $post['_count'] = $post['_count'] ?? ['comments' => 0, 'votes' => 0];
        
        return $post;
    }
}
?>