<?php
// views/home/index.php
// ob_start();
?>
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Hero Section -->
    <div class="text-center py-16">
        <h1 class="text-4xl font-bold text-gray-900 sm:text-5xl md:text-6xl">
            Welcome to 
            <span class="text-blue-600"><?php echo $config['name'] ?? 'Our Blog'; ?></span>
        </h1>
        <p class="mt-3 max-w-md mx-auto text-base text-gray-500 sm:text-lg md:mt-5 md:text-xl md:max-w-3xl">
            A modern blog platform built with PHP, Alpine.js, HTMX, and TailwindCSS.
        </p>
        
        <?php if (!isset($user) || !$user): ?>
        <div class="mt-5 max-w-md mx-auto sm:flex sm:justify-center md:mt-8">
            <div class="rounded-md shadow">
                <a href="/register" class="w-full flex items-center justify-center px-8 py-3 border border-transparent text-base font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 md:py-4 md:text-lg md:px-10 transition-colors">
                    Get Started
                </a>
            </div>
            <div class="mt-3 rounded-md shadow sm:mt-0 sm:ml-3">
                <a href="/login" class="w-full flex items-center justify-center px-8 py-3 border border-transparent text-base font-medium rounded-md text-blue-600 bg-white hover:bg-gray-50 md:py-4 md:text-lg md:px-10 transition-colors">
                    Sign In
                </a>
            </div>
        </div>
        <?php else: ?>
        <div class="mt-5 max-w-md mx-auto">
            <p class="text-lg text-gray-600">
                Welcome back, <span class="font-semibold text-blue-600"><?php echo htmlspecialchars($user['username']); ?></span>!
            </p>
        </div>
        <?php endif; ?>
    </div>

    <!-- Features Grid -->
    <div class="mt-16">
        <div class="grid grid-cols-1 gap-8 sm:grid-cols-2 lg:grid-cols-3">
            <!-- Feature 1 -->
            <div class="pt-6">
                <div class="flow-root bg-white rounded-lg px-6 pb-8">
                    <div class="-mt-6">
                        <div class="inline-flex items-center justify-center p-3 bg-blue-500 rounded-md shadow-lg">
                            <i class="h-6 w-6 text-white" data-lucide="edit-3"></i>
                        </div>
                        <h3 class="mt-8 text-lg font-medium text-gray-900 tracking-tight">Write Beautiful Posts</h3>
                        <p class="mt-5 text-base text-gray-500">
                            Create and share your thoughts with our rich text editor and markdown support.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Feature 2 -->
            <div class="pt-6">
                <div class="flow-root bg-white rounded-lg px-6 pb-8">
                    <div class="-mt-6">
                        <div class="inline-flex items-center justify-center p-3 bg-green-500 rounded-md shadow-lg">
                            <i class="h-6 w-6 text-white" data-lucide="users"></i>
                        </div>
                        <h3 class="mt-8 text-lg font-medium text-gray-900 tracking-tight">Engage with Community</h3>
                        <p class="mt-5 text-base text-gray-500">
                            Comment, vote, and interact with other writers and readers in the community.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Feature 3 -->
            <div class="pt-6">
                <div class="flow-root bg-white rounded-lg px-6 pb-8">
                    <div class="-mt-6">
                        <div class="inline-flex items-center justify-center p-3 bg-purple-500 rounded-md shadow-lg">
                            <i class="h-6 w-6 text-white" data-lucide="zap"></i>
                        </div>
                        <h3 class="mt-8 text-lg font-medium text-gray-900 tracking-tight">Modern Technology</h3>
                        <p class="mt-5 text-base text-gray-500">
                            Built with the latest web technologies for a fast and responsive experience.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php
// $content = ob_get_clean();
?>