<?php
require_once '../config.php';
requireAuth();

// Handle category deletion
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $response = apiRequest("/categories/$id", ['method' => 'DELETE']);
    
    if ($response['success']) {
        $_SESSION['message'] = 'Category deleted successfully';
        $_SESSION['message_type'] = 'success';
    } else {
        $_SESSION['message'] = 'Failed to delete category: ' . ($response['data']['error'] ?? 'Unknown error');
        $_SESSION['message_type'] = 'error';
    }
    header('Location: index.php');
    exit;
}

// Handle category creation/update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? '';
    $title = $_POST['title'] ?? '';
    
    if (empty($title)) {
        $_SESSION['message'] = 'Category title is required';
        $_SESSION['message_type'] = 'error';
    } else {
        if ($id) {
            // Update existing category
            $response = apiRequest("/categories/$id", [
                'method' => 'PUT',
                'data' => ['title' => $title]
            ]);
            $message = $response['success'] ? 'Category updated successfully' : 'Failed to update category';
        } else {
            // Create new category
            $response = apiRequest('/categories', [
                'method' => 'POST',
                'data' => ['title' => $title]
            ]);
            $message = $response['success'] ? 'Category created successfully' : 'Failed to create category';
        }
        
        $_SESSION['message'] = $message;
        $_SESSION['message_type'] = $response['success'] ? 'success' : 'error';
    }
    header('Location: index.php');
    exit;
}

// Fetch categories
$response = apiRequest('/categories');
$categories = $response['success'] ? $response['data']['categories'] : [];

$editingCategory = null;
if (isset($_GET['edit'])) {
    $editingCategory = array_filter($categories, fn($cat) => $cat['id'] == $_GET['edit'])[0] ?? null;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Categories - Blog Dashboard</title>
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
                    <h1 class="text-2xl font-bold text-gray-900">Categories</h1>
                    <p class="text-gray-600">Organize your posts with categories</p>
                </div>
            </div>

            <!-- Create/Edit Form -->
            <div class="bg-white rounded-lg shadow-sm p-6 mb-6">
                <h2 class="text-lg font-semibold mb-4">
                    <?= $editingCategory ? 'Edit Category' : 'Create New Category' ?>
                </h2>
                <form method="POST" class="flex gap-4">
                    <?php if ($editingCategory): ?>
                        <input type="hidden" name="id" value="<?= $editingCategory['id'] ?>">
                    <?php endif; ?>
                    <input type="text" name="title" required
                           value="<?= htmlspecialchars($editingCategory['title'] ?? '') ?>"
                           placeholder="Enter category title..."
                           class="flex-1 px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <button type="submit" class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition">
                        <?= $editingCategory ? 'Update' : 'Create' ?>
                    </button>
                    <?php if ($editingCategory): ?>
                        <a href="index.php" class="bg-gray-200 text-gray-700 px-6 py-3 rounded-lg hover:bg-gray-300 transition">
                            Cancel
                        </a>
                    <?php endif; ?>
                </form>
            </div>

            <!-- Categories Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <?php if (empty($categories)): ?>
                    <div class="col-span-full text-center py-12">
                        <p class="text-gray-600 mb-4">No categories yet</p>
                        <p class="text-sm text-gray-500">Create your first category to organize your posts</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($categories as $category): ?>
                        <div class="bg-white rounded-lg shadow-sm p-6 hover:shadow-md transition-shadow">
                            <div class="flex justify-between items-start mb-4">
                                <h3 class="text-lg font-medium text-gray-900"><?= htmlspecialchars($category['title']) ?></h3>
                                <div class="flex space-x-2">
                                    <a href="?edit=<?= $category['id'] ?>" 
                                       class="text-blue-600 hover:text-blue-800 text-sm">Edit</a>
                                    <a href="?delete=<?= $category['id'] ?>" 
                                       onclick="return confirm('Are you sure you want to delete this category?')"
                                       class="text-red-600 hover:text-red-800 text-sm">Delete</a>
                                </div>
                            </div>
                            <div class="flex items-center text-sm text-gray-500">
                                <span>📄 <?= $category['_count']['posts'] ?? 0 ?> posts</span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </main>
    </div>
</body>
</html>