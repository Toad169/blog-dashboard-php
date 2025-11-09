<?php
namespace BlogDashboard;

class ApiClient {
    private $baseUrl;
    private $token;
    
    public function __construct($baseUrl) {
        $this->baseUrl = rtrim($baseUrl, '/');
        $this->token = $_SESSION['user_token'] ?? null;
    }
    
    public function setToken($token) {
        $this->token = $token;
        $_SESSION['user_token'] = $token;
    }
    
    public function getToken() {
        return $this->token;
    }
    
    public function clearToken() {
        $this->token = null;
        unset($_SESSION['user_token']);
    }
    
    public function request($endpoint, $method = 'GET', $data = null) {
        $url = $this->baseUrl . $endpoint;
        $ch = curl_init();
        
        $headers = [
            'Content-Type: application/json',
        ];
        
        if ($this->token) {
            $headers[] = 'Authorization: Bearer ' . $this->token;
        }
        
        curl_setopt_array($ch, [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CUSTOMREQUEST => strtoupper($method),
            CURLOPT_HTTPHEADER => $headers,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_SSL_VERIFYPEER => false, // For development
        ]);
        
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
        
        // Handle non-JSON responses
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
    
    public function isAuthenticated() {
        if (!$this->token) {
            return false;
        }
        
        // Verify token is still valid by calling /auth/me
        $response = $this->request('/auth/me');
        return $response['success'];
    }
}
?>