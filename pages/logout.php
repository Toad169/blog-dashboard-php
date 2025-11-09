<?php
require_once '../includes/auth.php';

if (isLoggedIn()) {
    $auth->logout();
}

header('Location: /login.php');
exit;
?>