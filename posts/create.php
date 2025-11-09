<?php
require_once '../config.php';
requireAuth();

$categoriesResponse = apiRequest('/categories');
$categories = $categoriesResponse['success'] ? $categoriesResponse['data']['categories'] : [];

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'] ?? '';
    $content = $_POST['content'] ?? '';
    $tags = $_POST['tags'] ?? '';
    $selectedCategories = $_POST['categories'] ?? [];
    $image = $_FILES['image'] ?? null;

    if (empty($title) || empty($content)) {
        $error = 'Title and content are required';
    } else {
        // Prepare form data
        $postData = [
            'title' => $title,
            'content' => $content,
            'tags' => array_filter(array_map('trim', explode(',', $tags))),
            'categories' => $selectedCategories
        ];

        // Handle file upload
        if ($image && $image['error'] === UPLOAD_ERR_OK) {
            $postData['image'] = new CURLFile($image['tmp_name'], $image['type'], $image['name']);
            
            $response = apiRequest('/posts', [
                'method' => 'POST',
                'multipart' => true,
                'data' => $postData
            ]);
        } else {
            $response = apiRequest('/posts', [
                'method' => 'POST',
                'data' => $postData
            ]);
        }

        if ($response['success']) {
            $_SESSION['message'] = 'Post created successfully!';
            $_SESSION['message_type'] = 'success';
            header('Location: index.php');
            exit;
        } else {
            $error = $response['data']['error'] ?? 'Failed to create post';
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Create Post - Blog Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <?php include '../header.php'; ?>
    
    <div class="flex">
        <?php include '../sidebar.php'; ?>
        
        <main class="flex-1 p-8">
            <div class="max-w-4xl mx-auto">
                <div class="flex justify-between items-center mb-6">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900">Create New Post</h1>
                        <p class="text-gray-600">Write and publish a new blog post</p>
                    </div>
                    <a href="index.php" class="text-gray-600 hover:text-gray-800">← Back to Posts</a>
                </div>

                <?php if ($error): ?>
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
                        <?= htmlspecialchars($error) ?>
                    </div>
                <?php endif; ?>

                <form method="POST" enctype="multipart/form-data" class="bg-white rounded-lg shadow-sm p-6">
                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                        <!-- Main Content -->
                        <div class="lg:col-span-2 space-y-6">
                            <!-- Title -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Post Title</label>
                                <input type="text" name="title" required
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                       value="<?= htmlspecialchars($_POST['title'] ?? '') ?>">
                            </div>

                            <!-- Content -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Content (Markdown Supported)</label>
                                <textarea name="content" required rows="15"
                                          class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 font-mono text-sm"
                                          placeholder="Write your post content here... (Markdown supported)"><?= htmlspecialchars($_POST['content'] ?? '') ?></textarea>
                                <p class="text-sm text-gray-500 mt-2">Supports Markdown formatting. Use **bold**, *italic*, `code`, etc.</p>
                            </div>
                        </div>

                        <!-- Sidebar -->
                        <div class="space-y-6">
                            <!-- Featured Image -->
                            <div class="bg-gray-50 p-4 rounded-lg">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Featured Image</label>
                                <input type="file" name="image" accept="image/*"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                                <p class="text-xs text-gray-500 mt-1">PNG, JPG, GIF up to 5MB</p>
                            </div>

                            <!-- Categories -->
                            <div class="bg-gray-50 p-4 rounded-lg">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Categories</label>
                                <div class="space-y-2 max-h-48 overflow-y-auto">
                                    <?php foreach ($categories as $category): ?>
                                        <label class="flex items-center">
                                            <input type="checkbox" name="categories[]" value="<?= $category['id'] ?>"
                                                   class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                                            <span class="ml-2 text-sm text-gray-700"><?= htmlspecialchars($category['title']) ?></span>
                                            <span class="ml-auto text-xs text-gray-500">(<?= $category['_count']['posts'] ?? 0 ?>)</span>
                                        </label>
                                    <?php endforeach; ?>
                                </div>
                            </div>

                            <!-- Tags -->
                            <div class="bg-gray-50 p-4 rounded-lg">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Tags</label>
                                <input type="text" name="tags"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                       placeholder="tag1, tag2, tag3"
                                       value="<?= htmlspecialchars($_POST['tags'] ?? '') ?>">
                                <p class="text-xs text-gray-500 mt-1">Separate tags with commas</p>
                            </div>

                            <!-- Publish Button -->
                            <div>
                                <button type="submit"
                                        class="w-full bg-blue-600 text-white py-3 px-4 rounded-lg font-medium hover:bg-blue-700 focus:ring-2 focus:ring-blue-500 transition">
                                    Publish Post
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </main>
    </div>
</body>
</html>