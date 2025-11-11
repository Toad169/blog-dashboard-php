<?php
require_once 'includes/auth.php';
requireModerator(); // Moderators and admins can manage categories

$auth = getAuth();
$message = '';
$error = '';

// Handle actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'create_category') {
        $title = trim($_POST['title'] ?? '');
        
        if (empty($title)) {
            $error = 'Category title is required';
        } else {
            $result = $auth->createCategory($title);
            if ($result['success']) {
                $message = 'Category created successfully';
            } else {
                $error = $result['error'] ?? 'Failed to create category';
            }
        }
    } elseif ($action === 'update_category') {
        $id = $_POST['id'] ?? '';
        $title = trim($_POST['title'] ?? '');
        
        if (empty($title)) {
            $error = 'Category title is required';
        } else {
            $result = $auth->updateCategory($id, $title);
            if ($result['success']) {
                $message = 'Category updated successfully';
            } else {
                $error = $result['error'] ?? 'Failed to update category';
            }
        }
    } elseif ($action === 'delete_category') {
        $id = $_POST['id'] ?? '';
        if ($_POST['confirm_delete'] === 'yes') {
            $result = $auth->deleteCategory($id);
            if ($result['success']) {
                $message = 'Category deleted successfully';
            } else {
                $error = $result['error'] ?? 'Failed to delete category';
            }
        }
    }
}

// Get categories list
$categoriesResponse = $auth->getAllCategories();
$categories = $categoriesResponse['success'] ? ($categoriesResponse['data']['categories'] ?? []) : [];
?>

<?php include 'includes/header.php'; ?>

<div class="p-6">
    <!-- Header -->
    <div class="mb-8">
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Category Management</h1>
                <p class="text-gray-600">Manage post categories and organization</p>
            </div>
            <div class="flex items-center space-x-4">
                <span class="px-3 py-1 bg-blue-100 text-blue-800 text-sm font-medium rounded-full">
                    Total Categories: <?php echo count($categories); ?>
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

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Create Category Form -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-lg shadow">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h2 class="text-lg font-semibold text-gray-900">Create New Category</h2>
                </div>
                <div class="p-6">
                    <form method="POST">
                        <input type="hidden" name="action" value="create_category">
                        
                        <div class="space-y-4">
                            <div>
                                <label for="title" class="block text-sm font-medium text-gray-700 mb-1">Category Title</label>
                                <input type="text" id="title" name="title" 
                                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                                       placeholder="Enter category title"
                                       required>
                                <p class="text-xs text-gray-500 mt-1">Category titles must be unique</p>
                            </div>
                        </div>
                        
                        <div class="mt-6">
                            <button type="submit" 
                                    class="w-full bg-blue-600 text-white py-2 px-4 rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <i class="fas fa-plus mr-2"></i>Create Category
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Categories List -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-lg shadow">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h2 class="text-lg font-semibold text-gray-900">All Categories</h2>
                </div>

                <?php if (empty($categories)): ?>
                <div class="p-8 text-center">
                    <i class="fas fa-tags text-gray-300 text-4xl mb-4"></i>
                    <p class="text-gray-500">No categories found</p>
                    <p class="text-gray-400 text-sm mt-2">Create your first category to get started</p>
                </div>
                <?php else: ?>
                <div class="divide-y divide-gray-200">
                    <?php foreach ($categories as $category): ?>
                    <div class="p-6 hover:bg-gray-50">
                        <div class="flex justify-between items-center">
                            <div class="flex-1">
                                <h3 class="text-lg font-medium text-gray-900">
                                    <?php echo htmlspecialchars($category['title'] ?? 'Untitled Category'); ?>
                                </h3>
                                <div class="mt-1 flex items-center space-x-4 text-sm text-gray-500">
                                    <span class="flex items-center">
                                        <i class="fas fa-newspaper mr-1"></i>
                                        <?php echo $category['_count']['posts'] ?? 0; ?> posts
                                    </span>
                                    <span class="flex items-center">
                                        <i class="fas fa-calendar mr-1"></i>
                                        Created <?php echo !empty($category['createdAt']) ? date('M j, Y', strtotime($category['createdAt'])) : 'Unknown'; ?>
                                    </span>
                                </div>
                            </div>
                            <div class="flex space-x-2">
                                <!-- Edit Button -->
                                <button onclick="openEditModal('<?php echo $category['id'] ?? ''; ?>', '<?php echo htmlspecialchars($category['title'] ?? 'Untitled Category'); ?>')"
                                        class="text-blue-600 hover:text-blue-900 px-3 py-1 rounded border border-blue-200 hover:bg-blue-50">
                                    <i class="fas fa-edit mr-1"></i>Edit
                                </button>
                                
                                <!-- Delete Button -->
                                <button onclick="confirmDelete('<?php echo $category['id'] ?? ''; ?>', '<?php echo htmlspecialchars($category['title'] ?? 'Untitled Category'); ?>')"
                                        class="text-red-600 hover:text-red-900 px-3 py-1 rounded border border-red-200 hover:bg-red-50">
                                    <i class="fas fa-trash mr-1"></i>Delete
                                </button>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Edit Category Modal -->
