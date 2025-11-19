<?php
// views/posts/edit.php
?>
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-8">
        <h1 class="text-2xl font-bold text-gray-900 mb-6">Edit Post</h1>
        
        <form method="POST" action="/posts/<?php echo $post['slug']; ?>" class="space-y-6">
            <!-- Title -->
            <div>
                <label for="title" class="block text-sm font-medium text-gray-700 mb-2">Title</label>
                <input 
                    type="text" 
                    id="title" 
                    name="title" 
                    required 
                    value="<?php echo htmlspecialchars($post['title']); ?>"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                    placeholder="Enter post title"
                >
            </div>
            
            <!-- Content -->
            <div>
                <label for="content" class="block text-sm font-medium text-gray-700 mb-2">Content</label>
                <textarea 
                    id="content" 
                    name="content" 
                    rows="15" 
                    required 
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                    placeholder="Write your post content here... (Markdown supported)"
                ><?php echo htmlspecialchars($post['content']); ?></textarea>
                <p class="mt-1 text-sm text-gray-500">You can use Markdown formatting in your post.</p>
            </div>
            
            <!-- Tags -->
            <div>
                <label for="tags" class="block text-sm font-medium text-gray-700 mb-2">Tags</label>
                <input 
                    type="text" 
                    id="tags" 
                    name="tags" 
                    value="<?php echo htmlspecialchars($currentTags); ?>"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                    placeholder="Enter tags separated by commas (e.g., php, web-development, tutorial)"
                >
                <p class="mt-1 text-sm text-gray-500">Separate multiple tags with commas.</p>
            </div>
            
            <!-- Categories -->
            <?php if (!empty($categories)): ?>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Categories</label>
                <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
                    <?php foreach ($categories as $category): ?>
                    <label class="flex items-center">
                        <input 
                            type="checkbox" 
                            name="categories[]" 
                            value="<?php echo $category['id']; ?>" 
                            <?php echo in_array($category['id'], $currentCategoryIds) ? 'checked' : ''; ?>
                            class="rounded border-gray-300 text-blue-600 focus:ring-blue-500"
                        >
                        <span class="ml-2 text-sm text-gray-700"><?php echo htmlspecialchars($category['title']); ?></span>
                    </label>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>
            
            <!-- Buttons -->
            <div class="flex justify-between pt-6">
                <div>
                    <a href="/posts/<?php echo $post['slug']; ?>" class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50 transition-colors">
                        Cancel
                    </a>
                </div>
                <div class="flex space-x-4">
                <!-- Change the delete link to a form -->
                    <form method="POST" action="/posts/<?php echo $post['slug']; ?>/delete" class="inline" onsubmit="return confirm('Are you sure you want to delete this post? This action cannot be undone.')">
                        <button type="submit" class="px-4 py-2 border border-red-300 text-red-700 rounded-md hover:bg-red-50 transition-colors">
                            Delete Post
                        </button>
                    </form>
                    <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-md hover:bg-blue-700 transition-colors">
                        Update Post
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>