<?php
require_once '../auth.php';
require_once '../config.php';
requireAuth();

// Handle post deletion
if (isset($_GET['delete'])) {
    $slug = $_GET['delete'];
    apiRequest("/posts/$slug", ['method' => 'DELETE']);
    header('Location: index.php');
    exit;
}

// Fetch posts
$response = apiRequest('/posts');
$posts = $response['success'] ? $response['data']['posts'] : [];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Posts - Blog Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <?php include '../header.php'; ?>
    
    <div class="flex">
        <?php include '../sidebar.php'; ?>
        
        <main class="flex-1 p-8">
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-2xl font-bold">Posts</h1>
                <a href="create.php" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                    New Post
                </a>
            </div>

            <div class="bg-white rounded-lg shadow-sm overflow-hidden">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Title</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        <?php foreach ($posts as $post): ?>
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4">
                                <div class="font-medium"><?= htmlspecialchars($post['title']) ?></div>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600">
                                <?= date('M j, Y', strtotime($post['createdAt'])) ?>
                            </td>
                            <td class="px-6 py-4">
                                <a href="edit.php?slug=<?= $post['slug'] ?>" class="text-blue-600 hover:text-blue-900 mr-3">Edit</a>
                                <a href="?delete=<?= $post['slug'] ?>" 
                                   onclick="return confirm('Are you sure?')"
                                   class="text-red-600 hover:text-red-900">Delete</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</body>
</html>