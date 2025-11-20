<?php
// views/posts/show.php - FIXED VERSION
?>
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Back Button -->
    <a href="/posts" class="inline-flex items-center text-blue-600 hover:text-blue-800 mb-6">
        <i class="h-4 w-4 mr-2" data-lucide="arrow-left"></i>
        Back to Posts
    </a>

    <!-- Post Content -->
    <article class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
        <?php if ($post['imageUrl']): ?>
        <img src="<?php echo $post['imageUrl']; ?>" alt="<?php echo htmlspecialchars($post['title']); ?>" class="w-full h-64 object-cover">
        <?php endif; ?>
        
        <div class="p-8">
            <!-- Post Header -->
            <header class="mb-6">
                <div class="flex items-center justify-between mb-4">
                    <div class="flex items-center space-x-4 text-sm text-gray-500">
                        <span>By <?php echo htmlspecialchars($post['user']['username']); ?></span>
                        <span>•</span>
                        <span><?php echo date('F j, Y', strtotime($post['createdAt'])); ?></span>
                    </div>
                    
                    <!-- Vote Buttons -->
                    <?php if (isset($user) && $user): ?>
                    <div class="flex items-center space-x-2" 
                         x-data="voteComponent('<?php echo $post['id']; ?>', 'post')"
                         x-init="init()">
                        <button @click="vote('up')" 
                                :class="userVote?.type === 'up' ? 'text-green-600 bg-green-50' : 'text-gray-400'" 
                                class="p-2 rounded-lg hover:bg-green-50 hover:text-green-600 transition-colors"
                                :disabled="loading">
                            <i class="h-5 w-5" data-lucide="thumbs-up"></i>
                        </button>
                        <span x-text="score" class="text-sm font-medium text-gray-700 min-w-8 text-center"></span>
                        <button @click="vote('down')" 
                                :class="userVote?.type === 'down' ? 'text-red-600 bg-red-50' : 'text-gray-400'" 
                                class="p-2 rounded-lg hover:bg-red-50 hover:text-red-600 transition-colors"
                                :disabled="loading">
                            <i class="h-5 w-5" data-lucide="thumbs-down"></i>
                        </button>
                    </div>
                    <?php endif; ?>
                </div>
                
                <h1 class="text-3xl font-bold text-gray-900 mb-4"><?php echo htmlspecialchars($post['title']); ?></h1>
                
                <!-- Tags -->
                <?php if (!empty($post['tags'])): ?>
                <div class="flex flex-wrap gap-2 mb-4">
                    <?php foreach ($post['tags'] as $postTag): ?>
                    <a href="/tags/<?php echo urlencode($postTag['tag']['name']); ?>" class="inline-block bg-blue-100 text-blue-700 text-sm px-3 py-1 rounded-full hover:bg-blue-200 transition-colors">
                        #<?php echo htmlspecialchars($postTag['tag']['name']); ?>
                    </a>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
                
                <!-- Categories -->
                <?php if (!empty($post['categories'])): ?>
                <div class="flex flex-wrap gap-2">
                    <?php foreach ($post['categories'] as $postCategory): ?>
                    <a href="/categories/<?php echo $postCategory['category']['id']; ?>/posts" class="inline-block bg-gray-100 text-gray-700 text-sm px-3 py-1 rounded hover:bg-gray-200 transition-colors">
                        <?php echo htmlspecialchars($postCategory['category']['title']); ?>
                    </a>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </header>
            
            <!-- Post Content -->
            <div class="prose max-w-none mb-8">
                <?php echo $post['contentHtml'] ?? nl2br(htmlspecialchars($post['content'])); ?>
            </div>
            
            <!-- Post Stats -->
            <footer class="flex items-center justify-between pt-6 border-t border-gray-200">
                <div class="flex items-center space-x-6 text-sm text-gray-500">
                    <span class="flex items-center">
                        <i class="h-4 w-4 mr-1" data-lucide="message-circle"></i>
                        <?php echo count($post['comments'] ?? []); ?> comments
                    </span>
                    <!-- Dynamic vote count that updates with Alpine -->
                    <span class="flex items-center" x-data="{ postVoteCount: <?php echo $post['_count']['votes'] ?? 0; ?> }" 
                          x-text="postVoteCount">
                        <i class="h-4 w-4 mr-1" data-lucide="heart"></i>
                    </span>
                </div>
                
                <?php if (isset($user) && $user && ($user['id'] === $post['user']['id'] || in_array($user['role'], ['admin', 'mod']))): ?>
                <div class="flex space-x-4">
                    <a href="/posts/<?php echo $post['slug']; ?>/edit" class="text-blue-600 hover:text-blue-800 text-sm flex items-center">
                        <i class="h-4 w-4 mr-1" data-lucide="edit"></i>
                        Edit
                    </a>
                    <form method="POST" action="/posts/<?php echo $post['slug']; ?>/delete" class="inline">
                        <button type="submit" onclick="return confirm('Are you sure you want to delete this post?')" 
                                class="text-red-600 hover:text-red-800 text-sm flex items-center">
                            <i class="h-4 w-4 mr-1" data-lucide="trash-2"></i>
                            Delete
                        </button>
                    </form>
                </div>
                <?php endif; ?>
            </footer>
        </div>
    </article>
    
    <!-- Comments Section -->
    <section class="mt-8">
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <h3 class="text-xl font-semibold text-gray-900 mb-6">
                Comments (<?php echo count($post['comments'] ?? []); ?>)
            </h3>
            
            <!-- Add Comment Form -->
            <?php if (isset($user) && $user): ?>
            <form method="POST" action="/comments" class="mb-8">
                <input type="hidden" name="postId" value="<?php echo $post['id']; ?>">
                <div class="mb-4">
                    <textarea name="content" rows="3" placeholder="Add a comment..." class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500" required></textarea>
                </div>
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition-colors">
                    Post Comment
                </button>
            </form>
            <?php else: ?>
            <div class="bg-gray-50 rounded-lg p-4 text-center mb-6">
                <p class="text-gray-600">Please <a href="/login" class="text-blue-600 hover:text-blue-800">login</a> to leave a comment.</p>
            </div>
            <?php endif; ?>
            
            <!-- Comments List -->
            <div class="space-y-6">
                <?php if (empty($post['comments'])): ?>
                <p class="text-gray-500 text-center py-8">No comments yet. Be the first to comment!</p>
                <?php else: ?>
                    <?php foreach ($post['comments'] as $comment): ?>
                    <div class="border-b border-gray-200 pb-6 last:border-b-0">
                        <div class="flex justify-between items-start mb-2">
                            <div class="flex items-center space-x-3">
                                <span class="font-medium text-gray-900"><?php echo htmlspecialchars($comment['user']['username']); ?></span>
                                <span class="text-sm text-gray-500"><?php echo date('M j, Y g:i A', strtotime($comment['createdAt'])); ?></span>
                            </div>
                            
                            <!-- Comment Vote Buttons -->
                            <?php if (isset($user) && $user): ?>
                            <div class="flex items-center space-x-1" 
                                 x-data="voteComponent('<?php echo $comment['id']; ?>', 'comment')"
                                 x-init="init()">
                                <button @click="vote('up')" 
                                        :class="userVote?.type === 'up' ? 'text-green-600 bg-green-50' : 'text-gray-400'" 
                                        class="p-1 rounded hover:bg-green-50 hover:text-green-600 transition-colors"
                                        :disabled="loading">
                                    <i class="h-4 w-4" data-lucide="thumbs-up"></i>
                                </button>
                                <span x-text="score" class="text-xs font-medium text-gray-700 min-w-4 text-center"></span>
                                <button @click="vote('down')" 
                                        :class="userVote?.type === 'down' ? 'text-red-600 bg-red-50' : 'text-gray-400'" 
                                        class="p-1 rounded hover:bg-red-50 hover:text-red-600 transition-colors"
                                        :disabled="loading">
                                    <i class="h-4 w-4" data-lucide="thumbs-down"></i>
                                </button>
                            </div>
                            <?php endif; ?>
                        </div>
                        
                        <p class="text-gray-700 mb-2"><?php echo nl2br(htmlspecialchars($comment['content'])); ?></p>
                        
                        <div class="flex items-center justify-between text-sm text-gray-500">
                            <!-- Dynamic comment vote count -->
                            <span class="flex items-center" x-data="{ commentVoteCount: <?php echo $comment['_count']['votes'] ?? 0; ?> }" 
                                  x-text="commentVoteCount">
                                <i class="h-3 w-3 mr-1" data-lucide="heart"></i>
                            </span>
                            
                            <?php if (isset($user) && $user && ($user['id'] === $comment['userId'] || in_array($user['role'], ['admin', 'mod']))): ?>
                            <div class="flex space-x-4">
                                <a href="/comments/<?php echo $comment['id']; ?>/edit" class="text-blue-600 hover:text-blue-800 flex items-center">
                                    <i class="h-3 w-3 mr-1" data-lucide="edit"></i>
                                    Edit
                                </a>
                                <form method="POST" action="/comments/<?php echo $comment['id']; ?>/delete" class="inline" onsubmit="return confirm('Are you sure you want to delete this comment?')">
                                    <button type="submit" class="text-red-600 hover:text-red-800 flex items-center">
                                        <i class="h-3 w-3 mr-1" data-lucide="trash-2"></i>
                                        Delete
                                    </button>
                                </form>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </section>
