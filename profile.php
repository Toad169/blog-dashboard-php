<?php
require_once 'includes/auth.php';
requireAuth();

$user = getCurrentUser();
$auth = getAuth();
$message = '';
$error = '';

// Determine active tab
$active_tab = $_GET['tab'] ?? 'profile';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'update_profile') {
        $username = trim($_POST['username'] ?? '');
        $email = trim($_POST['email'] ?? '');
        
        if (empty($username) || empty($email)) {
            $error = 'Username and email are required';
            $active_tab = 'profile';
        } else {
            $result = $auth->updateProfile([
                'username' => $username,
                'email' => $email
            ]);
            
            if ($result['success']) {
                $message = 'Profile updated successfully';
                $user = getCurrentUser();
                $active_tab = 'profile';
            } else {
                $error = $result['error'] ?? 'Failed to update profile';
                $active_tab = 'profile';
            }
        }
    } elseif ($action === 'change_password') {
        $currentPassword = $_POST['current_password'] ?? '';
        $newPassword = $_POST['new_password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';
        
        if (empty($currentPassword) || empty($newPassword) || empty($confirmPassword)) {
            $error = 'All password fields are required';
            $active_tab = 'password';
        } elseif ($newPassword !== $confirmPassword) {
            $error = 'New passwords do not match';
            $active_tab = 'password';
        } elseif (strlen($newPassword) < 6) {
            $error = 'New password must be at least 6 characters long';
            $active_tab = 'password';
        } else {
            $result = $auth->changePassword($currentPassword, $newPassword);
            
            if ($result['success']) {
                $message = 'Password changed successfully';
                $active_tab = 'password';
            } else {
                $error = $result['error'] ?? 'Failed to change password';
                $active_tab = 'password';
            }
        }
    }
}

// Refresh user data
$auth->refreshUserData();
$user = getCurrentUser();
?>

<?php include 'includes/header.php'; ?>

