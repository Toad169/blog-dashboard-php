<?php
require_once 'includes/auth.php';
requireAuth();

$auth = getAuth();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $postId = $_POST['postId'] ?? '';
    $slug = $_POST['slug'] ?? '';
    $content = trim($_POST['content'] ?? '');
    
    if (empty($postId) || empty($content)) {
        $_SESSION['comment_error'] = 'Post ID and content are required';
        header('Location: post.php?slug=' . urlencode($slug));
        exit;
    }
    
    if (strlen($content) > 1000) {
        $_SESSION['comment_error'] = 'Comment must be less than 1000 characters';
        header('Location: post.php?slug=' . urlencode($slug));
        exit;
    }
    
    $result = $auth->createComment($postId, $content);
    
    if ($result['success']) {
        $_SESSION['comment_success'] = 'Comment posted successfully';
    } else {
        $_SESSION['comment_error'] = $result['error'] ?? 'Failed to post comment';
    }
    
    header('Location: post.php?slug=' . urlencode($slug));
    exit;
} else {
    header('Location: posts.php');
    exit;
}