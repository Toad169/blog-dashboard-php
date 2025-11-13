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

    // Add to existing Auth class

    // Post Management
    public function getAllPosts($page = 1, $limit = 10, $filters = []) {
        $query = http_build_query(array_merge(['page' => $page, 'limit' => $limit], $filters));
        $response = $this->apiClient->request("/posts?$query", 'GET');
        return $response;
    }

    public function getPost($slug) {
        $response = $this->apiClient->request("/posts/$slug", 'GET');
        return $response;
    }

    public function createPost($data) {
        // Handle file upload if needed
        $response = $this->apiClient->request('/posts', 'POST', $data);
        return $response;
    }

    public function updatePost($slug, $data) {
        $response = $this->apiClient->request("/posts/$slug", 'PUT', $data);
        return $response;
    }

    public function deletePost($slug) {
        $response = $this->apiClient->request("/posts/$slug", 'DELETE');
        return $response;
    }

    // Category Management
    public function getAllCategories() {
        $response = $this->apiClient->request('/categories', 'GET');
        return $response;
    }

    public function getCategory($id) {
        $response = $this->apiClient->request("/categories/$id", 'GET');
        return $response;
    }

    public function createCategory($title) {
        $response = $this->apiClient->request('/categories', 'POST', ['title' => $title]);
        return $response;
    }

    public function updateCategory($id, $title) {
        $response = $this->apiClient->request("/categories/$id", 'PUT', ['title' => $title]);
        return $response;
    }

    public function deleteCategory($id) {
        $response = $this->apiClient->request("/categories/$id", 'DELETE');
        return $response;
    }

    public function getCategoryPosts($categoryId, $page = 1, $limit = 10) {
        $response = $this->apiClient->request("/categories/$categoryId/posts?page=$page&limit=$limit", 'GET');
        return $response;
    }

    // Add to Auth class
    public function getPostPublic($slug) {
        // This doesn't require authentication token
        $tempClient = new ApiClient(API_BASE_URL);
        $response = $tempClient->request("/posts/$slug", 'GET');
        return $response;
    }

    // Add to Auth class
    public function getToken() {
        return $this->apiClient->getToken();
    }

    // Add to Auth class
    public function createComment($postId, $content) {
        $response = $this->apiClient->request('/comments', 'POST', [
            'postId' => $postId,
            'content' => $content
        ]);
        return $response;
    }

    // Add to Auth class

    // Voting methods
    // In the vote method, make sure we're using the full endpoint path
    public function vote($targetId, $targetType, $type) {
        $response = $this->apiClient->request('/votes', 'POST', [
            'targetId' => $targetId,
            'targetType' => $targetType,
            'type' => $type
        ]);
        
        // Log for debugging
        error_log("Vote API Response: " . json_encode($response));
        
        return $response;
    }

    public function getVoteCounts($targetId, $targetType) {
        $response = $this->apiClient->request("/votes/counts/$targetId/$targetType", 'GET');
        return $response;
    }

    public function getUserVote($targetId, $targetType) {
        $response = $this->apiClient->request("/votes/$targetId/$targetType", 'GET');
        return $response;
    }

    public function getUserVotes() {
        $response = $this->apiClient->request('/votes/user', 'GET');
        return $response;
    }

    // Add to your existing Auth class in Auth.php

    public function createUser($userData) {
        $response = $this->apiClient->request('/auth/register', 'POST', $userData);
        return $response;
    }

    public function updateUserProfile($userId, $userData) {
        // Note: This would require a new endpoint in your Express API
        // For now, we'll handle basic updates
        $response = $this->apiClient->request("/users/$userId", 'PUT', $userData);
        return $response;
    }

    public function getUserStats() {
        // Get overall user statistics
        $response = $this->apiClient->request('/users/stats', 'GET');
        return $response;
    }

    // Add to your existing Auth class in Auth.php

    public function getDashboardStats() {
        // Get posts count
        $postsResponse = $this->apiClient->request('/posts?limit=1', 'GET');
        $totalPosts = $postsResponse['success'] ? ($postsResponse['data']['pagination']['total'] ?? 0) : 0;
        
        // Get users count
        $usersResponse = $this->apiClient->request('/users?limit=1', 'GET');
        $totalUsers = $usersResponse['success'] ? ($usersResponse['data']['pagination']['total'] ?? 0) : 0;
        
        // Get comments count (you might need to implement this endpoint)
        $commentsResponse = $this->apiClient->request('/comments/stats', 'GET');
        $totalComments = $commentsResponse['success'] ? ($commentsResponse['data']['total'] ?? 0) : 0;
        
        // Get recent activity
        $recentPostsResponse = $this->apiClient->request('/posts?limit=5&sortBy=createdAt&sortOrder=desc', 'GET');
        $recentPosts = $recentPostsResponse['success'] ? ($recentPostsResponse['data']['posts'] ?? []) : [];
        
        // Get user's own posts count
        $userPostsResponse = $this->apiClient->request('/posts?limit=1', 'GET');
        $userPostsCount = $userPostsResponse['success'] ? ($userPostsResponse['data']['pagination']['total'] ?? 0) : 0;
        
        return [
            'success' => true,
            'data' => [
                'totalPosts' => $totalPosts,
                'totalUsers' => $totalUsers,
                'totalComments' => $totalComments,
                'userPostsCount' => $userPostsCount,
                'recentPosts' => $recentPosts
            ]
        ];
    }

    public function getRecentActivity() {
        // Get recent posts, comments, and user registrations
        $recentPostsResponse = $this->apiClient->request('/posts?limit=10&sortBy=createdAt&sortOrder=desc', 'GET');
        $recentPosts = $recentPostsResponse['success'] ? ($recentPostsResponse['data']['posts'] ?? []) : [];
        
        $recentUsersResponse = $this->apiClient->request('/users?limit=5&sortBy=createdAt&sortOrder=desc', 'GET');
        $recentUsers = $recentUsersResponse['success'] ? ($recentUsersResponse['data']['users'] ?? []) : [];
        
        return [
            'success' => true,
            'data' => [
                'recentPosts' => $recentPosts,
                'recentUsers' => $recentUsers
            ]
        ];
    }

}
?>