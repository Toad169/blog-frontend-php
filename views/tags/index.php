<?php
// views/tags/index.php
?>
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="text-center mb-12">
        <h1 class="text-3xl font-bold text-gray-900">Tags</h1>
        <p class="mt-2 text-gray-600">Explore content by tags</p>
    </div>

    <div class="flex flex-wrap gap-3 justify-center">
        <?php if (empty($tags)): ?>
            <div class="text-center py-12">
                <i class="h-12 w-12 text-gray-400 mx-auto" data-lucide="tag"></i>
                <h3 class="mt-4 text-lg font-medium text-gray-900">No tags yet</h3>
                <p class="mt-2 text-gray-500">Tags will appear here once used in posts</p>
            </div>
        <?php else: ?>
            <?php foreach ($tags as $tag): ?>
            <a href="/tags/<?php echo urlencode($tag['name']); ?>" class="inline-flex items-center bg-white border border-gray-200 rounded-full px-4 py-2 hover:bg-gray-50 hover:shadow-sm transition-all group">
                <i class="h-4 w-4 text-gray-400 mr-2 group-hover:text-blue-600 transition-colors" data-lucide="tag"></i>
                <span class="text-gray-700 group-hover:text-blue-600 transition-colors">
                    #<?php echo htmlspecialchars($tag['name']); ?>
                </span>
                <span class="ml-2 bg-gray-100 text-gray-500 text-xs px-2 py-1 rounded-full">
                    <?php echo $tag['count']; ?>
                </span>
            </a>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>