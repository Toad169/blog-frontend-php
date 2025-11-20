<?php
// src/Controllers/VoteController.php - FIXED VERSION
namespace BlogFrontend\Controllers;

class VoteController {
    private $config;
    private $auth;
    private $apiClient;
    
    public function __construct($config) {
        $this->config = $config;
        $this->auth = new \BlogFrontend\Core\Auth($config);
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
            'targetType' => $_POST['targetType'] ?? '',
            'type' => $_POST['type'] ?? ''
        ];

        // Validate input
        if (empty($voteData['targetId']) || empty($voteData['targetType']) || empty($voteData['type'])) {
            http_response_code(400);
            echo json_encode(['success' => false, 'error' => 'Missing required fields']);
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
        if (empty($targetId) || empty($targetType)) {
            http_response_code(400);
            echo json_encode(['success' => false, 'error' => 'Missing parameters']);
            exit;
        }

        $token = $this->auth->check() ? $this->auth->getToken() : null;
        $response = $this->apiClient->get("/votes/{$targetId}/{$targetType}", null, $token);
        
        header('Content-Type: application/json');
        echo json_encode($response);
        exit;
    }

    // Add this method to VoteController.php
    public function debug() {
        echo "<pre>";
        echo "Vote Debug Info:\n";
        
        // Test API connection
        $response = $this->apiClient->get('/api/debug-votes');
        echo "API Response for /api/debug-votes:\n";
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