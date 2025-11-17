<?php
// src/Controllers/TagController.php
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
        // You might want to create a tags endpoint in your API
        // For now, we'll get tags from posts
        $response = $this->apiClient->get('/posts');
        $posts = $response['success'] ? $response['data']['posts'] : [];
        
        // Extract unique tags from posts
        $tags = [];
        foreach ($posts as $post) {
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
        
        $response = $this->apiClient->get('/posts', ['tag' => $name]);
        
        View::render('tags.show', [
            'user' => $this->auth->user(),
            'config' => $this->config,
            'posts' => $response['success'] ? $response['data']['posts'] : [],
            'tag' => $name,
            'pagination' => $response['data']['pagination'] ?? null
        ]);
    }
}
?>