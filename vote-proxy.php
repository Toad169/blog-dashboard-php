<?php
require_once 'includes/auth.php';
requireAuth();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    
    $targetId = $input['targetId'] ?? '';
    $targetType = $input['targetType'] ?? '';
    $type = $input['type'] ?? '';
    
    if (empty($targetId) || empty($targetType) || empty($type)) {
        http_response_code(400);
        echo json_encode(['error' => 'Missing required fields']);
        exit;
    }
    
    $auth = getAuth();
    $result = $auth->vote($targetId, $targetType, $type);
    
    header('Content-Type: application/json');
    
    if ($result['success']) {
        // Return the vote data in the expected format
        echo json_encode($result['data']);
    } else {
        http_response_code(400);
        echo json_encode(['error' => $result['error'] ?? 'Vote failed']);
    }
    exit;
}

http_response_code(405);
echo json_encode(['error' => 'Method not allowed']);
?>