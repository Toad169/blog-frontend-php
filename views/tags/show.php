<?php
// views/tags/show.php
?>
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Header -->
    <div class="mb-8">
        <a href="/tags" class="inline-flex items-center text-blue-600 hover:text-blue-800 mb-4">
            <i class="h-4 w-4 mr-2" data-lucide="arrow-left"></i>
            Back to Tags
        </a>
        
        <h1 class="text-3xl font-bold text-gray-900">
            #<?php echo htmlspecialchars($tag); ?>
        </h1>
        <p class="mt-2 text-gray-600">
            <?php echo count($posts); ?> posts tagged with "<?php echo htmlspecialchars($tag); ?>"
        </p>
    </div>

    <!-- Posts List -->
    <div class="space-y-6">
        <?php if (empty($posts)): ?>
            <div class="text-center py-12">
                <i class="h-12 w-12 text-gray-400 mx-auto" data-lucide="file-text"></i>
                <h3 class="mt-4 text-lg font-medium text-gray-900">No posts with this tag</h3>
                <p class="mt-2 text-gray-500">Be the first to create a post with this tag!</p>
            </div>
        <?php else: ?>
            <!-- Same post list structure as categories/posts.php -->
            <?php foreach ($posts as $post): ?>
            <article class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 hover:shadow-md transition-shadow">
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <h2 class="text-xl font-semibold text-gray-900 mb-2">
                            <a href="/posts/<?php echo $post['slug']; ?>" class="hover:text-blue-600 transition-colors">
                                <?php echo htmlspecialchars($post['title']); ?>
                            </a>
                        </h2>
                        
                        <div class="flex items-center space-x-4 text-sm text-gray-500">
                            <span>By <?php echo htmlspecialchars($post['user']['username']); ?></span>
                            <span>•</span>
                            <span><?php echo date('M j, Y', strtotime($post['createdAt'])); ?></span>
                        </div>
                    </div>
                    
                    <!-- Stats -->
                    <div class="flex items-center space-x-4 text-sm text-gray-500">
                        <span class="flex items-center">
                            <i class="h-4 w-4 mr-1" data-lucide="message-circle"></i>
                            <?php echo $post['_count']['comments'] ?? 0; ?>
                        </span>
                        <span class="flex items-center">
                            <i class="h-4 w-4 mr-1" data-lucide="heart"></i>
                            <?php echo $post['_count']['votes'] ?? 0; ?>
                        </span>
                    </div>
                </div>
                
                <p class="text-gray-600 mb-4">
                    <?php 
                    $excerpt = strip_tags($post['contentHtml'] ?? '');
                    echo strlen($excerpt) > 200 ? substr($excerpt, 0, 200) . '...' : $excerpt;
                    ?>
                </p>
                
                <!-- Other tags -->
                <?php if (!empty($post['tags'])): ?>
                <div class="flex flex-wrap gap-1">
                    <?php foreach ($post['tags'] as $postTag): ?>
                    <a href="/tags/<?php echo urlencode($postTag['tag']['name']); ?>" class="inline-block bg-gray-100 text-gray-700 text-xs px-2 py-1 rounded hover:bg-gray-200 transition-colors">
                        #<?php echo htmlspecialchars($postTag['tag']['name']); ?>
                    </a>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </article>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <!-- Pagination -->
    <?php if (isset($pagination) && $pagination['pages'] > 1): ?>
    <div class="mt-8 flex justify-center">
        <nav class="flex space-x-2">
            <!-- Pagination code -->
        </nav>
    </div>
    <?php endif; ?>
</div>