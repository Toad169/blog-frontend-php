<?php
// views/categories/show.php
?>
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Back Button -->
    <a href="/categories" class="inline-flex items-center text-blue-600 hover:text-blue-800 mb-6">
        <i class="h-4 w-4 mr-2" data-lucide="arrow-left"></i>
        Back to Categories
    </a>

    <!-- Category Details -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-8 mb-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-4"><?php echo htmlspecialchars($category['title'] ?? 'Category'); ?></h1>
        
        <div class="flex items-center space-x-6 text-gray-600">
            <span class="flex items-center">
                <i class="h-5 w-5 mr-2" data-lucide="file-text"></i>
                <?php echo $category['_count']['posts'] ?? 0; ?> posts
            </span>
        </div>
        
        <div class="mt-6">
            <a href="/categories/<?php echo $category['id']; ?>/posts" class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition-colors">
                View All Posts
            </a>
        </div>
    </div>

    <!-- Recent Posts -->
    <?php if (!empty($category['posts'])): ?>
    <div>
        <h2 class="text-2xl font-bold text-gray-900 mb-6">Recent Posts</h2>
        <div class="space-y-4">
            <?php foreach (array_slice($category['posts'], 0, 5) as $postCategory): ?>
            <?php $post = $postCategory['post']; ?>
            <article class="bg-white rounded-lg border border-gray-200 p-6 hover:shadow-md transition-shadow">
                <h3 class="text-xl font-semibold text-gray-900 mb-2">
                    <a href="/posts/<?php echo $post['slug']; ?>" class="hover:text-blue-600 transition-colors">
                        <?php echo htmlspecialchars($post['title']); ?>
                    </a>
                </h3>
                
                <div class="flex items-center space-x-4 text-sm text-gray-500 mb-2">
                    <span>By <?php echo htmlspecialchars($post['user']['username']); ?></span>
                    <span>•</span>
                    <span><?php echo date('M j, Y', strtotime($post['createdAt'])); ?></span>
                </div>
                
                <p class="text-gray-600">
                    <?php 
                    $excerpt = strip_tags($post['contentHtml'] ?? '');
                    echo strlen($excerpt) > 150 ? substr($excerpt, 0, 150) . '...' : $excerpt;
                    ?>
                </p>
            </article>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>
</div>