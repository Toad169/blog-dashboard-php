<?php
namespace BlogDashboard;

class ApiClient {
    private $baseUrl;
    private $token;
    private $lastMethodUsed = '';
    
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
        // Try cURL first if available
        if (function_exists('curl_version')) {
            $this->lastMethodUsed = 'cURL';
            $result = $this->curlRequest($endpoint, $method, $data);
            
            // If cURL failed, try fallback
            if (!$result['success'] && strpos($result['error'], 'Connection error') !== false) {
                $this->lastMethodUsed = 'file_get_contents (fallback)';
                $result = $this->fallbackRequest($endpoint, $method, $data);
            }
            
            return $result;
        } else {
            $this->lastMethodUsed = 'file_get_contents';
            return $this->fallbackRequest($endpoint, $method, $data);
        }
    }
    
    // Debug method to see which transport was used
    public function getLastMethodUsed() {
        return $this->lastMethodUsed;
    }
    
    private function curlRequest($endpoint, $method = 'GET', $data = null) {
        $url = $this->baseUrl . $endpoint;
        $ch = \curl_init();
        
        $headers = [
            'Content-Type: application/json',
        ];
        
        if ($this->token) {
            $headers[] = 'Authorization: Bearer ' . $this->token;
        }
        
        \curl_setopt_array($ch, [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CUSTOMREQUEST => strtoupper($method),
            CURLOPT_HTTPHEADER => $headers,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_SSL_VERIFYPEER => false,
        ]);
        
        if ($data && in_array(strtoupper($method), ['POST', 'PUT', 'PATCH'])) {
            \curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        }
        
        $response = \curl_exec($ch);
        $httpCode = \curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = \curl_error($ch);
        \curl_close($ch);
        
        if ($error) {
            // If cURL fails, fall back to file_get_contents
            return $this->fallbackRequest($endpoint, $method, $data);
        }
        
        return $this->processResponse($response, $httpCode);
    }
    
    private function fallbackRequest($endpoint, $method = 'GET', $data = null) {
        $url = $this->baseUrl . $endpoint;
        
        $headers = [
            'Content-Type: application/json',
        ];
        
        if ($this->token) {
            $headers[] = 'Authorization: Bearer ' . $this->token;
        }
        
        $options = [
            'http' => [
                'method' => strtoupper($method),
                'header' => implode("\r\n", $headers),
                'timeout' => 30,
                'ignore_errors' => true
            ]
        ];
        
        if ($data && in_array(strtoupper($method), ['POST', 'PUT', 'PATCH'])) {
            $options['http']['content'] = json_encode($data);
        }
        
        $context = stream_context_create($options);
        
        try {
            $response = @file_get_contents($url, false, $context);
            
            if ($response === false) {
                $error = error_get_last();
                return [
                    'success' => false,
                    'error' => 'Connection failed: ' . ($error['message'] ?? 'Unknown error'),
                    'data' => null,
                    'status' => 0
                ];
            }
            
            // Parse HTTP response code
            $httpCode = 500;
            if (isset($http_response_header[0])) {
                preg_match('/HTTP\/[0-9.]+\s+([0-9]+)/', $http_response_header[0], $matches);
                $httpCode = isset($matches[1]) ? (int)$matches[1] : 500;
            }
            
            return $this->processResponse($response, $httpCode);
            
        } catch (\Exception $e) {
            return [
                'success' => false,
                'error' => 'Connection error: ' . $e->getMessage(),
                'data' => null,
                'status' => 0
            ];
        }
    }
    
    private function processResponse($response, $httpCode) {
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
    
    public function isAuthenticated() {
        if (!$this->token) {
            return false;
        }
        
        $response = $this->request('/auth/me');
        return $response['success'];
    }
}
?>