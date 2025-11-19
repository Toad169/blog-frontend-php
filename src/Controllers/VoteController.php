<?php
// src/Controllers/VoteController.php - Updated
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
            echo json_encode(['success' => false, 'error' => 'Please login to vote']);
            exit;
        }
        
        $voteData = [
            'targetId' => $_POST['targetId'] ?? '',
            'targetType' => $_POST['targetType'] ?? '', // 'post' or 'comment'
            'type' => $_POST['type'] ?? '' // 'up' or 'down'
        ];

        // Validate input
        if (empty($voteData['targetId']) || empty($voteData['targetType']) || empty($voteData['type'])) {
            http_response_code(400);
            echo json_encode(['success' => false, 'error' => 'Missing required fields']);
            exit;
        }

        if (!in_array($voteData['targetType'], ['post', 'comment'])) {
            http_response_code(400);
            echo json_encode(['success' => false, 'error' => 'Invalid target type']);
            exit;
        }

        if (!in_array($voteData['type'], ['up', 'down'])) {
            http_response_code(400);
            echo json_encode(['success' => false, 'error' => 'Invalid vote type']);
            exit;
        }
        
        $response = $this->apiClient->post('/votes', $voteData, $this->auth->getToken());
        
        header('Content-Type: application/json');
        echo json_encode($response);
        exit;
    }

    // Get vote counts for a target
    public function getCounts($targetId = null, $targetType = null) {
        if (empty($targetId) || empty($targetType)) {
            http_response_code(400);
            echo json_encode(['success' => false, 'error' => 'Missing parameters']);
            exit;
        }

        $response = $this->apiClient->get("/votes/counts/{$targetId}/{$targetType}");
        
        header('Content-Type: application/json');
        echo json_encode($response);
        exit;
    }

    // Get user's vote for a target
    public function getUserVote($targetId = null, $targetType = null) {
        if (!$this->auth->check()) {
            echo json_encode(['vote' => null]);
            exit;
        }

        if (empty($targetId) || empty($targetType)) {
            http_response_code(400);
            echo json_encode(['success' => false, 'error' => 'Missing parameters']);
            exit;
        }

        $response = $this->apiClient->get("/votes/{$targetId}/{$targetType}", $this->auth->getToken());
        
        header('Content-Type: application/json');
        echo json_encode($response);
        exit;
    }
}
?>