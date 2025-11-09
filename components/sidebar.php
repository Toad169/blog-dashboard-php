<div class="w-64 bg-white min-h-screen shadow-md">
    <nav class="mt-6">
        <a href="index.php" 
           class="block py-3 px-6 text-gray-700 hover:bg-blue-50 hover:text-blue-600 border-r-2 border-transparent hover:border-blue-600 <?= basename($_SERVER['PHP_SELF']) == 'index.php' ? 'bg-blue-50 text-blue-600 border-blue-600' : '' ?>">
            📊 Dashboard
        </a>
        <a href="posts/index.php" 
           class="block py-3 px-6 text-gray-700 hover:bg-blue-50 hover:text-blue-600 border-r-2 border-transparent hover:border-blue-600 <?= strpos($_SERVER['PHP_SELF'], 'posts/') !== false ? 'bg-blue-50 text-blue-600 border-blue-600' : '' ?>">
            📝 Posts
        </a>
        <a href="categories/index.php" 
           class="block py-3 px-6 text-gray-700 hover:bg-blue-50 hover:text-blue-600 border-r-2 border-transparent hover:border-blue-600 <?= strpos($_SERVER['PHP_SELF'], 'categories/') !== false ? 'bg-blue-50 text-blue-600 border-blue-600' : '' ?>">
            📁 Categories
        </a>
        <?php if (isAdmin()): ?>
        <a href="users/index.php" 
           class="block py-3 px-6 text-gray-700 hover:bg-blue-50 hover:text-blue-600 border-r-2 border-transparent hover:border-blue-600 <?= strpos($_SERVER['PHP_SELF'], 'users/') !== false ? 'bg-blue-50 text-blue-600 border-blue-600' : '' ?>">
            👥 Users
        </a>
        <?php endif; ?>
    </nav>
</div>