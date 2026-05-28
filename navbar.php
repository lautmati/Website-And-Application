<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$isLoggedIn = isset($_SESSION['user_id']);
$userName = $isLoggedIn ? $_SESSION['user_name'] : '';
?>

<!-- Navigation -->
<nav class="bg-gradient-to-r from-black/70 to-gray-800/50 backdrop-blur-sm sticky top-0 z-50 border-b border-red-600/20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
            <!-- Logo -->
            <div class="flex items-center">
                <a href="/bdg_ultra/" class="flex items-center gap-2 sm:gap-3">
                    <img src="https://bdg100.id/assets/image/logobdg100.png" alt="BDG Ultra 100 Logo" class="h-8 sm:h-10 w-8 sm:w-10 rounded-full object-cover">
                    <span class="text-sm sm:text-xl font-bold text-white"></span>
                </a>
            </div>

            <!-- Menu -->
            <div class="hidden md:flex items-center space-x-8">
                <a href="/bdg_ultra/" class="text-white hover:text-red-300 transition text-sm">Home</a>
                <a href="/bdg_ultra/pages/categories.php" class="text-white hover:text-red-300 transition text-sm">Categories</a>
                <a href="/bdg_ultra/pages/entry-list.php" class="text-white hover:text-red-300 transition text-sm">Entry List</a>
                <a href="/bdg_ultra/pages/rules.php" class="text-white hover:text-red-300 transition text-sm">Rules</a>
                <a href="/bdg_ultra/pages/contact.php" class="text-white hover:text-red-300 transition text-sm">Contact</a>
            </div>

            <!-- Auth Section -->
            <div class="flex items-center gap-2 sm:gap-4">
                <?php if ($isLoggedIn): ?>
                    <div class="hidden sm:flex items-center gap-4">
                        <span class="text-white text-sm">Welcome, <?php echo htmlspecialchars(substr($userName, 0, 20)); ?></span>
                        <a href="/bdg_ultra/dashboard/my-registrations.php" class="bg-gradient-to-r from-red-600 to-red-700 text-white px-3 sm:px-4 py-1.5 sm:py-2 rounded-lg hover:from-red-500 hover:to-red-600 transition text-xs sm:text-sm font-semibold">Dashboard</a>
                        <a href="/bdg_ultra/auth/logout.php" class="text-white hover:text-red-300 transition text-xs sm:text-sm">Logout</a>
                    </div>
                    <div class="flex sm:hidden gap-2">
                        <a href="/bdg_ultra/dashboard/my-registrations.php" class="text-white hover:text-red-300 transition"><i class="fas fa-user"></i></a>
                        <a href="/bdg_ultra/auth/logout.php" class="text-white hover:text-red-300 transition"><i class="fas fa-sign-out-alt"></i></a>
                    </div>
                <?php else: ?>
                    <a href="/bdg_ultra/auth/login.php" class="text-white hover:text-red-300 transition text-xs sm:text-sm">Login</a>
                    <a href="/bdg_ultra/auth/register.php" class="bg-gradient-to-r from-red-600 to-red-700 text-white px-3 sm:px-4 py-1.5 sm:py-2 rounded-lg hover:from-red-500 hover:to-red-600 transition text-xs sm:text-sm font-semibold">Register</a>
                <?php endif; ?>
            </div>

            <!-- Mobile menu button -->
            <div class="md:hidden ml-2">
                <button id="mobile-menu-btn" onclick="document.getElementById('mobile-menu').classList.toggle('hidden')" class="text-white hover:text-red-300 transition">
                    <i class="fas fa-bars text-lg"></i>
                </button>
            </div>
        </div>

        <!-- Mobile Menu Dropdown -->
        <div id="mobile-menu" class="hidden md:hidden border-t border-red-600/20 pb-4">
            <div class="flex flex-col space-y-1 pt-3 px-2">
                <a href="/bdg_ultra/" class="text-white hover:bg-red-600/20 hover:text-red-300 transition px-4 py-2 rounded-lg text-sm">Home</a>
                <a href="/bdg_ultra/pages/categories.php" class="text-white hover:bg-red-600/20 hover:text-red-300 transition px-4 py-2 rounded-lg text-sm">Categories</a>
                <a href="/bdg_ultra/pages/entry-list.php" class="text-white hover:bg-red-600/20 hover:text-red-300 transition px-4 py-2 rounded-lg text-sm">Entry List</a>
                <a href="/bdg_ultra/pages/rules.php" class="text-white hover:bg-red-600/20 hover:text-red-300 transition px-4 py-2 rounded-lg text-sm">Rules</a>
                <a href="/bdg_ultra/pages/contact.php" class="text-white hover:bg-red-600/20 hover:text-red-300 transition px-4 py-2 rounded-lg text-sm">Contact</a>
                <?php if ($isLoggedIn): ?>
                    <div class="border-t border-red-600/20 mt-2 pt-2">
                        <span class="text-gray-400 text-xs px-4">Welcome, <?php echo htmlspecialchars(substr($userName, 0, 20)); ?></span>
                        <a href="/bdg_ultra/dashboard/my-registrations.php" class="text-white hover:bg-red-600/20 hover:text-red-300 transition px-4 py-2 rounded-lg text-sm block mt-1">Dashboard</a>
                        <a href="/bdg_ultra/auth/logout.php" class="text-white hover:bg-red-600/20 hover:text-red-300 transition px-4 py-2 rounded-lg text-sm block">Logout</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>
