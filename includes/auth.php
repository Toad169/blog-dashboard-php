<?php
// includes/auth.php
require_once __DIR__ . '/../config/config.php';

// Initialize API Client and Auth
$apiClient = new BlogDashboard\ApiClient(API_BASE_URL);
$auth = new BlogDashboard\Auth($apiClient);

// Helper functions
function isLoggedIn() {
    global $auth;
    return $auth->isLoggedIn();
}

function getCurrentUser() {
    global $auth;
    return $auth->getCurrentUser();
}

function requireAuth() {
    global $auth;
    $auth->requireAuth();
}

function requireGuest() {
    global $auth;
    $auth->requireGuest();
}
?>