<div class="p-6">
    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-gray-900">Profile Settings</h1>
        <p class="text-gray-600">Manage your account settings and preferences</p>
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

    <div class="bg-white rounded-lg shadow">
        <!-- Tabs Navigation -->
        <div class="border-b border-gray-200">
            <nav class="flex -mb-px">
                <a href="?tab=profile" 
                   class="<?php echo $active_tab === 'profile' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'; ?> flex items-center py-4 px-6 border-b-2 font-medium text-sm">
                    <i class="fas fa-user-circle mr-2"></i>
                    Profile Information
                </a>
                <a href="?tab=password" 
                   class="<?php echo $active_tab === 'password' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'; ?> flex items-center py-4 px-6 border-b-2 font-medium text-sm">
                    <i class="fas fa-key mr-2"></i>
                    Change Password
                </a>
                <a href="?tab=account" 
                   class="<?php echo $active_tab === 'account' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'; ?> flex items-center py-4 px-6 border-b-2 font-medium text-sm">
                    <i class="fas fa-info-circle mr-2"></i>
                    Account Information
                </a>
            </nav>
        </div>

        <!-- Tab Content -->
        <div class="p-6">
            <!-- Profile Information Tab -->
            <?php if ($active_tab === 'profile'): ?>
            <div class="max-w-2xl">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Update Profile Information</h2>
                <p class="text-gray-600 mb-6">Update your account's profile information and email address.</p>
                
                <form method="POST">
                    <input type="hidden" name="action" value="update_profile">
                    
                    <div class="space-y-6">
                        <div>
                            <label for="username" class="block text-sm font-medium text-gray-700 mb-2">Username</label>
                            <input type="text" id="username" name="username" 
                                   value="<?php echo htmlspecialchars($user['username']); ?>"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200"
                                   required>
                        </div>
                        
                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email Address</label>
                            <input type="email" id="email" name="email" 
                                   value="<?php echo htmlspecialchars($user['email']); ?>"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200"
                                   required>
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Account Role</label>
                                <div class="px-3 py-2 bg-gray-50 rounded-lg border border-gray-200">
                                    <span class="text-sm font-medium text-gray-900">
                                        <?php echo htmlspecialchars(ucfirst($user['role'])); ?>
                                    </span>
                                </div>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Verification Status</label>
                                <div class="px-3 py-2 bg-gray-50 rounded-lg border border-gray-200">
                                    <span class="text-sm font-medium <?php echo $user['emailVerified'] ? 'text-green-600' : 'text-yellow-600'; ?>">
                                        <?php echo $user['emailVerified'] ? 'Verified' : 'Pending Verification'; ?>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mt-8 flex justify-end">
                        <button type="submit" 
                                class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition duration-200 font-medium">
                            <i class="fas fa-save mr-2"></i>
                            Save Changes
                        </button>
                    </div>
                </form>
            </div>
            <?php endif; ?>

            <!-- Change Password Tab -->
            <?php if ($active_tab === 'password'): ?>
            <div class="max-w-2xl">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Change Password</h2>
                <p class="text-gray-600 mb-6">Ensure your account is using a long, random password to stay secure.</p>
                
                <form method="POST">
                    <input type="hidden" name="action" value="change_password">
                    
                    <div class="space-y-6">
                        <div>
                            <label for="current_password" class="block text-sm font-medium text-gray-700 mb-2">Current Password</label>
                            <input type="password" id="current_password" name="current_password" 
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200"
                                   placeholder="Enter your current password"
                                   required>
                        </div>
                        
                        <div>
                            <label for="new_password" class="block text-sm font-medium text-gray-700 mb-2">New Password</label>
                            <input type="password" id="new_password" name="new_password" 
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200"
                                   placeholder="Enter your new password"
                                   minlength="6"
                                   required>
                            <p class="text-xs text-gray-500 mt-2">Must be at least 6 characters long</p>
                        </div>
                        
                        <div>
                            <label for="confirm_password" class="block text-sm font-medium text-gray-700 mb-2">Confirm New Password</label>
                            <input type="password" id="confirm_password" name="confirm_password" 
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200"
                                   placeholder="Confirm your new password"
                                   minlength="6"
                                   required>
                        </div>
                    </div>
                    
                    <div class="mt-8 flex justify-end">
                        <button type="submit" 
                                class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition duration-200 font-medium">
                            <i class="fas fa-key mr-2"></i>
                            Update Password
                        </button>
                    </div>
                </form>
            </div>
            <?php endif; ?>

            <!-- Account Information Tab -->
            <?php if ($active_tab === 'account'): ?>
            <div class="max-w-4xl">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Account Information</h2>
                <p class="text-gray-600 mb-6">Your account details and membership information.</p>
                
                <div class="bg-gray-50 rounded-lg border border-gray-200">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 p-6">
                        <!-- Basic Information -->
                        <div class="space-y-4">
                            <h3 class="text-sm font-medium text-gray-500 uppercase tracking-wide">Basic Information</h3>
                            
                            <div>
                                <label class="block text-xs font-medium text-gray-500">User ID</label>
                                <p class="mt-1 text-sm text-gray-900 font-mono bg-white px-3 py-2 rounded border">
                                    <?php echo htmlspecialchars($user['id']); ?>
                                </p>
                            </div>
                            
                            <div>
                                <label class="block text-xs font-medium text-gray-500">Username</label>
                                <p class="mt-1 text-sm text-gray-900 bg-white px-3 py-2 rounded border">
                                    <?php echo htmlspecialchars($user['username']); ?>
                                </p>
                            </div>
                            
                            <div>
                                <label class="block text-xs font-medium text-gray-500">Email Address</label>
                                <p class="mt-1 text-sm text-gray-900 bg-white px-3 py-2 rounded border">
                                    <?php echo htmlspecialchars($user['email']); ?>
                                </p>
                            </div>
                        </div>
                        
                        <!-- Account Status -->
                        <div class="space-y-4">
                            <h3 class="text-sm font-medium text-gray-500 uppercase tracking-wide">Account Status</h3>
                            
                            <div>
                                <label class="block text-xs font-medium text-gray-500">Role</label>
                                <p class="mt-1 text-sm font-medium text-gray-900 bg-white px-3 py-2 rounded border">
                                    <?php echo htmlspecialchars(ucfirst($user['role'])); ?>
                                </p>
                            </div>
                            
                            <div>
                                <label class="block text-xs font-medium text-gray-500">Email Verification</label>
                                <p class="mt-1 text-sm font-medium <?php echo $user['emailVerified'] ? 'text-green-600' : 'text-yellow-600'; ?> bg-white px-3 py-2 rounded border">
                                    <?php echo $user['emailVerified'] ? 'Verified' : 'Pending Verification'; ?>
                                </p>
                            </div>
                            
                            <div>
                                <label class="block text-xs font-medium text-gray-500">Member Since</label>
                                <p class="mt-1 text-sm text-gray-900 bg-white px-3 py-2 rounded border">
                                    <?php echo date('F j, Y \a\t g:i A', strtotime($user['createdAt'])); ?>
                                </p>
                            </div>
                            
                            <?php if (isset($user['updatedAt'])): ?>
                            <div>
                                <label class="block text-xs font-medium text-gray-500">Last Updated</label>
                                <p class="mt-1 text-sm text-gray-900 bg-white px-3 py-2 rounded border">
                                    <?php echo date('F j, Y \a\t g:i A', strtotime($user['updatedAt'])); ?>
                                </p>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <!-- Quick Actions -->
                    <div class="border-t border-gray-200 px-6 py-4 bg-white rounded-b-lg">
                        <h3 class="text-sm font-medium text-gray-500 uppercase tracking-wide mb-3">Quick Actions</h3>
                        <div class="flex space-x-4">
                            <a href="?tab=profile" 
                               class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <i class="fas fa-edit mr-2"></i>
                                Edit Profile
                            </a>
                            <a href="?tab=password" 
                               class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <i class="fas fa-key mr-2"></i>
                                Change Password
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
// Password confirmation validation
document.addEventListener('DOMContentLoaded', function() {
    const newPassword = document.getElementById('new_password');
    const confirmPassword = document.getElementById('confirm_password');
    
    if (newPassword && confirmPassword) {
        function validatePasswords() {
            if (newPassword.value !== confirmPassword.value) {
                confirmPassword.setCustomValidity('Passwords do not match');
            } else {
                confirmPassword.setCustomValidity('');
            }
        }
        
        newPassword.addEventListener('input', validatePasswords);
        confirmPassword.addEventListener('input', validatePasswords);
    }
    
    // Add smooth tab switching
    const tabs = document.querySelectorAll('a[href^="?tab="]');
    tabs.forEach(tab => {
        tab.addEventListener('click', function(e) {
            // Remove active classes from all tabs
            tabs.forEach(t => t.classList.remove('border-blue-500', 'text-blue-600'));
            tabs.forEach(t => t.classList.add('border-transparent', 'text-gray-500'));
            
            // Add active class to clicked tab
            this.classList.remove('border-transparent', 'text-gray-500');
            this.classList.add('border-blue-500', 'text-blue-600');
        });
    });
});
</script>

<?php include 'includes/footer.php'; ?>