<?php
// views/posts/create.php
?>
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-8">
        <h1 class="text-2xl font-bold text-gray-900 mb-6">Create New Post</h1>
        
        <form method="POST" action="/posts" class="space-y-6">
            <!-- Title -->
            <div>
                <label for="title" class="block text-sm font-medium text-gray-700 mb-2">Title</label>
                <input 
                    type="text" 
                    id="title" 
                    name="title" 
                    required 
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
                ></textarea>
                <p class="mt-1 text-sm text-gray-500">You can use Markdown formatting in your post.</p>
            </div>
            
            <!-- Tags -->
            <div>
                <label for="tags" class="block text-sm font-medium text-gray-700 mb-2">Tags</label>
                <input 
                    type="text" 
                    id="tags" 
                    name="tags" 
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
                            class="rounded border-gray-300 text-blue-600 focus:ring-blue-500"
                        >
                        <span class="ml-2 text-sm text-gray-700"><?php echo htmlspecialchars($category['title']); ?></span>
                    </label>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>
            
            <!-- Image Upload (Optional) -->
            <div>
                <label for="image" class="block text-sm font-medium text-gray-700 mb-2">Featured Image (Optional)</label>
                <input 
                    type="file" 
                    id="image" 
                    name="image" 
                    accept="image/*"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                >
                <p class="mt-1 text-sm text-gray-500">Maximum file size: 5MB. Supported formats: JPG, PNG, GIF.</p>
            </div>
            
            <!-- Buttons -->
            <div class="flex justify-end space-x-4 pt-6">
                <a href="/posts" class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50 transition-colors">
                    Cancel
                </a>
                <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-md hover:bg-blue-700 transition-colors">
                    Create Post
                </button>
            </div>
        </form>
    </div>
</div>