<?php
// views/posts/index.php
?>
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Header -->
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">All Posts</h1>
            <p class="mt-2 text-gray-600">Discover the latest articles from our community</p>
        </div>
        
        <?php if (isset($user) && $user && $user['emailVerified']): ?>
        <a href="/posts/create" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors">
            Create Post
        </a>
        <?php endif; ?>
    </div>

    <!-- Flash Messages -->
    <?php if (isset($_SESSION['success'])): ?>
    <div class="rounded-md bg-green-50 p-4 mb-6 flash-message">
        <div class="flex">
            <div class="flex-shrink-0">
                <i class="h-5 w-5 text-green-400" data-lucide="check-circle"></i>
            </div>
            <div class="ml-3">
                <p class="text-sm font-medium text-green-800"><?php echo htmlspecialchars($_SESSION['success']); ?></p>
            </div>
        </div>
    </div>
    <?php unset($_SESSION['success']); endif; ?>

    <?php if (isset($_SESSION['error'])): ?>
    <div class="rounded-md bg-red-50 p-4 mb-6 flash-message">
        <div class="flex">
            <div class="flex-shrink-0">
                <i class="h-5 w-5 text-red-400" data-lucide="alert-circle"></i>
            </div>
            <div class="ml-3">
                <p class="text-sm font-medium text-red-800"><?php echo htmlspecialchars($_SESSION['error']); ?></p>
            </div>
        </div>
    </div>
    <?php unset($_SESSION['error']); endif; ?>

    <!-- Posts Grid -->
    <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
        <?php if (empty($posts)): ?>
            <div class="col-span-full text-center py-12">
                <i class="h-12 w-12 text-gray-400 mx-auto" data-lucide="file-text"></i>
                <h3 class="mt-4 text-lg font-medium text-gray-900">No posts yet</h3>
                <p class="mt-2 text-gray-500">Be the first to create a post!</p>
            </div>
        <?php else: ?>
            <?php foreach ($posts as $post): ?>
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden hover:shadow-md transition-shadow">
                <?php if ($post['imageUrl']): ?>
                <img src="<?php echo $this->config['api_url'] . $post['imageUrl']; ?>" alt="<?php echo htmlspecialchars($post['title']); ?>" class="w-full h-48 object-cover">
                <?php endif; ?>
                
                <div class="p-6">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-sm text-gray-500">
                            By <?php echo htmlspecialchars($post['user']['username']); ?>
                        </span>
                        <span class="text-sm text-gray-500">
                            <?php echo date('M j, Y', strtotime($post['createdAt'])); ?>
                        </span>
                    </div>
                    
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">
                        <a href="/posts/<?php echo $post['slug']; ?>" class="hover:text-blue-600 transition-colors">
                            <?php echo htmlspecialchars($post['title']); ?>
                        </a>
                    </h3>
                    
                    <p class="text-gray-600 mb-4 line-clamp-3">
                        <?php 
                        $excerpt = strip_tags($post['contentHtml'] ?? '');
                        echo strlen($excerpt) > 150 ? substr($excerpt, 0, 150) . '...' : $excerpt;
                        ?>
                    </p>
                    
                    <!-- Tags -->
                    <?php if (!empty($post['tags'])): ?>
                    <div class="flex flex-wrap gap-1 mb-4">
                        <?php foreach ($post['tags'] as $postTag): ?>
                        <a href="/tags/<?php echo urlencode($postTag['tag']['name']); ?>" class="inline-block bg-gray-100 text-gray-700 text-xs px-2 py-1 rounded hover:bg-gray-200 transition-colors">
                            #<?php echo htmlspecialchars($postTag['tag']['name']); ?>
                        </a>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>
                    
                    <!-- Stats -->
                    <div class="flex items-center justify-between text-sm text-gray-500">
                        <div class="flex items-center space-x-4">
                            <span class="flex items-center">
                                <i class="h-4 w-4 mr-1" data-lucide="message-circle"></i>
                                <?php echo $post['_count']['comments'] ?? 0; ?>
                            </span>
                            <span class="flex items-center">
                                <i class="h-4 w-4 mr-1" data-lucide="heart"></i>
                                <?php echo $post['_count']['votes'] ?? 0; ?>
                            </span>
                        </div>
                        
                        <!-- Categories -->
                        <?php if (!empty($post['categories'])): ?>
                        <div class="flex space-x-1">
                            <?php foreach (array_slice($post['categories'], 0, 2) as $postCategory): ?>
                            <a href="/categories/<?php echo $postCategory['category']['id']; ?>/posts" class="text-blue-600 hover:text-blue-800 text-xs">
                                <?php echo htmlspecialchars($postCategory['category']['title']); ?>
                            </a>
                            <?php 
                            $slicedCategories = array_slice($post['categories'], 0, 2);
                            if ($postCategory !== end($slicedCategories)): ?>,<?php endif; ?>
                            <?php endforeach; ?>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <!-- Pagination -->
    <?php if (isset($pagination) && $pagination['pages'] > 1): ?>
    <div class="mt-8 flex justify-center">
        <nav class="flex space-x-2">
            <?php if ($pagination['page'] > 1): ?>
            <a href="/posts?page=<?php echo $pagination['page'] - 1; ?>" class="px-3 py-2 text-gray-500 hover:text-gray-700">
                <i class="h-4 w-4" data-lucide="chevron-left"></i>
            </a>
            <?php endif; ?>
            
            <?php for ($i = 1; $i <= $pagination['pages']; $i++): ?>
                <?php if ($i == $pagination['page']): ?>
                <span class="px-3 py-2 bg-blue-600 text-white rounded"><?php echo $i; ?></span>
                <?php else: ?>
                <a href="/posts?page=<?php echo $i; ?>" class="px-3 py-2 text-gray-500 hover:text-gray-700 rounded"><?php echo $i; ?></a>
                <?php endif; ?>
            <?php endfor; ?>
            
            <?php if ($pagination['page'] < $pagination['pages']): ?>
            <a href="/posts?page=<?php echo $pagination['page'] + 1; ?>" class="px-3 py-2 text-gray-500 hover:text-gray-700">
                <i class="h-4 w-4" data-lucide="chevron-right"></i>
            </a>
            <?php endif; ?>
        </nav>
    </div>
    <?php endif; ?>
</div>