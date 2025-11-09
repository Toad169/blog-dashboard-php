<?php
// config/config.php
session_start();

// API Configuration
define('API_BASE_URL', 'http://localhost:3000/api');
define('JWT_SECRET', '51610d16f777934e971657fb5fc542b3337ead38becdb07e8c5222f1e85ba78a'); // Should match your Express .env

// App Configuration
define('APP_NAME', 'Blog Dashboard');
define('APP_VERSION', '1.0.0');

// Auto-load classes
spl_autoload_register(function ($class) {
    $prefix = 'BlogDashboard\\';
    $base_dir = __DIR__ . '/../src/';
    
    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }
    
    $relative_class = substr($class, $len);
    $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';
    
    if (file_exists($file)) {
        require $file;
    }
});

// Error handling
if ($_SERVER['SERVER_NAME'] === 'localhost' || $_SERVER['SERVER_NAME'] === '127.0.0.1') {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}
?>