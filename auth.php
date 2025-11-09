<?php
session_start();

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
?>