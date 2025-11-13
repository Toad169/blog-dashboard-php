<?php
require_once 'includes/auth.php';
requireAdmin();

$auth = getAuth();
$message = '';
$error = '';
$current_page = $_GET['page'] ?? 1;
$limit = 15;

// Handle actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $userId = $_POST['user_id'] ?? '';
    
    if ($action === 'verify_user') {
        $result = $auth->verifyUser($userId);
        if ($result['success']) {
            $message = 'User verified successfully';
        } else {
            $error = $result['error'] ?? 'Failed to verify user';
        }
    } elseif ($action === 'change_role') {
        $newRole = $_POST['role'] ?? '';
        if (in_array($newRole, ['user', 'mod', 'admin'])) {
            $result = $auth->changeUserRole($userId, $newRole);
            if ($result['success']) {
                $message = 'User role updated successfully';
            } else {
                $error = $result['error'] ?? 'Failed to update user role';
            }
        } else {
            $error = 'Invalid role selected';
        }
    } elseif ($action === 'delete_user') {
        if ($_POST['confirm_delete'] === 'yes') {
            $result = $auth->deleteUser($userId);
            if ($result['success']) {
                $message = 'User deleted successfully';
            } else {
                $error = $result['error'] ?? 'Failed to delete user';
            }
        }
    } elseif ($action === 'create_user') {
        $username = trim($_POST['username'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $role = $_POST['role'] ?? 'user';
        
        if (empty($username) || empty($email) || empty($password)) {
            $error = 'All fields are required';
        } elseif (strlen($password) < 6) {
            $error = 'Password must be at least 6 characters long';
        } else {
            $result = $auth->createUser([
                'username' => $username,
                'email' => $email,
                'password' => $password,
                'role' => $role
            ]);
            
            if ($result['success']) {
                $message = 'User created successfully';
            } else {
                $error = $result['error'] ?? 'Failed to create user';
            }
        }
    } elseif ($action === 'edit_user') {
        $username = trim($_POST['username'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $role = $_POST['role'] ?? 'user';
        $emailVerified = isset($_POST['emailVerified']) ? true : false;
        
        if (empty($username) || empty($email)) {
            $error = 'Username and email are required';
        } else {
            $userData = [
                'username' => $username,
                'email' => $email,
                'role' => $role
            ];
            
            // Note: You'll need to implement updateUserProfile method
            $result = $auth->updateUser($userId, $userData);
            
            if ($result['success']) {
                $message = 'User updated successfully';
            } else {
                $error = $result['error'] ?? 'Failed to update user';
            }
        }
    }
}

// Get users list
$usersResponse = $auth->getAllUsers($current_page, $limit);
$users = $usersResponse['success'] ? ($usersResponse['data']['users'] ?? []) : [];
$total_users = $usersResponse['success'] ? ($usersResponse['data']['pagination']['total'] ?? 0) : 0;
$total_pages = $usersResponse['success'] ? ($usersResponse['data']['pagination']['pages'] ?? 1) : 1;
?>

<?php include 'includes/header.php'; ?>

<div class="p-6">
    <!-- Header -->
    <div class="mb-8">
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">User Management</h1>
                <p class="text-gray-600">Manage users, roles, and account verification</p>
            </div>
            <div class="flex items-center space-x-4">
                <button onclick="openCreateModal()" 
                        class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <i class="fas fa-plus mr-2"></i>Add User
                </button>
                <span class="px-3 py-1 bg-blue-100 text-blue-800 text-sm font-medium rounded-full">
                    Total Users: <?php echo $total_users; ?>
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

    <!-- Users Table -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200">
            <h2 class="text-lg font-semibold text-gray-900">All Users</h2>
        </div>

        <?php if (empty($users)): ?>
        <div class="p-8 text-center">
            <i class="fas fa-users text-gray-300 text-4xl mb-4"></i>
            <p class="text-gray-500">No users found</p>
        </div>
        <?php else: ?>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">User</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Role</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Joined</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Last Active</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <?php foreach ($users as $user): ?>
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 h-10 w-10 bg-blue-500 rounded-full flex items-center justify-center">
                                    <span class="text-white font-medium">
                                        <?php echo strtoupper(substr($user['username'], 0, 1)); ?>
                                    </span>
                                </div>
                                <div class="ml-4">
                                    <div class="text-sm font-medium text-gray-900">
                                        <?php echo htmlspecialchars($user['username']); ?>
                                    </div>
                                    <div class="text-sm text-gray-500">
                                        <?php echo htmlspecialchars($user['email']); ?>
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                                <?php echo $user['role'] === 'admin' ? 'bg-red-100 text-red-800' : 
                                        ($user['role'] === 'mod' ? 'bg-purple-100 text-purple-800' : 'bg-gray-100 text-gray-800'); ?>">
                                <?php echo htmlspecialchars(ucfirst($user['role'])); ?>
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                                <?php echo $user['emailVerified'] ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800'; ?>">
                                <?php echo $user['emailVerified'] ? 'Verified' : 'Unverified'; ?>
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            <?php echo date('M j, Y', strtotime($user['createdAt'])); ?>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            <?php 
                            $lastActive = $user['lastLogoutAt'] ?? $user['updatedAt'] ?? $user['createdAt'];
                            echo date('M j, Y', strtotime($lastActive)); 
                            ?>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <div class="flex space-x-2">
                                <!-- Edit Button -->
                                <button onclick="openEditModal(
                                    '<?php echo $user['id']; ?>',
                                    '<?php echo htmlspecialchars($user['username']); ?>',
                                    '<?php echo htmlspecialchars($user['email']); ?>',
                                    '<?php echo $user['role']; ?>',
                                    <?php echo $user['emailVerified'] ? 'true' : 'false'; ?>
                                )" class="text-blue-600 hover:text-blue-900">
                                    <i class="fas fa-edit"></i> Edit
                                </button>

                                <!-- Verify Button -->
                                <?php if (!$user['emailVerified']): ?>
                                <form method="POST" class="inline">
                                    <input type="hidden" name="action" value="verify_user">
                                    <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                    <button type="submit" 
                                            class="text-green-600 hover:text-green-900"
                                            onclick="return confirm('Verify this user?')">
                                        <i class="fas fa-check-circle"></i> Verify
                                    </button>
                                </form>
                                <?php endif; ?>

                                <!-- Role Dropdown -->
                                <div class="relative inline-block">
                                    <select name="role" 
                                            onchange="changeRole('<?php echo $user['id']; ?>', this.value)"
                                            class="text-sm border border-gray-300 rounded px-2 py-1 focus:outline-none focus:ring-2 focus:ring-blue-500
                                                <?php echo $user['role'] === 'admin' ? 'bg-red-50 text-red-700' : 
                                                        ($user['role'] === 'mod' ? 'bg-purple-50 text-purple-700' : 'bg-gray-50 text-gray-700'); ?>">
                                        <option value="user" <?php echo $user['role'] === 'user' ? 'selected' : ''; ?>>User</option>
                                        <option value="mod" <?php echo $user['role'] === 'mod' ? 'selected' : ''; ?>>Moderator</option>
                                        <option value="admin" <?php echo $user['role'] === 'admin' ? 'selected' : ''; ?>>Admin</option>
                                    </select>
                                </div>

                                <!-- Delete Button -->
                                <?php if ($user['id'] !== getCurrentUser()['id']): ?>
                                <button onclick="confirmDelete('<?php echo $user['id']; ?>', '<?php echo htmlspecialchars($user['username']); ?>')"
                                        class="text-red-600 hover:text-red-900">
                                    <i class="fas fa-trash"></i> Delete
                                </button>
                                <?php endif; ?>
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
                </div>
                <div class="flex space-x-2">
                    <?php if ($current_page > 1): ?>
                    <a href="?page=<?php echo $current_page - 1; ?>" 
                       class="px-3 py-1 border border-gray-300 rounded-md text-sm font-medium text-gray-700 bg-white hover:bg-gray-50">
                        Previous
                    </a>
                    <?php endif; ?>
                    
                    <?php if ($current_page < $total_pages): ?>
                    <a href="?page=<?php echo $current_page + 1; ?>" 
                       class="px-3 py-1 border border-gray-300 rounded-md text-sm font-medium text-gray-700 bg-white hover:bg-gray-50">
                        Next
                    </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <!-- Statistics Cards -->
    <div class="mt-8 grid grid-cols-1 md:grid-cols-4 gap-6">
        <?php
        $verified_count = 0;
        $admin_count = 0;
        $mod_count = 0;
        $user_count = 0;
        
        foreach ($users as $user) {
            if ($user['emailVerified']) $verified_count++;
            if ($user['role'] === 'admin') $admin_count++;
            if ($user['role'] === 'mod') $mod_count++;
            if ($user['role'] === 'user') $user_count++;
        }
        ?>
        
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-blue-100 text-blue-600">
                    <i class="fas fa-users"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Total Users</p>
                    <p class="text-2xl font-semibold text-gray-900"><?php echo $total_users; ?></p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-green-100 text-green-600">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Verified</p>
                    <p class="text-2xl font-semibold text-gray-900"><?php echo $verified_count; ?></p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-purple-100 text-purple-600">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Admins</p>
                    <p class="text-2xl font-semibold text-gray-900"><?php echo $admin_count; ?></p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-yellow-100 text-yellow-600">
                    <i class="fas fa-user-shield"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Moderators</p>
                    <p class="text-2xl font-semibold text-gray-900"><?php echo $mod_count; ?></p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Create User Modal -->
<div id="createModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">Create New User</h3>
            <form method="POST">
                <input type="hidden" name="action" value="create_user">
                
                <div class="space-y-4">
                    <div>
                        <label for="create_username" class="block text-sm font-medium text-gray-700 mb-1">Username</label>
                        <input type="text" id="create_username" name="username" 
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                               required>
                    </div>
                    
                    <div>
                        <label for="create_email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                        <input type="email" id="create_email" name="email" 
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                               required>
                    </div>
                    
                    <div>
                        <label for="create_password" class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                        <input type="password" id="create_password" name="password" 
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                               minlength="6"
                               required>
                    </div>
                    
                    <div>
                        <label for="create_role" class="block text-sm font-medium text-gray-700 mb-1">Role</label>
                        <select id="create_role" name="role" 
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="user">User</option>
                            <option value="mod">Moderator</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>
                </div>
                
                <div class="mt-6 flex justify-end space-x-2">
                    <button type="button" 
                            onclick="closeCreateModal()"
                            class="px-4 py-2 bg-gray-300 text-gray-800 rounded-md hover:bg-gray-400">
                        Cancel
                    </button>
                    <button type="submit"
                            class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                        Create User
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit User Modal -->
<div id="editModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">Edit User</h3>
            <form method="POST">
                <input type="hidden" name="action" value="edit_user">
                <input type="hidden" name="user_id" id="editUserId">
                
                <div class="space-y-4">
                    <div>
                        <label for="edit_username" class="block text-sm font-medium text-gray-700 mb-1">Username</label>
                        <input type="text" id="edit_username" name="username" 
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                               required>
                    </div>
                    
                    <div>
                        <label for="edit_email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                        <input type="email" id="edit_email" name="email" 
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                               required>
                    </div>
                    
                    <div>
                        <label for="edit_role" class="block text-sm font-medium text-gray-700 mb-1">Role</label>
                        <select id="edit_role" name="role" 
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="user">User</option>
                            <option value="mod">Moderator</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>
                    
                    <div class="flex items-center">
                        <input type="checkbox" id="edit_emailVerified" name="emailVerified" 
                               class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                        <label for="edit_emailVerified" class="ml-2 text-sm text-gray-700">Email Verified</label>
                    </div>
                </div>
                
                <div class="mt-6 flex justify-end space-x-2">
                    <button type="button" 
                            onclick="closeEditModal()"
                            class="px-4 py-2 bg-gray-300 text-gray-800 rounded-md hover:bg-gray-400">
                        Cancel
                    </button>
                    <button type="submit"
                            class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                        Update User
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
            <h3 class="text-lg leading-6 font-medium text-gray-900 mt-2">Delete User</h3>
            <div class="mt-2 px-7 py-3">
                <p class="text-sm text-gray-500" id="deleteModalText">
                    Are you sure you want to delete this user? This action cannot be undone.
                </p>
            </div>
            <div class="items-center px-4 py-3">
                <form method="POST" id="deleteForm">
                    <input type="hidden" name="action" value="delete_user">
                    <input type="hidden" name="user_id" id="deleteUserId">
                    <input type="hidden" name="confirm_delete" value="yes">
                    <button type="button" 
                            onclick="closeDeleteModal()"
                            class="px-4 py-2 bg-gray-300 text-gray-800 rounded-md mr-2 hover:bg-gray-400">
                        Cancel
                    </button>
                    <button type="submit"
                            class="px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700">
                        Delete User
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function openCreateModal() {
    document.getElementById('createModal').classList.remove('hidden');
}

function closeCreateModal() {
    document.getElementById('createModal').classList.add('hidden');
}

function openEditModal(userId, username, email, role, emailVerified) {
    document.getElementById('editUserId').value = userId;
    document.getElementById('edit_username').value = username;
    document.getElementById('edit_email').value = email;
    document.getElementById('edit_role').value = role;
    document.getElementById('edit_emailVerified').checked = emailVerified;
    document.getElementById('editModal').classList.remove('hidden');
}

function closeEditModal() {
    document.getElementById('editModal').classList.add('hidden');
}

function changeRole(userId, newRole) {
    if (confirm('Change user role to ' + newRole + '?')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.innerHTML = `
            <input type="hidden" name="action" value="change_role">
            <input type="hidden" name="user_id" value="${userId}">
            <input type="hidden" name="role" value="${newRole}">
        `;
        document.body.appendChild(form);
        form.submit();
    } else {
        window.location.reload();
    }
}

function confirmDelete(userId, username) {
    document.getElementById('deleteModalText').textContent = 
        `Are you sure you want to delete user "${username}"? This action cannot be undone.`;
    document.getElementById('deleteUserId').value = userId;
    document.getElementById('deleteModal').classList.remove('hidden');
}

function closeDeleteModal() {
    document.getElementById('deleteModal').classList.add('hidden');
}

// Close modals when clicking outside
window.onclick = function(event) {
    const createModal = document.getElementById('createModal');
    const editModal = document.getElementById('editModal');
    const deleteModal = document.getElementById('deleteModal');
    
    if (event.target === createModal) closeCreateModal();
    if (event.target === editModal) closeEditModal();
    if (event.target === deleteModal) closeDeleteModal();
}
</script>

<?php include 'includes/footer.php'; ?>