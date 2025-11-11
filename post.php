<?php
require_once 'includes/auth.php';

$auth = getAuth();
$slug = $_GET['slug'] ?? '';

if (empty($slug)) {
    header('Location: ../'); // Redirect to your main site
    exit;
}

// Get post data - using optional auth so public can view
$postResponse = $auth->getPost($slug);
$post = $postResponse['success'] ? $postResponse['data'] : null;

if (!$post) {
    http_response_code(404);
    $error = 'Post not found';
}

// Get related posts (optional)
$relatedPostsResponse = $auth->getAllPosts(1, 3);
$relatedPosts = $relatedPostsResponse['success'] ? array_slice($relatedPostsResponse['data']['posts'] ?? [], 0, 3) : [];

// Check for comment submission messages
if (isset($_SESSION['comment_success'])) {
    $message = $_SESSION['comment_success'];
    unset($_SESSION['comment_success']);
} elseif (isset($_SESSION['comment_error'])) {
    $error = $_SESSION['comment_error'];
    unset($_SESSION['comment_error']);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($post) ? htmlspecialchars($post['title']) : 'Post Not Found'; ?> - <?php echo APP_NAME; ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .post-content h1 { @apply text-3xl font-bold mt-8 mb-4; }
        .post-content h2 { @apply text-2xl font-bold mt-6 mb-3; }
        .post-content h3 { @apply text-xl font-bold mt-5 mb-2; }
        .post-content p { @apply mb-4 leading-relaxed; }
        .post-content ul { @apply list-disc list-inside mb-4; }
        .post-content ol { @apply list-decimal list-inside mb-4; }
        .post-content li { @apply mb-1; }
        .post-content blockquote { @apply border-l-4 border-gray-300 pl-4 italic my-4; }
        .post-content code { @apply bg-gray-100 px-2 py-1 rounded text-sm; }
        .post-content pre { @apply bg-gray-800 text-gray-100 p-4 rounded-lg overflow-x-auto my-4; }
        .post-content pre code { @apply bg-transparent p-0 text-inherit; }
        .post-content a { @apply text-blue-600 hover:text-blue-800 underline; }
        .post-content img { @apply max-w-full h-auto rounded-lg my-4; }
        .post-content table { @apply w-full border-collapse border border-gray-300 my-4; }
        .post-content th, .post-content td { @apply border border-gray-300 px-4 py-2; }
        .post-content th { @apply bg-gray-100 font-semibold; }
    </style>
</head>
<body class="bg-gray-50">
    <!-- Navigation -->
    <nav class="bg-white shadow-sm border-b">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center py-4">
                <div class="flex items-center">
                    <a href="../" class="text-xl font-bold text-gray-900"><?php echo APP_NAME; ?></a>
                </div>
                <div class="flex items-center space-x-4">
                    <?php if (isLoggedIn()): ?>
                    <a href="dashboard.php" class="text-gray-700 hover:text-gray-900">Dashboard</a>
                    <a href="posts.php" class="text-gray-700 hover:text-gray-900">Posts</a>
                    <a href="logout.php" class="text-red-600 hover:text-red-800">Logout</a>
                    <?php else: ?>
                    <a href="login.php" class="text-gray-700 hover:text-gray-900">Login</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <?php if (isset($error)): ?>
        <!-- Error State -->
        <div class="text-center py-16">
            <i class="fas fa-exclamation-triangle text-gray-400 text-6xl mb-4"></i>
            <h1 class="text-2xl font-bold text-gray-900 mb-2">Post Not Found</h1>
            <p class="text-gray-600 mb-6">The post you're looking for doesn't exist or has been removed.</p>
            <a href="../" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700">
                Back to Home
            </a>
        </div>
        <?php else: ?>
        <!-- Post Content -->
        <article class="bg-white rounded-lg shadow-lg overflow-hidden">
            <!-- Featured Image -->
            <?php if (!empty($post['imageUrl'])): ?>
            <div class="w-full h-64 sm:h-96 bg-gray-200">
                <img src="<?php echo htmlspecialchars($post['imageUrl']); ?>" 
                     alt="<?php echo htmlspecialchars($post['title']); ?>" 
                     class="w-full h-full object-cover">
            </div>
            <?php endif; ?>

            <div class="p-6 sm:p-8">
                <!-- Post Header -->
                <header class="mb-8">
                    <h1 class="text-3xl sm:text-4xl font-bold text-gray-900 mb-4">
                        <?php echo htmlspecialchars($post['title']); ?>
                    </h1>
                    
                    <div class="flex flex-wrap items-center gap-4 text-sm text-gray-600">
                        <!-- Author -->
                        <div class="flex items-center">
                            <i class="fas fa-user mr-2"></i>
                            <span><?php echo htmlspecialchars($post['user']['username'] ?? 'Unknown Author'); ?></span>
                        </div>
                        
                        <!-- Date -->
                        <div class="flex items-center">
                            <i class="fas fa-calendar mr-2"></i>
                            <span><?php echo date('F j, Y', strtotime($post['createdAt'])); ?></span>
                        </div>
                        
                        <!-- Reading Time (estimate) -->
                        <?php
                        $wordCount = str_word_count(strip_tags($post['content'] ?? ''));
                        $readingTime = max(1, ceil($wordCount / 200));
                        ?>
                        <div class="flex items-center">
                            <i class="fas fa-clock mr-2"></i>
                            <span><?php echo $readingTime; ?> min read</span>
                        </div>
                        
                        <!-- Comments Count -->
                        <div class="flex items-center">
                            <i class="fas fa-comment mr-2"></i>
                            <span><?php echo $post['_count']['comments'] ?? 0; ?> comments</span>
                        </div>
                    </div>

                    <!-- Categories & Tags -->
                    <div class="mt-4 flex flex-wrap gap-2">
                        <?php if (!empty($post['categories'])): ?>
                        <?php foreach ($post['categories'] as $postCategory): ?>
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                            <?php echo htmlspecialchars($postCategory['category']['title']); ?>
                        </span>
                        <?php endforeach; ?>
                        <?php endif; ?>
                        
                        <?php if (!empty($post['tags'])): ?>
                        <?php foreach ($post['tags'] as $postTag): ?>
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                            #<?php echo htmlspecialchars($postTag['tag']['name']); ?>
                        </span>
                        <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </header>

                <!-- Post Content -->
                <div class="prose prose-lg max-w-none post-content">
                    <?php if (!empty($post['contentHtml'])): ?>
                    <!-- Use rendered HTML if available -->
                    <?php echo $post['contentHtml']; ?>
                    <?php else: ?>
                    <!-- Fallback to plain text with basic formatting -->
                    <div class="whitespace-pre-wrap"><?php echo htmlspecialchars($post['content'] ?? ''); ?></div>
                    <?php endif; ?>
                </div>

                <!-- Post Footer -->
                <footer class="mt-12 pt-8 border-t border-gray-200">
                    <div class="flex justify-between items-center">
                        <div class="text-sm text-gray-600">
                            Last updated: <?php echo date('F j, Y \a\t g:i A', strtotime($post['updatedAt'] ?? $post['createdAt'])); ?>
                        </div>
                        
                        <?php if (isLoggedIn() && (isModerator() || $post['user']['id'] === getCurrentUser()['id'])): ?>
                        <div>
                            <a href="post-edit.php?slug=<?php echo urlencode($post['slug']); ?>" 
                               class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 bg-white hover:bg-gray-50">
                                <i class="fas fa-edit mr-2"></i>
                                Edit Post
                            </a>
                        </div>
                        <?php endif; ?>
                    </div>
                </footer>
            </div>
        </article>

        <!-- Comments Section -->
        <section class="mt-12 bg-white rounded-lg shadow-lg p-6">
            <h2 class="text-2xl font-bold text-gray-900 mb-6">
                Comments (<?php echo $post['_count']['comments'] ?? 0; ?>)
            </h2>
            
            <?php if (!empty($post['comments'])): ?>
            <div class="space-y-6">
                <?php foreach ($post['comments'] as $comment): ?>
                <div class="border-b border-gray-200 pb-6 last:border-b-0">
                    <div class="flex justify-between items-start mb-2">
                        <div class="flex items-center">
                            <div class="w-8 h-8 bg-blue-500 rounded-full flex items-center justify-center mr-3">
                                <span class="text-white text-sm font-medium">
                                    <?php echo strtoupper(substr($comment['user']['username'] ?? 'U', 0, 1)); ?>
                                </span>
                            </div>
                            <span class="font-medium text-gray-900">
                                <?php echo htmlspecialchars($comment['user']['username'] ?? 'Anonymous'); ?>
                            </span>
                        </div>
                        <span class="text-sm text-gray-500">
                            <?php echo date('M j, Y g:i A', strtotime($comment['createdAt'])); ?>
                        </span>
                    </div>
                    <p class="text-gray-700 ml-11"><?php echo htmlspecialchars($comment['content']); ?></p>
                    
                    <?php if (isset($comment['_count']['votes'])): ?>
                    <div class="ml-11 mt-2 flex items-center text-sm text-gray-500">
                        <i class="fas fa-heart text-red-400 mr-1"></i>
                        <span><?php echo $comment['_count']['votes']; ?> likes</span>
                    </div>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
            </div>
            <?php else: ?>
            <div class="text-center py-8">
                <i class="fas fa-comments text-gray-300 text-4xl mb-4"></i>
                <p class="text-gray-500">No comments yet. Be the first to comment!</p>
            </div>
            <?php endif; ?>

            <!-- Add Comment Form (for logged-in users) -->
            <!-- Replace the comment form section with this: -->
            <?php if (isLoggedIn()): ?>
            <div class="mt-8">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Add a Comment</h3>
                <form method="POST" action="comment-submit.php">
                    <input type="hidden" name="postId" value="<?php echo htmlspecialchars($post['id']); ?>">
                    <input type="hidden" name="slug" value="<?php echo htmlspecialchars($post['slug']); ?>">
                    <textarea name="content" 
                            rows="4"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                            placeholder="Write your comment..."
                            maxlength="1000"
                            required></textarea>
                    <div class="mt-3 flex justify-between items-center">
                        <span class="text-xs text-gray-500">Max 1000 characters</span>
                        <button type="submit" 
                                class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                            Post Comment
                        </button>
                    </div>
                </form>
            </div>
            <?php else: ?>
            <div class="mt-6 text-center">
                <p class="text-gray-600">
                    <a href="login.php?return=<?php echo urlencode($_SERVER['REQUEST_URI']); ?>" 
                    class="text-blue-600 hover:text-blue-800 font-medium">Sign in</a> 
                    to leave a comment
                </p>
            </div>
            <?php endif; ?>
        </section>

        <!-- Related Posts -->
        <?php if (!empty($relatedPosts)): ?>
        <section class="mt-12">
            <h2 class="text-2xl font-bold text-gray-900 mb-6">Related Posts</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <?php foreach ($relatedPosts as $relatedPost): ?>
                <?php if ($relatedPost['slug'] !== $post['slug']): ?>
                <a href="post.php?slug=<?php echo urlencode($relatedPost['slug']); ?>" 
                   class="bg-white rounded-lg shadow-md hover:shadow-lg transition-shadow duration-300 overflow-hidden">
                    <?php if (!empty($relatedPost['imageUrl'])): ?>
                    <div class="h-48 bg-gray-200">
                        <img src="<?php echo htmlspecialchars($relatedPost['imageUrl']); ?>" 
                             alt="<?php echo htmlspecialchars($relatedPost['title']); ?>" 
                             class="w-full h-full object-cover">
                    </div>
                    <?php endif; ?>
                    <div class="p-4">
                        <h3 class="font-semibold text-gray-900 mb-2 line-clamp-2">
                            <?php echo htmlspecialchars($relatedPost['title']); ?>
                        </h3>
                        <p class="text-sm text-gray-600">
                            <?php echo date('M j, Y', strtotime($relatedPost['createdAt'])); ?>
                        </p>
                    </div>
                </a>
                <?php endif; ?>
                <?php endforeach; ?>
            </div>
        </section>
        <?php endif; ?>
        <?php endif; ?>
    </div>

    <!-- Footer -->
    <footer class="bg-white border-t mt-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <div class="text-center text-gray-600">
                <p>&copy; <?php echo date('Y'); ?> <?php echo APP_NAME; ?>. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script>
        // Simple comment form handling
        document.addEventListener('DOMContentLoaded', function() {
            const commentForm = document.querySelector('form[action="/api/comments"]');
            if (commentForm) {
                commentForm.addEventListener('submit', function(e) {
                    e.preventDefault();
                    
                    const formData = new FormData(this);
                    const data = {
                        postId: formData.get('postId'),
                        content: formData.get('content').trim()
                    };

                    // Validation
                    if (!data.content) {
                        alert('Please enter a comment');
                        return;
                    }

                    // Check if user is logged in
                    const isLoggedIn = <?php echo isLoggedIn() ? 'true' : 'false'; ?>;
                    
                    if (!isLoggedIn) {
                        alert('Please log in to post comments');
                        window.location.href = 'login.php?return=' + encodeURIComponent(window.location.href);
                        return;
                    }

                    // Show loading state
                    const submitBtn = commentForm.querySelector('button[type="submit"]');
                    const originalText = submitBtn.innerHTML;
                    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Posting...';
                    submitBtn.disabled = true;

                    // Make API request
                    fetch('/api/comments', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Authorization': 'Bearer <?php echo $auth->getToken(); ?>'
                        },
                        body: JSON.stringify(data)
                    })
                    .then(response => response.json().then(data => ({ status: response.status, body: data })))
                    .then(({ status, body }) => {
                        if (status === 201 || status === 200) {
                            // Success - reload to show new comment
                            location.reload();
                        } else {
                            // Show error
                            alert(body.error || 'Failed to post comment. Please try again.');
                            submitBtn.innerHTML = originalText;
                            submitBtn.disabled = false;
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('Network error. Please check your connection and try again.');
                        submitBtn.innerHTML = originalText;
                        submitBtn.disabled = false;
                    });
                });
            }

            // Add character counter for comment textarea
            const commentTextarea = document.querySelector('textarea[name="content"]');
            if (commentTextarea) {
                const counter = document.createElement('div');
                counter.className = 'text-xs text-gray-500 mt-1 text-right';
                commentTextarea.parentNode.appendChild(counter);

                function updateCounter() {
                    const length = commentTextarea.value.length;
                    counter.textContent = `${length} characters`;
                    
                    if (length > 1000) {
                        counter.className = 'text-xs text-red-500 mt-1 text-right';
                    } else {
                        counter.className = 'text-xs text-gray-500 mt-1 text-right';
                    }
                }

                commentTextarea.addEventListener('input', updateCounter);
                updateCounter(); // Initial count
            }
        });
    </script>
</body>
</html>