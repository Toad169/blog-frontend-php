<?php
// src/Core/ApiClient.php - FIXED VERSION
namespace BlogFrontend\Core;

class ApiClient {
    private $baseUrl;
    
    public function __construct($baseUrl) {
        $this->baseUrl = rtrim($baseUrl, '/');
    }
    
    public function request($endpoint, $method = 'GET', $data = null, $token = null) {
        $url = $this->baseUrl . $endpoint;
        
        // Handle GET request with query parameters
        if (strtoupper($method) === 'GET' && $data && is_array($data)) {
            $queryString = http_build_query($data);
            $url .= '?' . $queryString;
        }
        
        $ch = curl_init();
        
        $headers = [
            'Content-Type: application/json',
        ];
        
        if ($token) {
            $headers[] = 'Authorization: Bearer ' . $token;
        }
        
        curl_setopt_array($ch, [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CUSTOMREQUEST => strtoupper($method),
            CURLOPT_HTTPHEADER => $headers,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_SSL_VERIFYPEER => false,
        ]);
        
        // Only add POST data for non-GET requests
        if ($data && in_array(strtoupper($method), ['POST', 'PUT', 'PATCH'])) {
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        }
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        curl_close($ch);
        
        if ($error) {
            return [
                'success' => false,
                'error' => 'Connection error: ' . $error,
                'data' => null,
                'status' => 0
            ];
        }
        
        $responseData = json_decode($response, true);
        
        if (json_last_error() !== JSON_ERROR_NONE) {
            return [
                'success' => false,
                'error' => 'Invalid response from server',
                'data' => $response,
                'status' => $httpCode
            ];
        }
        
        $success = $httpCode >= 200 && $httpCode < 300;
        
        return [
            'success' => $success,
            'status' => $httpCode,
            'data' => $responseData,
            'error' => !$success ? ($responseData['error'] ?? 'Unknown error occurred') : null
        ];
    }
    
    // Convenience methods
    public function get($endpoint, $data = null, $token = null) {
        return $this->request($endpoint, 'GET', $data, $token);
    }
    
    public function post($endpoint, $data, $token = null) {
        return $this->request($endpoint, 'POST', $data, $token);
    }
    
    public function put($endpoint, $data, $token = null) {
        return $this->request($endpoint, 'PUT', $data, $token);
    }
    
    public function delete($endpoint, $token = null) {
        return $this->request($endpoint, 'DELETE', null, $token);
    }
}
?>