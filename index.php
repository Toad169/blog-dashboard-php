<?php
require_once 'auth.php';
require_once 'config.php';
requireAuth();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard - Blog Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <!-- Header -->
    <nav class="bg-white shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <h1 class="text-xl font-bold">Blog Dashboard</h1>
                </div>
                <div class="flex items-center space-x-4">
                    <span>Welcome, <?= htmlspecialchars(getUser()['username']) ?></span>
                    <a href="logout.php" class="text-red-600 hover:text-red-800">Logout</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Sidebar & Main Content -->
    <div class="flex">
        <!-- Sidebar -->
        <div class="w-64 bg-white min-h-screen shadow-md">
            <nav class="mt-6">
                <a href="index.php" 
                   class="block py-3 px-6 text-gray-700 hover:bg-blue-50 hover:text-blue-600">
                   Dashboard
                </a>
                <a href="posts/index.php" 
                   class="block py-3 px-6 text-gray-700 hover:bg-blue-50 hover:text-blue-600">
                   Posts
                </a>
                <a href="categories/index.php" 
                   class="block py-3 px-6 text-gray-700 hover:bg-blue-50 hover:text-blue-600">
                   Categories
                </a>
            </nav>
        </div>

        <!-- Main Content -->
        <main class="flex-1 p-8">
            <h2 class="text-2xl font-bold mb-6">Dashboard Overview</h2>
            
            <?php
            // Fetch stats from your Express API
            $postsResponse = apiRequest('/posts?limit=5');
            $categoriesResponse = apiRequest('/categories');
            
            if ($postsResponse['success'] && $categoriesResponse['success']):
                $posts = $postsResponse['data']['posts'] ?? [];
                $categories = $categoriesResponse['data']['categories'] ?? [];
            ?>
            
            <!-- Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="bg-white p-6 rounded-lg shadow-sm">
                    <h3 class="text-lg font-semibold mb-2">Total Posts</h3>
                    <p class="text-3xl font-bold text-blue-600"><?= count($posts) ?></p>
                </div>
                
                <div class="bg-white p-6 rounded-lg shadow-sm">
                    <h3 class="text-lg font-semibold mb-2">Categories</h3>
                    <p class="text-3xl font-bold text-green-600"><?= count($categories) ?></p>
                </div>
                
                <div class="bg-white p-6 rounded-lg shadow-sm">
                    <h3 class="text-lg font-semibold mb-2">Recent Activity</h3>
                    <p class="text-3xl font-bold text-purple-600">+12%</p>
                </div>
            </div>

            <!-- Recent Posts -->
            <div class="bg-white rounded-lg shadow-sm p-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-xl font-semibold">Recent Posts</h3>
                    <a href="posts/create.php" 
                       class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                       New Post
                    </a>
                </div>
                
                <?php if (empty($posts)): ?>
                    <p class="text-gray-600">No posts yet. <a href="posts/create.php" class="text-blue-600">Create your first post</a>.</p>
                <?php else: ?>
                    <div class="space-y-4">
                        <?php foreach (array_slice($posts, 0, 3) as $post): ?>
                            <div class="border border-gray-200 rounded-lg p-4 hover:bg-gray-50">
                                <h4 class="font-semibold"><?= htmlspecialchars($post['title']) ?></h4>
                                <p class="text-sm text-gray-600">
                                    <?= date('M j, Y', strtotime($post['createdAt'])) ?> • 
                                    <?= $post['_count']['comments'] ?? 0 ?> comments
                                </p>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
            
            <?php else: ?>
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                    Failed to load dashboard data
                </div>
            <?php endif; ?>
        </main>
    </div>
</body>
</html>