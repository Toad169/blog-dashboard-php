<?php
require_once '../config.php';
requireAuth();

// Handle post deletion
if (isset($_GET['delete'])) {
    $slug = $_GET['delete'];
    $response = apiRequest("/posts/$slug", ['method' => 'DELETE']);
    
    if ($response['success']) {
        $_SESSION['message'] = 'Post deleted successfully';
        $_SESSION['message_type'] = 'success';
    } else {
        $_SESSION['message'] = 'Failed to delete post: ' . ($response['data']['error'] ?? 'Unknown error');
        $_SESSION['message_type'] = 'error';
    }
    header('Location: index.php');
    exit;
}

// Fetch posts with pagination
$page = $_GET['page'] ?? 1;
$response = apiRequest("/posts?page=$page&limit=10");
$posts = $response['success'] ? $response['data']['posts'] : [];
$pagination = $response['success'] ? $response['data']['pagination'] : null;

// Fetch categories for filter
$categoriesResponse = apiRequest('/categories');
$categories = $categoriesResponse['success'] ? $categoriesResponse['data']['categories'] : [];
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
            <!-- Messages -->
            <?php if (isset($_SESSION['message'])): ?>
                <div class="mb-6 p-4 rounded-lg <?= $_SESSION['message_type'] == 'success' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' ?>">
                    <?= $_SESSION['message'] ?>
                </div>
                <?php unset($_SESSION['message']); unset($_SESSION['message_type']); ?>
            <?php endif; ?>

            <div class="flex justify-between items-center mb-6">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">Posts</h1>
                    <p class="text-gray-600">Manage your blog posts and content</p>
                </div>
                <a href="create.php" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
                    + New Post
                </a>
            </div>

            <!-- Search and Filters -->
            <div class="bg-white rounded-lg shadow-sm p-6 mb-6">
                <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div>
                        <input type="text" name="search" placeholder="Search posts..." 
                               value="<?= htmlspecialchars($_GET['search'] ?? '') ?>"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div>
                        <select name="category" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <option value="">All Categories</option>
                            <?php foreach ($categories as $category): ?>
                                <option value="<?= $category['title'] ?>" <?= ($_GET['category'] ?? '') == $category['title'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($category['title']) ?> (<?= $category['_count']['posts'] ?? 0 ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <button type="submit" class="w-full bg-blue-600 text-white py-2 px-4 rounded-lg hover:bg-blue-700 transition">
                            Filter
                        </button>
                    </div>
                    <div>
                        <a href="index.php" class="w-full bg-gray-200 text-gray-700 py-2 px-4 rounded-lg hover:bg-gray-300 transition block text-center">
                            Clear
                        </a>
                    </div>
                </form>
            </div>

            <!-- Posts Table -->
            <div class="bg-white rounded-lg shadow-sm overflow-hidden">
                <?php if (empty($posts)): ?>
                    <div class="text-center py-12">
                        <p class="text-gray-600 mb-4">No posts found</p>
                        <a href="create.php" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
                            Create Your First Post
                        </a>
                    </div>
                <?php else: ?>
                    <table class="w-full">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Post</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Categories</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Engagement</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            <?php foreach ($posts as $post): ?>
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4">
                                    <div class="flex items-center">
                                        <?php if ($post['imageUrl']): ?>
                                            <img src="<?= $UPLOADS_URL . $post['imageUrl'] ?>" 
                                                 alt="<?= htmlspecialchars($post['title']) ?>"
                                                 class="w-12 h-12 rounded-lg object-cover mr-4">
                                        <?php endif; ?>
                                        <div>
                                            <div class="font-medium text-gray-900"><?= htmlspecialchars($post['title']) ?></div>
                                            <div class="text-sm text-gray-500">
                                                <?= strlen($post['content']) > 100 ? substr($post['content'], 0, 100) . '...' : $post['content'] ?>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex flex-wrap gap-1">
                                        <?php foreach (array_slice($post['categories'], 0, 2) as $postCategory): ?>
                                            <span class="bg-gray-100 text-gray-600 px-2 py-1 rounded text-xs">
                                                <?= htmlspecialchars($postCategory['category']['title']) ?>
                                            </span>
                                        <?php endforeach; ?>
                                        <?php if (count($post['categories']) > 2): ?>
                                            <span class="text-xs text-gray-400">+<?= count($post['categories']) - 2 ?> more</span>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-600">
                                    <?= date('M j, Y', strtotime($post['createdAt'])) ?>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-600">
                                    <div class="flex space-x-4">
                                        <span>💬 <?= $post['_count']['comments'] ?? 0 ?></span>
                                        <span>👍 <?= $post['_count']['votes'] ?? 0 ?></span>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex space-x-2">
                                        <a href="edit.php?slug=<?= $post['slug'] ?>" 
                                           class="text-blue-600 hover:text-blue-900 text-sm font-medium">Edit</a>
                                        <a href="?delete=<?= $post['slug'] ?>" 
                                           onclick="return confirm('Are you sure you want to delete this post?')"
                                           class="text-red-600 hover:text-red-900 text-sm font-medium">Delete</a>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>

                    <!-- Pagination -->
                    <?php if ($pagination && $pagination['pages'] > 1): ?>
                    <div class="px-6 py-4 border-t border-gray-200 flex items-center justify-between">
                        <div class="text-sm text-gray-700">
                            Showing <?= $pagination['page'] * $pagination['limit'] - $pagination['limit'] + 1 ?> to 
                            <?= min($pagination['page'] * $pagination['limit'], $pagination['total']) ?> of
                            <?= $pagination['total'] ?> posts
                        </div>
                        <div class="flex space-x-2">
                            <?php if ($pagination['page'] > 1): ?>
                                <a href="?page=<?= $pagination['page'] - 1 ?>" 
                                   class="px-3 py-2 border border-gray-300 rounded-lg hover:bg-gray-50">Previous</a>
                            <?php endif; ?>
                            
                            <?php for ($i = 1; $i <= $pagination['pages']; $i++): ?>
                                <a href="?page=<?= $i ?>" 
                                   class="px-3 py-2 border rounded-lg <?= $i == $pagination['page'] ? 'bg-blue-600 text-white border-blue-600' : 'border-gray-300 hover:bg-gray-50' ?>">
                                    <?= $i ?>
                                </a>
                            <?php endfor; ?>
                            
                            <?php if ($pagination['page'] < $pagination['pages']): ?>
                                <a href="?page=<?= $pagination['page'] + 1 ?>" 
                                   class="px-3 py-2 border border-gray-300 rounded-lg hover:bg-gray-50">Next</a>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </main>
    </div>
</body>
</html>