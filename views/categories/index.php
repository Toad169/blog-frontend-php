<?php
// views/categories/index.php
?>
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="text-center mb-12">
        <h1 class="text-3xl font-bold text-gray-900">Categories</h1>
        <p class="mt-2 text-gray-600">Browse posts by category</p>
    </div>

    <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
        <?php if (empty($categories)): ?>
            <div class="col-span-full text-center py-12">
                <i class="h-12 w-12 text-gray-400 mx-auto" data-lucide="folder"></i>
                <h3 class="mt-4 text-lg font-medium text-gray-900">No categories yet</h3>
                <p class="mt-2 text-gray-500">Categories will appear here once created</p>
            </div>
        <?php else: ?>
            <?php foreach ($categories as $category): ?>
            <a href="/categories/<?php echo $category['id']; ?>/posts" class="block bg-white rounded-lg shadow-sm border border-gray-200 p-6 hover:shadow-md transition-shadow group">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-xl font-semibold text-gray-900 group-hover:text-blue-600 transition-colors">
                        <?php echo htmlspecialchars($category['title']); ?>
                    </h3>
                    <i class="h-5 w-5 text-gray-400 group-hover:text-blue-600 transition-colors" data-lucide="folder"></i>
                </div>
                
                <p class="text-gray-600 mb-4">
                    <?php echo $category['_count']['posts'] ?? 0; ?> posts
                </p>
                
                <div class="text-blue-600 text-sm font-medium group-hover:text-blue-800 transition-colors">
                    Browse posts →
                </div>
            </a>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>