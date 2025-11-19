<?php
// views/comments/edit.php
?>
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Back Button -->
    <a href="/posts/<?php echo $post['slug']; ?>" class="inline-flex items-center text-blue-600 hover:text-blue-800 mb-6">
        <i class="h-4 w-4 mr-2" data-lucide="arrow-left"></i>
        Back to Post
    </a>

    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-8">
        <h1 class="text-2xl font-bold text-gray-900 mb-6">Edit Comment</h1>
        
        <!-- Post Context -->
        <div class="bg-gray-50 rounded-lg p-4 mb-6">
            <h3 class="font-semibold text-gray-900 mb-2">On post: "<?php echo htmlspecialchars($post['title']); ?>"</h3>
            <p class="text-sm text-gray-600">Your comment will be updated on this post.</p>
        </div>
        
        <form method="POST" action="/comments/<?php echo $comment['id']; ?>" class="space-y-6">
            <!-- Content -->
            <div>
                <label for="content" class="block text-sm font-medium text-gray-700 mb-2">Comment</label>
                <textarea 
                    id="content" 
                    name="content" 
                    rows="6" 
                    required 
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                    placeholder="Edit your comment..."
                ><?php echo htmlspecialchars($comment['content']); ?></textarea>
            </div>
            
            <!-- Buttons -->
            <div class="flex justify-between pt-6">
                <div>
                    <a href="/posts/<?php echo $post['slug']; ?>" class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50 transition-colors">
                        Cancel
                    </a>
                </div>
                <div class="flex space-x-4">
                <!-- Change the delete link to a form -->
                    <form method="POST" action="/comments/<?php echo $comment['id']; ?>/delete" class="inline" onsubmit="return confirm('Are you sure you want to delete this comment? This action cannot be undone.')">
                        <button type="submit" class="px-4 py-2 border border-red-300 text-red-700 rounded-md hover:bg-red-50 transition-colors">
                            Delete Comment
                        </button>
                    </form>
                    <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-md hover:bg-blue-700 transition-colors">
                        Update Comment
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>