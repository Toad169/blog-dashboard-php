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

function getAuth() {
    global $auth;
    return $auth;
}

// Simple redirect helper
function redirect($path) {
    header('Location: ' . $path);
    exit;
}

// Auth guards
function requireAuth() {
    if (!isLoggedIn()) {
        redirect('login.php');
    }
}

function requireGuest() {
    if (isLoggedIn()) {
        redirect('dashboard.php');
    }
}

// Add to existing helper functions

function isAdmin() {
    global $auth;
    return $auth->isAdmin();
}

function isModerator() {
    global $auth;
    return $auth->isModerator();
}

function requireAdmin() {
    global $auth;
    $auth->requireAdmin();
}

function requireModerator() {
    global $auth;
    $auth->requireModerator();
}
?>