<?php
require_once '../config.php';
requireAdmin();

// Handle user role update
if (isset($_POST['update_role'])) {
    $userId = $_POST['user_id'];
    $role = $_POST['role'];
    
    $response = apiRequest("/users/$userId/role", [
        'method' => 'PUT',
        'data' => ['role' => $role]
    ]);
    
    if ($response['success']) {
        $_SESSION['message'] = 'User role updated successfully';
        $_SESSION['message_type'] = 'success';
    } else {
        $_SESSION['message'] = 'Failed to update user role';
        $_SESSION['message_type'] = 'error';
    }
    header('Location: index.php');
    exit;
}

// Handle user deletion
if (isset($_GET['delete'])) {
    $userId = $_GET['delete'];
    
    // Prevent self-deletion
    if ($userId == getUser()['id']) {
        $_SESSION['message'] = 'You cannot delete your own account';
        $_SESSION['message_type'] = 'error';
    } else {
        $response = apiRequest("/users/$userId", ['method' => 'DELETE']);
        
        if ($response['success']) {
            $_SESSION['message'] = 'User deleted successfully';
            $_SESSION['message_type'] = 'success';
        } else {
            $_SESSION['message'] = 'Failed to delete user';
            $_SESSION['message_type'] = 'error';
        }
    }
    header('Location: index.php');
    exit;
}

// Fetch users (you'll need to add this endpoint to your Express API)
$response = apiRequest('/users');
$users = $response['success'] ? $response['data'] : [];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Users - Blog Dashboard</title>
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

            <div class="mb-6">
                <h1 class="text-2xl font-bold text-gray-900">Users Management</h1>
                <p class="text-gray-600">Manage user accounts and permissions</p>
            </div>

            <!-- Users Table -->
            <div class="bg-white rounded-lg shadow-sm overflow-hidden">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">User</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Role</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Joined</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        <?php foreach ($users as $user): ?>
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4">
                                <div class="font-medium text-gray-900"><?= htmlspecialchars($user['username']) ?></div>
                                <div class="text-sm text-gray-500"><?= htmlspecialchars($user['email']) ?></div>
                            </td>
                            <td class="px-6 py-4">
                                <form method="POST" class="flex items-center space-x-2">
                                    <input type="hidden" name="user_id" value="<?= $user['id'] ?>">
                                    <select name="role" 
                                            onchange="this.form.submit()"
                                            class="px-2 py-1 border border-gray-300 rounded text-sm <?= $user['role'] == 'admin' ? 'bg-purple-100 text-purple-800' : 'bg-blue-100 text-blue-800' ?>">
                                        <option value="user" <?= $user['role'] == 'user' ? 'selected' : '' ?>>User</option>
                                        <option value="admin" <?= $user['role'] == 'admin' ? 'selected' : '' ?>>Admin</option>
                                    </select>
                                    <input type="hidden" name="update_role" value="1">
                                </form>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600">
                                <?= date('M j, Y', strtotime($user['createdAt'])) ?>
                            </td>
                            <td class="px-6 py-4">
                                <?php if ($user['id'] != getUser()['id']): ?>
                                    <a href="?delete=<?= $user['id'] ?>" 
                                       onclick="return confirm('Are you sure you want to delete this user?')"
                                       class="text-red-600 hover:text-red-900 text-sm font-medium">Delete</a>
                                <?php else: ?>
                                    <span class="text-gray-400 text-sm">Current user</span>
                                <?php endif; ?>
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