<?php
require_once 'includes/auth.php';
requireModerator();

$auth = getAuth();
$message = '';
$error = '';

// Get categories for the form
$categoriesResponse = $auth->getAllCategories();
$categories = $categoriesResponse['success'] ? ($categoriesResponse['data']['categories'] ?? []) : [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $content = trim($_POST['content'] ?? '');
    $selectedCategories = $_POST['categories'] ?? [];
    $tags = $_POST['tags'] ?? '';
    
    if (empty($title) || empty($content)) {
        $error = 'Title and content are required';
    } else {
        // Prepare data for API
        $postData = [
            'title' => $title,
            'content' => $content,
            'categories' => $selectedCategories
        ];
        
        if (!empty($tags)) {
            $postData['tags'] = array_map('trim', explode(',', $tags));
        }
        
        $result = $auth->createPost($postData);
        
        if ($result['success']) {
            $message = 'Post created successfully!';
            // Optionally redirect to the post edit page
            // header('Location: post-edit.php?slug=' . urlencode($result['data']['slug']));
            // exit;
        } else {
            $error = $result['error'] ?? 'Failed to create post';
        }
    }
}
?>

<?php include 'includes/header.php'; ?>

<div class="p-6">
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-gray-900">Create New Post</h1>
        <p class="text-gray-600">Write and publish a new blog post</p>
    </div>

    <?php if ($message): ?>
    <div class="mb-6 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg">
        <div class="flex items-center">
            <i class="fas fa-check-circle mr-2"></i>
            <?php echo htmlspecialchars($message); ?>
        </div>
    </div>
    <?php endif; ?>

    <?php if ($error): ?>
    <div class="mb-6 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg">
        <div class="flex items-center">
            <i class="fas fa-exclamation-circle mr-2"></i>
            <?php echo htmlspecialchars($error); ?>
        </div>
    </div>
    <?php endif; ?>

    <form method="POST" class="bg-white rounded-lg shadow">
        <div class="p-6 space-y-6">
            <!-- Title -->
            <div>
                <label for="title" class="block text-sm font-medium text-gray-700 mb-2">Post Title</label>
                <input type="text" id="title" name="title" 
                       value="<?php echo htmlspecialchars($_POST['title'] ?? ''); ?>"
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                       placeholder="Enter post title"
                       required>
            </div>

            <!-- Content -->
            <div>
                <label for="content" class="block text-sm font-medium text-gray-700 mb-2">Content (Markdown)</label>
                <textarea id="content" name="content" 
                          rows="15"
                          class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                          placeholder="Write your post content in Markdown format..."
                          required><?php echo htmlspecialchars($_POST['content'] ?? ''); ?></textarea>
                <p class="text-xs text-gray-500 mt-1">Supports Markdown formatting</p>
            </div>

            <!-- Categories -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Categories</label>
                <div class="grid grid-cols-2 md:grid-cols-3 gap-2">
                    <?php foreach ($categories as $category): ?>
                    <label class="flex items-center">
                        <input type="checkbox" name="categories[]" value="<?php echo htmlspecialchars($category['id']); ?>"
                               class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                        <span class="ml-2 text-sm text-gray-700"><?php echo htmlspecialchars($category['title']); ?></span>
                    </label>
                    <?php endforeach; ?>
                </div>
                <?php if (empty($categories)): ?>
                <p class="text-sm text-gray-500 mt-1">No categories available. <a href="categories.php" class="text-blue-600 hover:text-blue-800">Create some first</a>.</p>
                <?php endif; ?>
            </div>

            <!-- Tags -->
            <div>
                <label for="tags" class="block text-sm font-medium text-gray-700 mb-2">Tags</label>
                <input type="text" id="tags" name="tags" 
                       value="<?php echo htmlspecialchars($_POST['tags'] ?? ''); ?>"
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                       placeholder="tag1, tag2, tag3 (comma separated)">
                <p class="text-xs text-gray-500 mt-1">Separate tags with commas</p>
            </div>
        </div>

        <div class="px-6 py-4 bg-gray-50 border-t border-gray-200 rounded-b-lg">
            <div class="flex justify-end space-x-3">
                <a href="posts.php" 
                   class="px-4 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    Cancel
                </a>
                <button type="submit" 
                        class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    Create Post
                </button>
            </div>
        </div>
    </form>
</div>

<script>
// Simple tag input helper
document.getElementById('tags').addEventListener('keydown', function(e) {
    if (e.key === 'Enter') {
        e.preventDefault();
    }
});
</script>

<?php include 'includes/footer.php'; ?>