<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $config['name'] ?? 'Blog'; ?></title>
    
    <!-- TailwindCSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- AlpineJS -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    <!-- HTMX -->
    <script src="https://unpkg.com/htmx.org@1.9.10"></script>
    
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.js"></script>
    
    <style>
        [x-cloak] { display: none !important; }
        .fade-in { animation: fadeIn 0.3s ease-in; }
        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
    </style>
</head>
<body class="h-full bg-gray-50" x-data="{ mobileMenuOpen: false }">
    <!-- Navigation -->
    <nav class="bg-white shadow-sm border-b">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <!-- Logo -->
                <div class="flex items-center">
                    <a href="/" class="text-xl font-bold text-gray-900 hover:text-blue-600 transition-colors">
                        <?php echo $config['name'] ?? 'Blog'; ?>
                    </a>
                </div>

                <!-- Desktop Menu -->
                <!-- In desktop menu -->
                <div class="hidden md:flex items-center space-x-8">
                    <a href="/" class="text-gray-700 hover:text-blue-600 transition-colors">Home</a>
                    <a href="/posts" class="text-gray-700 hover:text-blue-600 transition-colors">Posts</a>
                    <a href="/categories" class="text-gray-700 hover:text-blue-600 transition-colors">Categories</a>
                    <a href="/tags" class="text-gray-700 hover:text-blue-600 transition-colors">Tags</a>
                    
                    <?php if (isset($user) && $user): ?>
                        <a href="/profile" class="text-gray-700 hover:text-blue-600 transition-colors">Profile</a>
                        <a href="/logout" class="text-gray-700 hover:text-red-600 transition-colors">Logout</a>
                        <span class="text-sm text-gray-500">Welcome, <?php echo htmlspecialchars($user['username']); ?></span>
                    <?php else: ?>
                        <a href="/login" class="text-gray-700 hover:text-blue-600 transition-colors">Login</a>
                        <a href="/register" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors">Sign Up</a>
                    <?php endif; ?>
                </div>

                <!-- Mobile menu button -->
                <div class="md:hidden">
                    <button @click="mobileMenuOpen = !mobileMenuOpen" class="p-2 rounded-md text-gray-700">
                        <i data-lucide="menu"></i>
                    </button>
                </div>
            </div>

            <!-- Mobile Menu -->
            <div x-show="mobileMenuOpen" x-cloak class="md:hidden border-t py-4 space-y-2">
                <a href="/" class="block text-gray-700 hover:text-blue-600 transition-colors">Home</a>
                <a href="/posts" class="block text-gray-700 hover:text-blue-600 transition-colors">Posts</a>
                <a href="/categories" class="block text-gray-700 hover:text-blue-600 transition-colors">Categories</a>
                <a href="/tags" class="block text-gray-700 hover:text-blue-600 transition-colors">Tags</a>
                
                <?php if (isset($user) && $user): ?>
                    <a href="/profile" class="block text-gray-700 hover:text-blue-600 transition-colors">Profile</a>
                    <a href="/logout" class="block text-gray-700 hover:text-red-600 transition-colors">Logout</a>
                <?php else: ?>
                    <a href="/login" class="block text-gray-700 hover:text-blue-600 transition-colors">Login</a>
                    <a href="/register" class="block text-gray-700 hover:text-blue-600 transition-colors">Sign Up</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="flex-1">
        <?php echo $content; ?>
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t mt-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <div class="text-center text-gray-600">
                <p>&copy; <?php echo date('Y'); ?> <?php echo $config['name'] ?? 'Blog'; ?>. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script>
        // Initialize Lucide icons
        lucide.createIcons();
        
        // Auto-hide flash messages
        document.addEventListener('DOMContentLoaded', function() {
            const flashMessages = document.querySelectorAll('.flash-message');
            flashMessages.forEach(message => {
                setTimeout(() => {
                    message.style.opacity = '0';
                    setTimeout(() => message.remove(), 300);
                }, 5000);
            });
        });
    </script>
</body>
</html>