<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo APP_NAME; ?></title>
    <!-- REMOVE THE BASE TAG -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .sidebar {
            transition: all 0.3s ease;
        }
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }
            .sidebar.open {
                transform: translateX(0);
            }
        }
    </style>
</head>
<body class="bg-gray-50">
    <?php if (isLoggedIn()): ?>
    <!-- Mobile menu button -->
    <button id="menuToggle" class="md:hidden fixed top-4 left-4 z-50 p-2 bg-blue-600 text-white rounded-lg">
        <i class="fas fa-bars"></i>
    </button>
    
    <!-- Sidebar -->
    <div id="sidebar" class="sidebar fixed inset-y-0 left-0 z-40 w-64 bg-white shadow-lg">
        <div class="p-6 border-b">
            <h1 class="text-xl font-bold text-gray-800"><?php echo APP_NAME; ?></h1>
            <p class="text-sm text-gray-600">Dashboard</p>
        </div>
        
        <nav class="p-4">
            <!-- Use simple relative paths -->
            <a href="dashboard.php" class="flex items-center space-x-3 p-3 rounded-lg text-gray-700 hover:bg-blue-50 hover:text-blue-600 mb-2">
                <i class="fas fa-tachometer-alt w-5"></i>
                <span>Dashboard</span>
            </a>

            <!-- Add to navigation -->
            <a href="posts.php" class="flex items-center space-x-3 p-3 rounded-lg text-gray-700 hover:bg-blue-50 hover:text-blue-600 mb-2">
                <i class="fas fa-newspaper w-5"></i>
                <span>Posts</span>
            </a>

            <a href="categories.php" class="flex items-center space-x-3 p-3 rounded-lg text-gray-700 hover:bg-blue-50 hover:text-blue-600 mb-2">
                <i class="fas fa-tags w-5"></i>
                <span>Categories</span>
            </a>

            <?php if (isAdmin()): ?>
            <a href="users.php" class="flex items-center space-x-3 p-3 rounded-lg text-gray-700 hover:bg-blue-50 hover:text-blue-600 mb-2">
                <i class="fas fa-users w-5"></i>
                <span>User Management</span>
            </a>
            <?php endif; ?>
            
            <a href="profile.php" class="flex items-center space-x-3 p-3 rounded-lg text-gray-700 hover:bg-blue-50 hover:text-blue-600 mb-2">
                <i class="fas fa-user w-5"></i>
                <span>Profile</span>
            </a>
            
            <a href="logout.php" class="flex items-center space-x-3 p-3 rounded-lg text-red-600 hover:bg-red-50">
                <i class="fas fa-sign-out-alt w-5"></i>
                <span>Logout</span>
            </a>
        </nav>
    </div>

    <!-- Main content area -->
    <div class="md:ml-64 min-h-screen">
    <?php endif; ?>