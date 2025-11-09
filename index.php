<?php
require_once 'includes/auth.php';

if (isLoggedIn()) {
    redirect('dashboard.php');
} else {
    redirect('login.php');
}
exit;
?>