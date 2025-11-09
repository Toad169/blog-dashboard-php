<?php
require_once 'includes/auth.php';

if (isLoggedIn()) {
    $auth->logout();
}

redirect('login.php');
exit;
?>