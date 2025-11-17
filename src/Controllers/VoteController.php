<?php
// src/Controllers/VoteController.php
namespace BlogFrontend\Controllers;

use BlogFrontend\Core\View;
use BlogFrontend\Core\Auth;

class VoteController {
    private $config;
    private $auth;
    private $apiClient;
    
    public function __construct($config) {
        $this->config = $config;
        $this->auth = new Auth($config);
        $this->apiClient = new \BlogFrontend\Core\ApiClient($config['api_url']);
    }
    
    // Store vote (logged-in users only)
    public function store() {
        if (!$this->auth->check()) {
            http_response_code(401);
            echo json_encode(['error' => 'Please login to vote']);
            exit;
        }
        
        $voteData = [
            'targetId' => $_POST['targetId'] ?? '',
            'targetType' => $_POST['targetType'] ?? '', // 'post' or 'comment'
            'type' => $_POST['type'] ?? '' // 'up' or 'down'
        ];
        
        $response = $this->apiClient->post('/votes', $voteData, $this->auth->getToken());
        
        header('Content-Type: application/json');
        echo json_encode($response);
        exit;
    }
}
?>