<?php
require_once 'includes/auth.php';
requireModerator(); // Moderators and admins can manage posts

$auth = getAuth();
$message = '';
$error = '';
$current_page = $_GET['page'] ?? 1;
$limit = 10;

// Handle actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'delete_post') {
        $slug = $_POST['slug'] ?? '';
        if ($_POST['confirm_delete'] === 'yes') {
            $result = $auth->deletePost($slug);
            if ($result['success']) {
                $message = 'Post deleted successfully';
            } else {
                $error = $result['error'] ?? 'Failed to delete post';
            }
        }
    }
}

// Get posts list
$filters = [];
if (isset($_GET['category']) && !empty($_GET['category'])) {
    $filters['category'] = $_GET['category'];
}
if (isset($_GET['search']) && !empty($_GET['search'])) {
    $filters['search'] = $_GET['search'];
}

$postsResponse = $auth->getAllPosts($current_page, $limit, $filters);
$posts = $postsResponse['success'] ? ($postsResponse['data']['posts'] ?? []) : [];
$total_posts = $postsResponse['success'] ? ($postsResponse['data']['pagination']['total'] ?? 0) : 0;
$total_pages = $postsResponse['success'] ? ($postsResponse['data']['pagination']['pages'] ?? 1) : 1;

// Get categories for filter
$categoriesResponse = $auth->getAllCategories();
$categories = $categoriesResponse['success'] ? ($categoriesResponse['data']['categories'] ?? []) : [];
?>

<?php include 'includes/header.php'; ?>

