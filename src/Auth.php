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
        if (!$user || !$this->apiClient->getToken()) {
            return false;
        }
        
        // Verify token is still valid
        $response = $this->apiClient->request('/auth/me');
        return $response['success'];
    }
    
    public function updateProfile($data) {
        $response = $this->apiClient->request('/users/profile', 'PUT', $data);
        
        if ($response['success'] && isset($response['data'])) {
            // Update session with new user data
            $_SESSION['user'] = array_merge($_SESSION['user'], $response['data']);
        }
        
        return $response;
    }
    
    public function changePassword($currentPassword, $newPassword) {
        $response = $this->apiClient->request('/users/profile', 'PUT', [
            'currentPassword' => $currentPassword,
            'newPassword' => $newPassword
        ]);
        
        return $response;
    }
    
    public function refreshUserData() {
        $response = $this->apiClient->request('/auth/me');
        if ($response['success'] && isset($response['data']['user'])) {
            $_SESSION['user'] = $response['data']['user'];
            return true;
        }
        return false;
    }

    // Add to existing Auth class

    public function getAllUsers($page = 1, $limit = 10) {
        $response = $this->apiClient->request("/users?page=$page&limit=$limit", 'GET');
        return $response;
    }

    public function getUserById($userId) {
        $response = $this->apiClient->request("/users/$userId", 'GET');
        return $response;
    }

    public function updateUser($userId, $data) {
        $response = $this->apiClient->request("/users/$userId", 'PUT', $data);
        return $response;
    }

    public function deleteUser($userId) {
        $response = $this->apiClient->request("/users/$userId", 'DELETE');
        return $response;
    }

    public function verifyUser($userId) {
        $response = $this->apiClient->request("/users/$userId/verify", 'PUT');
        return $response;
    }

    public function changeUserRole($userId, $role) {
        $response = $this->apiClient->request("/users/$userId/role", 'PUT', ['role' => $role]);
        return $response;
    }

    public function isAdmin() {
        $user = $this->getCurrentUser();
        return $user && $user['role'] === 'admin';
    }

    public function isModerator() {
        $user = $this->getCurrentUser();
        return $user && in_array($user['role'], ['admin', 'mod']);
    }

    public function requireAdmin() {
        if (!$this->isAdmin()) {
            redirect('dashboard.php');
        }
    }

    public function requireModerator() {
        if (!$this->isModerator()) {
            redirect('dashboard.php');
        }
    }
}
?>