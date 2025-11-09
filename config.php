<?php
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
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
        'Authorization: Bearer ' . $token
    ]);
    
    if ($options['method'] ?? 'GET' === 'POST') {
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($options['data'] ?? []));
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
?>