<div class="p-6">
    <!-- Header -->
    <div class="mb-8">
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Post Management</h1>
                <p class="text-gray-600">Manage blog posts, categories, and content</p>
            </div>
            <div class="flex items-center space-x-4">
                <a href="post-create.php" 
                   class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <i class="fas fa-plus mr-2"></i>New Post
                </a>
                <span class="px-3 py-1 bg-blue-100 text-blue-800 text-sm font-medium rounded-full">
                    Total Posts: <?php echo $total_posts; ?>
                </span>
            </div>
        </div>
    </div>

    <!-- Messages -->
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

    <!-- Filters -->
    <div class="mb-6 bg-white rounded-lg shadow p-4">
        <form method="GET" class="flex flex-col md:flex-row gap-4">
            <div class="flex-1">
                <label for="search" class="block text-sm font-medium text-gray-700 mb-1">Search Posts</label>
                <input type="text" id="search" name="search" 
                       value="<?php echo htmlspecialchars($_GET['search'] ?? ''); ?>"
                       placeholder="Search by title or content..."
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div class="flex-1">
                <label for="category" class="block text-sm font-medium text-gray-700 mb-1">Filter by Category</label>
                <select id="category" name="category" 
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">All Categories</option>
                    <?php foreach ($categories as $category): ?>
                    <option value="<?php echo htmlspecialchars($category['title']); ?>" 
                            <?php echo ($_GET['category'] ?? '') === $category['title'] ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($category['title']); ?> 
                        (<?php echo $category['_count']['posts'] ?? 0; ?>)
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="flex items-end">
                <button type="submit" 
                        class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <i class="fas fa-filter mr-2"></i>Filter
                </button>
                <?php if (isset($_GET['search']) || isset($_GET['category'])): ?>
                <a href="posts.php" 
                   class="ml-2 bg-gray-300 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-500">
                    Clear
                </a>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <!-- Posts Table -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200">
            <h2 class="text-lg font-semibold text-gray-900">All Posts</h2>
        </div>

        <?php if (empty($posts)): ?>
        <div class="p-8 text-center">
            <i class="fas fa-newspaper text-gray-300 text-4xl mb-4"></i>
            <p class="text-gray-500">No posts found</p>
            <?php if (isset($_GET['search']) || isset($_GET['category'])): ?>
            <p class="text-gray-400 text-sm mt-2">Try adjusting your filters</p>
            <?php endif; ?>
        </div>
        <?php else: ?>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Post</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Author</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Categories</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Stats</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <?php foreach ($posts as $post): ?>
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4">
                            <div class="flex items-center">
                                <?php if (!empty($post['imageUrl'])): ?>
                                <div class="flex-shrink-0 h-12 w-12">
                                    <img class="h-12 w-12 rounded-lg object-cover" 
                                         src="<?php echo htmlspecialchars($post['imageUrl']); ?>" 
                                         alt="<?php echo htmlspecialchars($post['title'] ?? 'Post image'); ?>">
                                </div>
                                <?php endif; ?>
                                <div class="<?php echo !empty($post['imageUrl']) ? 'ml-4' : ''; ?>">
                                    <div class="text-sm font-medium text-gray-900">
                                        <?php echo htmlspecialchars($post['title'] ?? 'Untitled Post'); ?>
                                    </div>
                                    <div class="text-sm text-gray-500">
                                        /<?php echo htmlspecialchars($post['slug'] ?? 'no-slug'); ?>
                                    </div>
                                    <?php if (!empty($post['tags'])): ?>
                                    <div class="mt-1 flex flex-wrap gap-1">
                                        <?php foreach (array_slice($post['tags'], 0, 3) as $postTag): ?>
                                        <?php if (!empty($postTag['tag']['name'])): ?>
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-blue-100 text-blue-800">
                                            <?php echo htmlspecialchars($postTag['tag']['name']); ?>
                                        </span>
                                        <?php endif; ?>
                                        <?php endforeach; ?>
                                        <?php if (count($post['tags']) > 3): ?>
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-gray-100 text-gray-800">
                                            +<?php echo count($post['tags']) - 3; ?> more
                                        </span>
                                        <?php endif; ?>
                                    </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-900"><?php echo htmlspecialchars($post['user']['username'] ?? 'Unknown User'); ?></div>
                            <div class="text-sm text-gray-500"><?php echo htmlspecialchars($post['user']['email'] ?? 'No email'); ?></div>
                        </td>
                        <td class="px-6 py-4">
                            <?php if (!empty($post['categories'])): ?>
                            <div class="flex flex-wrap gap-1">
                                <?php foreach ($post['categories'] as $postCategory): ?>
                                <?php if (!empty($postCategory['category']['title'])): ?>
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-green-100 text-green-800">
                                    <?php echo htmlspecialchars($postCategory['category']['title']); ?>
                                </span>
                                <?php endif; ?>
                                <?php endforeach; ?>
                            </div>
                            <?php else: ?>
                            <span class="text-sm text-gray-400">No categories</span>
                            <?php endif; ?>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            <div class="flex space-x-4">
                                <span class="flex items-center">
                                    <i class="fas fa-comment text-gray-400 mr-1"></i>
                                    <?php echo $post['_count']['comments'] ?? 0; ?>
                                </span>
                                <span class="flex items-center">
                                    <i class="fas fa-heart text-red-400 mr-1"></i>
                                    <?php echo $post['_count']['votes'] ?? 0; ?>
                                </span>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            <?php echo !empty($post['createdAt']) ? date('M j, Y', strtotime($post['createdAt'])) : 'Unknown'; ?>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <div class="flex space-x-2">
                                <a href="post-edit.php?slug=<?php echo urlencode($post['slug'] ?? ''); ?>" 
                                   class="text-blue-600 hover:text-blue-900">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                <a href="post.php?slug=<?php echo urlencode($post['slug'] ?? ''); ?>" 
                                   target="_blank"
                                   class="text-green-600 hover:text-green-900">
                                    <i class="fas fa-eye"></i> View
                                </a>
                                <button onclick="confirmDelete('<?php echo $post['slug'] ?? ''; ?>', '<?php echo htmlspecialchars($post['title'] ?? 'Untitled Post'); ?>')"
                                        class="text-red-600 hover:text-red-900">
                                    <i class="fas fa-trash"></i> Delete
                                </button>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>

        <!-- Pagination -->
        <?php if ($total_pages > 1): ?>
        <div class="px-6 py-4 border-t border-gray-200">
            <div class="flex justify-between items-center">
                <div class="text-sm text-gray-700">
                    Page <?php echo $current_page; ?> of <?php echo $total_pages; ?>
                    (<?php echo $total_posts; ?> total posts)
                </div>
                <div class="flex space-x-2">
                    <?php if ($current_page > 1): ?>
                    <a href="?<?php echo http_build_query(array_merge($_GET, ['page' => $current_page - 1])); ?>" 
                       class="px-3 py-1 border border-gray-300 rounded-md text-sm font-medium text-gray-700 bg-white hover:bg-gray-50">
                        Previous
                    </a>
                    <?php endif; ?>
                    
                    <?php if ($current_page < $total_pages): ?>
                    <a href="?<?php echo http_build_query(array_merge($_GET, ['page' => $current_page + 1])); ?>" 
                       class="px-3 py-1 border border-gray-300 rounded-md text-sm font-medium text-gray-700 bg-white hover:bg-gray-50">
                        Next
                    </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div id="deleteModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <div class="mt-3 text-center">
            <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-red-100">
                <i class="fas fa-exclamation-triangle text-red-600"></i>
            </div>
            <h3 class="text-lg leading-6 font-medium text-gray-900 mt-2">Delete Post</h3>
            <div class="mt-2 px-7 py-3">
                <p class="text-sm text-gray-500" id="deleteModalText">
                    Are you sure you want to delete this post? This action cannot be undone.
                </p>
            </div>
            <div class="items-center px-4 py-3">
                <form method="POST" id="deleteForm">
                    <input type="hidden" name="action" value="delete_post">
                    <input type="hidden" name="slug" id="deleteSlug">
                    <input type="hidden" name="confirm_delete" value="yes">
                    <button type="button" 
                            onclick="closeDeleteModal()"
                            class="px-4 py-2 bg-gray-300 text-gray-800 rounded-md mr-2 hover:bg-gray-400">
                        Cancel
                    </button>
                    <button type="submit"
                            class="px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700">
                        Delete Post
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function confirmDelete(slug, title) {
    if (!slug) {
        alert('Cannot delete post: Missing post identifier');
        return;
    }
    document.getElementById('deleteModalText').textContent = 
        `Are you sure you want to delete post "${title}"? This action cannot be undone.`;
    document.getElementById('deleteSlug').value = slug;
    document.getElementById('deleteModal').classList.remove('hidden');
}

function closeDeleteModal() {
    document.getElementById('deleteModal').classList.add('hidden');
}

// Close modal when clicking outside
window.onclick = function(event) {
    const modal = document.getElementById('deleteModal');
    if (event.target === modal) {
        closeDeleteModal();
    }
}
</script>

<?php include 'includes/footer.php'; ?>