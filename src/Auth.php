<?php
namespace BlogDashboard;

class Auth {
    private $apiClient;
    
    public function __construct(ApiClient $apiClient) {
        $this->apiClient = $apiClient;
    }
    
    public function login($email, $password) {
        $response = $this->apiClient->request('/auth/login', 'POST', [
            'email' => $email,
            'password' => $password
        ]);
        
        if ($response['success'] && isset($response['data']['token'])) {
            $this->apiClient->setToken($response['data']['token']);
            $_SESSION['user'] = $response['data']['user'];
            return [
                'success' => true,
                'user' => $response['data']['user']
            ];
        }
        
        return [
            'success' => false,
            'error' => $response['error'] ?? 'Login failed'
        ];
    }
    
    public function logout() {
        // Call logout endpoint
        $this->apiClient->request('/auth/logout', 'POST');
        
        // Clear session
        unset($_SESSION['user']);
        unset($_SESSION['user_token']);
        session_destroy();
        
        return true;
    }
    
    public function getCurrentUser() {
        return $_SESSION['user'] ?? null;
    }
    
    public function isLoggedIn() {
        $user = $this->getCurrentUser();
        return $user && $this->apiClient->isAuthenticated();
    }
    
    public function requireAuth() {
        if (!$this->isLoggedIn()) {
            header('Location: /login.php');
            exit;
        }
    }
    
    public function requireGuest() {
        if ($this->isLoggedIn()) {
            header('Location: /dashboard.php');
            exit;
        }
    }
    
    public function updateProfile($data) {
        $response = $this->apiClient->request('/users/profile', 'PUT', $data);
        return $response;
    }
    
    public function changePassword($currentPassword, $newPassword) {
        $response = $this->apiClient->request('/users/profile', 'PUT', [
            'currentPassword' => $currentPassword,
            'newPassword' => $newPassword
        ]);
        return $response;
    }
}
?>