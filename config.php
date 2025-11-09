<?php
session_start();

// Dashboard configuration
$API_BASE_URL = 'http://localhost:3000/api';
$UPLOADS_URL = 'http://localhost:3000/uploads';

// Helper function to make API calls
function apiRequest($endpoint, $options = []) {
    global $API_BASE_URL;
    
    $token = $_SESSION['auth_token'] ?? '';
    $url = $API_BASE_URL . $endpoint;
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    
    $headers = ['Authorization: Bearer ' . $token];
    
    // Handle file uploads
    if (isset($options['multipart']) && $options['multipart']) {
        curl_setopt($ch, CURLOPT_POSTFIELDS, $options['data']);
    } else {
        $headers[] = 'Content-Type: application/json';
        if (isset($options['data'])) {
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($options['data']));
        }
    }
    
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    
    $method = $options['method'] ?? 'GET';
    if ($method !== 'GET') {
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $method);
    }
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    return [
        'success' => $httpCode >= 200 && $httpCode < 300,
        'data' => json_decode($response, true),
        'status' => $httpCode
    ];
}

// Authentication helpers
function isLoggedIn() {
    return isset($_SESSION['user']) && isset($_SESSION['auth_token']);
}

function requireAuth() {
    if (!isLoggedIn()) {
        header('Location: login.php');
        exit;
    }
}

function getUser() {
    return $_SESSION['user'] ?? null;
}

function isAdmin() {
    $user = getUser();
    return $user && $user['role'] === 'admin';
}

function requireAdmin() {
    requireAuth();
    if (!isAdmin()) {
        header('Location: index.php');
        exit;
    }
}
?>