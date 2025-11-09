<?php require_once 'config.php'; ?>
<nav class="bg-white shadow-sm border-b">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex items-center">
                <h1 class="text-xl font-bold text-gray-800">Blog Dashboard</h1>
            </div>
            <div class="flex items-center space-x-4">
                <span class="text-gray-700">Welcome, <?= htmlspecialchars(getUser()['username']) ?></span>
                <?php if (isAdmin()): ?>
                    <span class="bg-purple-100 text-purple-800 text-xs px-2 py-1 rounded-full">Admin</span>
                <?php endif; ?>
                <a href="logout.php" class="text-red-600 hover:text-red-800 text-sm font-medium">Logout</a>
            </div>
        </div>
    </div>
</nav>