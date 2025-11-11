<?php
require_once 'includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $targetId = $_GET['targetId'] ?? '';
    $targetType = $_GET['targetType'] ?? '';
    
    if (empty($targetId) || empty($targetType)) {
        http_response_code(400);
        echo json_encode(['error' => 'Missing required parameters']);
        exit;
    }
    
    $auth = getAuth();
    $result = $auth->getVoteCounts($targetId, $targetType);
    
    header('Content-Type: application/json');
    
    if ($result['success']) {
        echo json_encode($result['data']);
    } else {
        http_response_code(400);
        echo json_encode(['error' => $result['error'] ?? 'Failed to get vote counts']);
    }
    exit;
}

http_response_code(405);
echo json_encode(['error' => 'Method not allowed']);
?>