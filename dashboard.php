<?php
require_once 'includes/auth.php';
requireAuth();

$user = getCurrentUser();
$auth = getAuth();

// Get dashboard statistics
$statsResponse = $auth->getDashboardStats();
$stats = $statsResponse['success'] ? $statsResponse['data'] : [];
$totalPosts = $stats['totalPosts'] ?? 0;
$totalUsers = $stats['totalUsers'] ?? 0;
$totalComments = $stats['totalComments'] ?? 0;
$userPostsCount = $stats['userPostsCount'] ?? 0;
$recentPosts = $stats['recentPosts'] ?? [];

// Get recent activity
$activityResponse = $auth->getRecentActivity();
$activity = $activityResponse['success'] ? $activityResponse['data'] : [];
$recentActivityPosts = $activity['recentPosts'] ?? [];
$recentUsers = $activity['recentUsers'] ?? [];

// Calculate some additional stats
$postsPerUser = $totalUsers > 0 ? round($totalPosts / $totalUsers, 1) : 0;
$engagementRate = $totalPosts > 0 ? round(($totalComments / $totalPosts) * 100, 1) : 0;
?>

<?php include 'includes/header.php'; ?>

<div class="p-6">
    <!-- Header -->
    <div class="mb-8">
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Dashboard</h1>
                <p class="text-gray-600">Welcome back, <?php echo htmlspecialchars($user['username']); ?>!</p>
            </div>
            <div class="flex items-center space-x-4">
                <span class="px-3 py-1 bg-blue-100 text-blue-800 text-sm font-medium rounded-full">
                    <?php echo htmlspecialchars(ucfirst($user['role'])); ?>
                </span>
                <span class="text-sm text-gray-500">
                    Last login: <?php echo date('M j, Y g:i A'); ?>
                </span>
            </div>
        </div>
    </div>

    <!-- Quick Stats -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Total Posts -->
        <div class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition-shadow duration-300">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-blue-100 text-blue-600">
                    <i class="fas fa-newspaper text-lg"></i>
                </div>
                <div class="ml-4 flex-1">
                    <p class="text-sm font-medium text-gray-600">Total Posts</p>
                    <p class="text-2xl font-semibold text-gray-900"><?php echo $totalPosts; ?></p>
                </div>
                <div class="text-right">
                    <div class="text-sm text-green-600 font-medium">
                        <i class="fas fa-chart-line mr-1"></i>
                        Live
                    </div>
                    <div class="text-xs text-gray-500 mt-1">All time</div>
                </div>
            </div>
        </div>

        <!-- Total Users -->
        <div class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition-shadow duration-300">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-green-100 text-green-600">
                    <i class="fas fa-users text-lg"></i>
                </div>
                <div class="ml-4 flex-1">
                    <p class="text-sm font-medium text-gray-600">Total Users</p>
                    <p class="text-2xl font-semibold text-gray-900"><?php echo $totalUsers; ?></p>
                </div>
                <div class="text-right">
                    <div class="text-sm text-blue-600 font-medium">
                        <i class="fas fa-user-plus mr-1"></i>
                        Active
                    </div>
                    <div class="text-xs text-gray-500 mt-1">Registered</div>
                </div>
            </div>
        </div>

        <!-- Comments -->
        <div class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition-shadow duration-300">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-purple-100 text-purple-600">
                    <i class="fas fa-comments text-lg"></i>
                </div>
                <div class="ml-4 flex-1">
                    <p class="text-sm font-medium text-gray-600">Comments</p>
                    <p class="text-2xl font-semibold text-gray-900"><?php echo $totalComments; ?></p>
                </div>
                <div class="text-right">
                    <div class="text-sm text-purple-600 font-medium">
                        <?php echo $engagementRate; ?>%
                    </div>
                    <div class="text-xs text-gray-500 mt-1">Engagement</div>
                </div>
            </div>
        </div>

        <!-- Your Posts -->
        <div class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition-shadow duration-300">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-yellow-100 text-yellow-600">
                    <i class="fas fa-edit text-lg"></i>
                </div>
                <div class="ml-4 flex-1">
                    <p class="text-sm font-medium text-gray-600">Your Posts</p>
                    <p class="text-2xl font-semibold text-gray-900"><?php echo $userPostsCount; ?></p>
                </div>
                <div class="text-right">
                    <div class="text-sm text-yellow-600 font-medium">
                        <?php echo $postsPerUser; ?> avg
                    </div>
                    <div class="text-xs text-gray-500 mt-1">Per user</div>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
        <!-- Recent Posts -->
        <div class="bg-white rounded-lg shadow">
            <div class="px-6 py-4 border-b border-gray-200">
                <div class="flex justify-between items-center">
                    <h2 class="text-lg font-semibold text-gray-900">Recent Posts</h2>
                    <a href="posts.php" class="text-sm text-blue-600 hover:text-blue-800 font-medium">
                        View All
                    </a>
                </div>
            </div>
            <div class="p-6">
                <?php if (!empty($recentActivityPosts)): ?>
                    <div class="space-y-4">
                        <?php foreach (array_slice($recentActivityPosts, 0, 5) as $post): ?>
                            <div class="flex items-start space-x-3 p-3 rounded-lg hover:bg-gray-50 transition-colors duration-200">
                                <?php if (!empty($post['imageUrl'])): ?>
                                    <div class="flex-shrink-0 w-12 h-12 bg-gray-200 rounded-lg overflow-hidden">
                                        <img src="<?php echo htmlspecialchars($post['imageUrl']); ?>" 
                                             alt="<?php echo htmlspecialchars($post['title']); ?>"
                                             class="w-full h-full object-cover">
                                    </div>
                                <?php else: ?>
                                    <div class="flex-shrink-0 w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                                        <i class="fas fa-newspaper text-blue-600 text-sm"></i>
                                    </div>
                                <?php endif; ?>
                                
                                <div class="flex-1 min-w-0">
                                    <h3 class="text-sm font-medium text-gray-900 truncate">
                                        <a href="post.php?slug=<?php echo urlencode($post['slug']); ?>" 
                                           class="hover:text-blue-600 transition-colors duration-200">
                                            <?php echo htmlspecialchars($post['title']); ?>
                                        </a>
                                    </h3>
                                    <div class="flex items-center space-x-2 mt-1 text-xs text-gray-500">
                                        <span class="flex items-center">
                                            <i class="fas fa-user mr-1"></i>
                                            <?php echo htmlspecialchars($post['user']['username'] ?? 'Unknown'); ?>
                                        </span>
                                        <span class="flex items-center">
                                            <i class="fas fa-calendar mr-1"></i>
                                            <?php echo date('M j', strtotime($post['createdAt'])); ?>
                                        </span>
                                        <span class="flex items-center">
                                            <i class="fas fa-comment mr-1"></i>
                                            <?php echo $post['_count']['comments'] ?? 0; ?>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="text-center py-8">
                        <i class="fas fa-newspaper text-gray-300 text-4xl mb-4"></i>
                        <p class="text-gray-500">No recent posts</p>
                        <a href="post-create.php" class="inline-block mt-2 text-blue-600 hover:text-blue-800 font-medium">
                            Create your first post
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Quick Actions & Recent Users -->
        <div class="space-y-8">
            <!-- Quick Actions -->
            <div class="bg-white rounded-lg shadow">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h2 class="text-lg font-semibold text-gray-900">Quick Actions</h2>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-2 gap-4">
                        <a href="post-create.php" 
                           class="flex flex-col items-center justify-center p-4 border-2 border-dashed border-gray-300 rounded-lg hover:border-blue-500 hover:bg-blue-50 transition-all duration-200 group">
                            <i class="fas fa-plus text-gray-400 group-hover:text-blue-600 text-xl mb-2"></i>
                            <span class="text-sm font-medium text-gray-700 group-hover:text-blue-700">New Post</span>
                        </a>
                        
                        <a href="posts.php" 
                           class="flex flex-col items-center justify-center p-4 border-2 border-dashed border-gray-300 rounded-lg hover:border-green-500 hover:bg-green-50 transition-all duration-200 group">
                            <i class="fas fa-list text-gray-400 group-hover:text-green-600 text-xl mb-2"></i>
                            <span class="text-sm font-medium text-gray-700 group-hover:text-green-700">Manage Posts</span>
                        </a>
                        
                        <?php if (isModerator()): ?>
                        <a href="categories.php" 
                           class="flex flex-col items-center justify-center p-4 border-2 border-dashed border-gray-300 rounded-lg hover:border-purple-500 hover:bg-purple-50 transition-all duration-200 group">
                            <i class="fas fa-tags text-gray-400 group-hover:text-purple-600 text-xl mb-2"></i>
                            <span class="text-sm font-medium text-gray-700 group-hover:text-purple-700">Categories</span>
                        </a>
                        <?php endif; ?>
                        
                        <?php if (isAdmin()): ?>
                        <a href="users.php" 
                           class="flex flex-col items-center justify-center p-4 border-2 border-dashed border-gray-300 rounded-lg hover:border-red-500 hover:bg-red-50 transition-all duration-200 group">
                            <i class="fas fa-users text-gray-400 group-hover:text-red-600 text-xl mb-2"></i>
                            <span class="text-sm font-medium text-gray-700 group-hover:text-red-700">Users</span>
                        </a>
                        <?php else: ?>
                        <a href="profile.php" 
                           class="flex flex-col items-center justify-center p-4 border-2 border-dashed border-gray-300 rounded-lg hover:border-yellow-500 hover:bg-yellow-50 transition-all duration-200 group">
                            <i class="fas fa-user text-gray-400 group-hover:text-yellow-600 text-xl mb-2"></i>
                            <span class="text-sm font-medium text-gray-700 group-hover:text-yellow-700">Profile</span>
                        </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Recent Users (Admin only) -->
            <?php if (isAdmin() && !empty($recentUsers)): ?>
            <div class="bg-white rounded-lg shadow">
                <div class="px-6 py-4 border-b border-gray-200">
                    <div class="flex justify-between items-center">
                        <h2 class="text-lg font-semibold text-gray-900">Recent Users</h2>
                        <a href="users.php" class="text-sm text-blue-600 hover:text-blue-800 font-medium">
                            View All
                        </a>
                    </div>
                </div>
                <div class="p-6">
                    <div class="space-y-3">
                        <?php foreach ($recentUsers as $recentUser): ?>
                            <div class="flex items-center space-x-3 p-2 rounded-lg hover:bg-gray-50 transition-colors duration-200">
                                <div class="flex-shrink-0 w-8 h-8 bg-blue-500 rounded-full flex items-center justify-center">
                                    <span class="text-white text-xs font-medium">
                                        <?php echo strtoupper(substr($recentUser['username'], 0, 1)); ?>
                                    </span>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-medium text-gray-900 truncate">
                                        <?php echo htmlspecialchars($recentUser['username']); ?>
                                    </p>
                                    <p class="text-xs text-gray-500 truncate">
                                        <?php echo htmlspecialchars($recentUser['email']); ?>
                                    </p>
                                </div>
                                <div class="text-right">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium 
                                        <?php echo $recentUser['emailVerified'] ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800'; ?>">
                                        <?php echo $recentUser['emailVerified'] ? 'Verified' : 'Pending'; ?>
                                    </span>
                                    <p class="text-xs text-gray-500 mt-1">
                                        <?php echo date('M j', strtotime($recentUser['createdAt'])); ?>
                                    </p>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- System Status -->
    <div class="bg-white rounded-lg shadow">
        <div class="px-6 py-4 border-b border-gray-200">
            <h2 class="text-lg font-semibold text-gray-900">System Status</h2>
        </div>
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="text-center">
                    <div class="flex items-center justify-center w-12 h-12 bg-green-100 rounded-full mx-auto mb-3">
                        <i class="fas fa-server text-green-600 text-xl"></i>
                    </div>
                    <h3 class="text-sm font-medium text-gray-900">API Server</h3>
                    <p class="text-xs text-gray-500 mt-1">Express Backend</p>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 mt-2">
                        <i class="fas fa-circle mr-1 text-xs"></i>
                        Online
                    </span>
                </div>
                
                <div class="text-center">
                    <div class="flex items-center justify-center w-12 h-12 bg-blue-100 rounded-full mx-auto mb-3">
                        <i class="fas fa-database text-blue-600 text-xl"></i>
                    </div>
                    <h3 class="text-sm font-medium text-gray-900">Database</h3>
                    <p class="text-xs text-gray-500 mt-1">SQLite</p>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 mt-2">
                        <i class="fas fa-circle mr-1 text-xs"></i>
                        Connected
                    </span>
                </div>
                
                <div class="text-center">
                    <div class="flex items-center justify-center w-12 h-12 bg-purple-100 rounded-full mx-auto mb-3">
                        <i class="fas fa-shield-alt text-purple-600 text-xl"></i>
                    </div>
                    <h3 class="text-sm font-medium text-gray-900">Security</h3>
                    <p class="text-xs text-gray-500 mt-1">JWT Authentication</p>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 mt-2">
                        <i class="fas fa-circle mr-1 text-xs"></i>
                        Active
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Auto-refresh dashboard every 60 seconds
setTimeout(() => {
    window.location.reload();
}, 60000);

// Add some interactive elements
document.addEventListener('DOMContentLoaded', function() {
    // Add hover effects to stats cards
    const statCards = document.querySelectorAll('.bg-white.rounded-lg.shadow');
    statCards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-2px)';
        });
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
        });
    });
});
</script>

<?php include 'includes/footer.php'; ?>