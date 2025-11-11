<?php
require_once 'includes/auth.php';
requireModerator();

$auth = getAuth();
$message = '';
$error = '';

$slug = $_GET['slug'] ?? '';
if (empty($slug)) {
    header('Location: posts.php');
    exit;
}

// Get post data
$postResponse = $auth->getPost($slug);
$post = $postResponse['success'] ? $postResponse['data'] : null;

if (!$post) {
    header('Location: posts.php');
    exit;
}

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
        
        $result = $auth->updatePost($slug, $postData);
        
        if ($result['success']) {
            $message = 'Post updated successfully!';
            // Refresh post data
            $postResponse = $auth->getPost($slug);
            $post = $postResponse['success'] ? $postResponse['data'] : $post;
        } else {
            $error = $result['error'] ?? 'Failed to update post';
        }
    }
}

// Prepare current tags for display
$currentTags = '';
if (!empty($post['tags'])) {
    $currentTags = implode(', ', array_map(function($tag) {
        return $tag['tag']['name'] ?? '';
    }, $post['tags']));
}

// Prepare current categories for checking
$currentCategoryIds = [];
if (!empty($post['categories'])) {
    $currentCategoryIds = array_map(function($cat) {
        return $cat['category']['id'] ?? '';
    }, $post['categories']);
}
?>

<?php include 'includes/header.php'; ?>

<div class="p-6">
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-gray-900">Edit Post</h1>
        <p class="text-gray-600">Update your blog post</p>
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
                       value="<?php echo htmlspecialchars($post['title'] ?? ''); ?>"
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
                          required><?php echo htmlspecialchars($post['content'] ?? ''); ?></textarea>
                <p class="text-xs text-gray-500 mt-1">Supports Markdown formatting</p>
            </div>

            <!-- Categories -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Categories</label>
                <div class="grid grid-cols-2 md:grid-cols-3 gap-2">
                    <?php foreach ($categories as $category): ?>
                    <label class="flex items-center">
                        <input type="checkbox" name="categories[]" value="<?php echo htmlspecialchars($category['id']); ?>"
                               <?php echo in_array($category['id'], $currentCategoryIds) ? 'checked' : ''; ?>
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
                       value="<?php echo htmlspecialchars($currentTags); ?>"
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                       placeholder="tag1, tag2, tag3 (comma separated)">
                <p class="text-xs text-gray-500 mt-1">Separate tags with commas</p>
            </div>

            <!-- Post Info -->
            <div class="bg-gray-50 p-4 rounded-lg">
                <h3 class="text-sm font-medium text-gray-700 mb-2">Post Information</h3>
                <div class="grid grid-cols-2 gap-4 text-sm">
                    <div>
                        <span class="text-gray-500">Slug:</span>
                        <span class="ml-2 text-gray-900"><?php echo htmlspecialchars($post['slug'] ?? ''); ?></span>
                    </div>
                    <div>
                        <span class="text-gray-500">Author:</span>
                        <span class="ml-2 text-gray-900"><?php echo htmlspecialchars($post['user']['username'] ?? 'Unknown'); ?></span>
                    </div>
                    <div>
                        <span class="text-gray-500">Created:</span>
                        <span class="ml-2 text-gray-900"><?php echo !empty($post['createdAt']) ? date('M j, Y g:i A', strtotime($post['createdAt'])) : 'Unknown'; ?></span>
                    </div>
                    <div>
                        <span class="text-gray-500">Last Updated:</span>
                        <span class="ml-2 text-gray-900"><?php echo !empty($post['updatedAt']) ? date('M j, Y g:i A', strtotime($post['updatedAt'])) : 'Never'; ?></span>
                    </div>
                </div>
            </div>
        </div>

        <div class="px-6 py-4 bg-gray-50 border-t border-gray-200 rounded-b-lg">
            <div class="flex justify-between items-center">
                <a href="posts.php" 
                   class="px-4 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    Back to Posts
                </a>
                <div class="flex space-x-3">
                    <a href="../post.php?slug=<?php echo urlencode($slug); ?>" 
                       target="_blank"
                       class="px-4 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        View Post
                    </a>
                    <button type="submit" 
                            class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        Update Post
                    </button>
                </div>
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