</div>

<script>
// Enhanced Alpine.js component for voting - FIXED VERSION
function voteComponent(targetId, targetType) {
    return {
        targetId: targetId,
        targetType: targetType,
        userVote: null,
        score: 0,
        loading: false,
        
        async init() {
            console.log('Initializing vote component for:', this.targetId, this.targetType);
            await this.loadVoteData();
        },
        
        async loadVoteData() {
            try {
                console.log('Loading vote data...');
                
                // Load user vote
                const voteResponse = await fetch(`/votes/${this.targetId}/${this.targetType}`);
                const voteData = await voteResponse.json();
                console.log('User vote response:', voteData);
                
                if (voteData.success) {
                    this.userVote = voteData.vote;
                }
                
                // Load vote counts
                const countResponse = await fetch(`/votes/counts/${this.targetId}/${this.targetType}`);
                const countData = await countResponse.json();
                console.log('Vote counts response:', countData);
                
                if (countData.success) {
                    this.score = countData.score || 0;
                    // Update the static vote count display
                    this.updateStaticVoteCount(this.score);
                }
            } catch (error) {
                console.error('Error loading vote data:', error);
            }
        },
        
        async vote(type) {
            if (this.loading) return;
            
            this.loading = true;
            console.log('Voting:', type, 'on', this.targetId, this.targetType);
            
            try {
                const formData = new FormData();
                formData.append('targetId', this.targetId);
                formData.append('targetType', this.targetType);
                formData.append('type', type);

                const response = await fetch('/votes', {
                    method: 'POST',
                    body: formData
                });
                
                const result = await response.json();
                console.log('Vote API response:', result);
                
                if (result.success) {
                    // Update UI immediately from response
                    this.userVote = result.vote;
                    this.score = result.score || 0;
                    // Update the static vote count display
                    this.updateStaticVoteCount(this.score);
                } else {
                    console.error('Vote failed:', result.error);
                    if (result.error === 'Please login to vote') {
                        window.location.href = '/login';
                        return;
                    }
                    alert(result.error || 'Failed to vote');
                }
            } catch (error) {
                console.error('Error voting:', error);
                alert('Failed to vote - please try again');
            } finally {
                this.loading = false;
            }
        },
        
        updateStaticVoteCount(newScore) {
            // Find and update any static vote count elements for this target
            const staticCountElements = document.querySelectorAll(`[data-vote-target="${this.targetId}"]`);
            staticCountElements.forEach(el => {
                el.textContent = newScore;
            });
        }
    }
}

// Initialize Lucide icons when page loads
document.addEventListener('DOMContentLoaded', function() {
    lucide.createIcons();
});
</script>