<div id="editModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <h3 class="text-lg leading-6 font-medium text-gray-900">Edit Category</h3>
            <form method="POST" class="mt-4">
                <input type="hidden" name="action" value="update_category">
                <input type="hidden" name="id" id="editCategoryId">
                
                <div>
                    <label for="editTitle" class="block text-sm font-medium text-gray-700 mb-1">Category Title</label>
                    <input type="text" id="editTitle" name="title" 
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                           required>
                </div>
                
                <div class="mt-6 flex justify-end space-x-2">
                    <button type="button" 
                            onclick="closeEditModal()"
                            class="px-4 py-2 bg-gray-300 text-gray-800 rounded-md hover:bg-gray-400">
                        Cancel
                    </button>
                    <button type="submit"
                            class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                        Update Category
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div id="deleteModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <div class="mt-3 text-center">
            <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-red-100">
                <i class="fas fa-exclamation-triangle text-red-600"></i>
            </div>
            <h3 class="text-lg leading-6 font-medium text-gray-900 mt-2">Delete Category</h3>
            <div class="mt-2 px-7 py-3">
                <p class="text-sm text-gray-500" id="deleteModalText">
                    Are you sure you want to delete this category? Posts in this category will lose their association.
                </p>
            </div>
            <div class="items-center px-4 py-3">
                <form method="POST" id="deleteForm">
                    <input type="hidden" name="action" value="delete_category">
                    <input type="hidden" name="id" id="deleteCategoryId">
                    <input type="hidden" name="confirm_delete" value="yes">
                    <button type="button" 
                            onclick="closeDeleteModal()"
                            class="px-4 py-2 bg-gray-300 text-gray-800 rounded-md mr-2 hover:bg-gray-400">
                        Cancel
                    </button>
                    <button type="submit"
                            class="px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700">
                        Delete Category
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function openEditModal(id, title) {
    if (!id) {
        alert('Cannot edit category: Missing category ID');
        return;
    }
    document.getElementById('editCategoryId').value = id;
    document.getElementById('editTitle').value = title;
    document.getElementById('editModal').classList.remove('hidden');
}

function closeEditModal() {
    document.getElementById('editModal').classList.add('hidden');
}

function confirmDelete(id, title) {
    if (!id) {
        alert('Cannot delete category: Missing category ID');
        return;
    }
    document.getElementById('deleteModalText').textContent = 
        `Are you sure you want to delete category "${title}"? Posts in this category will lose their association.`;
    document.getElementById('deleteCategoryId').value = id;
    document.getElementById('deleteModal').classList.remove('hidden');
}

function closeDeleteModal() {
    document.getElementById('deleteModal').classList.add('hidden');
}

// Close modals when clicking outside
window.onclick = function(event) {
    const editModal = document.getElementById('editModal');
    const deleteModal = document.getElementById('deleteModal');
    
    if (event.target === editModal) {
        closeEditModal();
    }
    if (event.target === deleteModal) {
        closeDeleteModal();
    }
}
</script>

<?php include 'includes/footer.php'; ?>