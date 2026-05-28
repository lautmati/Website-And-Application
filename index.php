<?php
session_start();
require_once 'config/database.php';

$isLoggedIn = isset($_SESSION['user_id']);

// Get race categories
$categories_query = "SELECT * FROM race_categories ORDER BY name ASC";
$categories_result = $conn->query($categories_query);
$categories = [];
while ($row = $categories_result->fetch_assoc()) {
    $categories[] = $row;
}
?>
<?php include 'includes/header.php'; ?>

<body class="bg-black">
    <?php include 'includes/navbar.php'; ?>

    <!-- Hero Section -->
    <section class="hero py-20 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- YouTube Video Embed -->
            <div class="video-container mb-12">
                <iframe src="https://www.youtube.com/embed/sbIHHnPViKo?autoplay=0&rel=0&controls=1" allowfullscreen="" loading="lazy"></iframe>
            </div>

            <!-- Text Content -->
            <div class="text-center">
                <h1 class="text-5xl md:text-6xl font-bold mb-6">BANDUNG ULTRA 100</h1>
                <p class="text-xl md:text-2xl mb-8">The Biggest Ultra Trail Running Race in the Region</p>
                <p class="text-lg mb-12">Experience the breathtaking natural beauty of the northern Bandung mountains</p>
            
            <!-- Countdown -->
            <div class="grid grid-cols-4 gap-4 max-w-md mx-auto mb-8">
                <div class="bg-red-700 rounded-lg p-4">
                    <div class="text-3xl font-bold" id="days">113</div>
                    <div class="text-sm">DAYS</div>
                </div>
                <div class="bg-red-700 rounded-lg p-4">
                    <div class="text-3xl font-bold" id="hours">00</div>
                    <div class="text-sm">HOURS</div>
                </div>
                <div class="bg-red-700 rounded-lg p-4">
                    <div class="text-3xl font-bold" id="minutes">54</div>
                    <div class="text-sm">MINUTES</div>
                </div>
                <div class="bg-red-700 rounded-lg p-4">
                    <div class="text-3xl font-bold" id="seconds">58</div>
                    <div class="text-sm">SECONDS</div>
                </div>
            </div>

            <!-- Event Info -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mt-12">
                <div class="bg-red-700 bg-opacity-50 rounded-lg p-6">
                    <i class="fas fa-calendar text-4xl mb-4"></i>
                    <h3 class="text-xl font-bold mb-2">RACE DAY</h3>
                    <p class="text-lg">28 - 30 August 2026</p>
                </div>
                <div class="bg-red-700 bg-opacity-50 rounded-lg p-6">
                    <i class="fas fa-map-marker-alt text-4xl mb-4"></i>
                    <h3 class="text-xl font-bold mb-2">LOCATION</h3>
                    <p class="text-lg">Bandung, Jawa Barat, Indonesia</p>
                </div>
                <div class="bg-red-700 bg-opacity-50 rounded-lg p-6">
                    <i class="fas fa-mountain text-4xl mb-4"></i>
                    <h3 class="text-xl font-bold mb-2">ORGANIZED BY</h3>
                    <p class="text-lg">BDG Explorer</p>
                </div>
            </div>

            <?php if (!$isLoggedIn): ?>
            <a href="/bdg_ultra/auth/register.php" class="inline-block mt-12 bg-yellow-500 text-gray-900 px-8 py-4 rounded-lg text-lg font-bold hover:bg-yellow-600 transition">
                REGISTER NOW
            </a>
            <?php else: ?>
            <a href="/bdg_ultra/dashboard/register-race.php" class="inline-block mt-12 bg-yellow-500 text-gray-900 px-8 py-4 rounded-lg text-lg font-bold hover:bg-yellow-600 transition">
                REGISTER RACE
            </a>
            <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Event Overview Section -->
    <section class="py-20 bg-gradient-to-b from-gray-900 to-gray-700">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <div class="flex items-center justify-center gap-4 mb-4">
                    <div class="h-1 w-12 bg-gradient-to-r from-red-600 to-transparent"></div>
                    <h2 class="text-5xl font-black text-red-600">EVENT OVERVIEW</h2>
                    <div class="h-1 w-12 bg-gradient-to-l from-red-600 to-transparent"></div>
                </div>
                <p class="text-xl text-gray-300 mt-4">Experience the breathtaking natural beauty of the northern Bandung mountains</p>
            </div>

            <!-- Event Overview Images -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <!-- Image 1 -->
                <div class="group relative overflow-hidden rounded-xl shadow-2xl">
                    <div class="relative w-full aspect-video bg-gray-800 overflow-hidden">
                        <img src="https://bdg100.id/assets/image/IMG_1093.JPG" alt="BDG Ultra 100 Runner" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                        
                        <!-- Overlay -->
                        <div class="absolute inset-0 bg-black/40 group-hover:bg-black/30 transition duration-300"></div>
                    </div>
                </div>

                <!-- Image 2 -->
                <div class="group relative overflow-hidden rounded-xl shadow-2xl">
                    <div class="relative w-full aspect-video bg-gray-800 overflow-hidden">
                        <img src="https://bdg100.id/assets/image/DSCF5373.JPG" alt="BDG Ultra 100 Event" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                        
                        <div class="absolute inset-0 bg-black/40 group-hover:bg-black/30 transition duration-300"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Race Categories Section -->
    <section class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-5xl font-bold mb-6 text-gray-900">Choose Your Categories</h2>
                <p class="text-xl text-gray-600">From emerging trail runners to seasoned ultrarunners, every category offers a distinct profile suited to different abilities.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <?php foreach ($categories as $category): ?>
                <div class="category-card bg-white rounded-lg shadow-lg overflow-hidden">
                    <div class="p-8">
                        <h3 class="text-3xl font-bold text-red-700 mb-2"><?php echo htmlspecialchars($category['distance']); ?></h3>
                        <h4 class="text-lg font-semibold text-gray-900 mb-4"><?php echo htmlspecialchars(str_replace(' - ', ' - ', str_replace('KM', 'KM', $category['name']))); ?></h4>
                        
                        <p class="text-gray-600 mb-6"><?php echo htmlspecialchars($category['description']); ?></p>

                        <div class="space-y-3 mb-6 text-sm text-gray-700">
                            <div class="flex justify-between">
                                <span><i class="fas fa-clock mr-2"></i>Start Time</span>
                                <span class="font-semibold"><?php echo htmlspecialchars($category['start_time']); ?> WIB</span>
                            </div>
                            <div class="flex justify-between">
                                <span><i class="fas fa-hourglass-end mr-2"></i>Duration</span>
                                <span class="font-semibold"><?php echo htmlspecialchars($category['duration']); ?></span>
                            </div>
                            <div class="flex justify-between">
                                <span><i class="fas fa-mountain mr-2"></i>Elevation</span>
                                <span class="font-semibold"><?php echo htmlspecialchars($category['elevation_gain']); ?></span>
                            </div>
                        </div>

                        <div class="flex justify-between items-center">
                            <span class="text-2xl font-bold text-blue-600">Rp <?php echo number_format($category['price'], 0, ',', '.'); ?></span>
                            <span class="text-sm text-gray-500">Quota: <?php echo $category['quota']; ?></span>
                        </div>

                        <a href="/bdg_ultra/pages/category-detail.php?id=<?php echo $category['id']; ?>" class="block mt-6 text-center bg-gradient-to-r from-red-600 to-gray-900 text-white py-3 rounded-lg hover:from-red-700 hover:to-black transition font-semibold">
                            View Details
                        </a>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-20 bg-gradient-to-r from-red-700 to-gray-900 text-white">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-4xl font-bold mb-6">Ready to Challenge Yourself?</h2>
            <p class="text-xl mb-8">Join hundreds of trail runners from around the world for an unforgettable mountain experience</p>
            
            <?php if (!$isLoggedIn): ?>
            <a href="/bdg_ultra/auth/register.php" class="inline-block bg-yellow-500 text-gray-900 px-8 py-4 rounded-lg text-lg font-bold hover:bg-yellow-600 transition">
                Create Account & Register
            </a>
            <?php else: ?>
            <a href="/bdg_ultra/dashboard/register-race.php" class="inline-block bg-yellow-500 text-gray-900 px-8 py-4 rounded-lg text-lg font-bold hover:bg-yellow-600 transition">
                Register for a Race
            </a>
            <?php endif; ?>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-8">
                <div>
                    <h4 class="text-xl font-bold mb-4">BDG Ultra 100</h4>
                    <p class="text-gray-400">The biggest ultra trail running race in the region</p>
                </div>
                <div>
                    <h4 class="text-lg font-bold mb-4">Quick Links</h4>
                    <ul class="space-y-2 text-gray-400">
                        <li><a href="/bdg_ultra/" class="hover:text-white transition">Home</a></li>
                        <li><a href="/bdg_ultra/pages/rules.php" class="hover:text-white transition">Rules & Regulations</a></li>
                        <li><a href="/bdg_ultra/pages/contact.php" class="hover:text-white transition">Contact</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-lg font-bold mb-4">Contact</h4>
                    <p class="text-gray-400 mb-2"><i class="fas fa-envelope mr-2"></i>bdgexplorer.contact@gmail.com</p>
                    <p class="text-gray-400"><i class="fas fa-phone mr-2"></i>+62 812-3456-7890</p>
                </div>
                <div>
                    <h4 class="text-lg font-bold mb-4">Follow Us</h4>
                    <div class="flex space-x-4">
                        <a href="#" class="text-gray-400 hover:text-white transition"><i class="fab fa-instagram text-2xl"></i></a>
                        <a href="#" class="text-gray-400 hover:text-white transition"><i class="fab fa-youtube text-2xl"></i></a>
                        <a href="#" class="text-gray-400 hover:text-white transition"><i class="fab fa-tiktok text-2xl"></i></a>
                    </div>
                </div>
            </div>

            <div class="border-t border-gray-800 pt-8 text-center text-gray-400">
                <p>&copy; 2026 BDG Ultra 100. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script>
        // Countdown Timer
        function updateCountdown() {
            const raceDate = new Date('2026-08-28').getTime();
            const now = new Date().getTime();
            const distance = raceDate - now;

            const days = Math.floor(distance / (1000 * 60 * 60 * 24));
            const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
            const seconds = Math.floor((distance % (1000 * 60)) / 1000);

            document.getElementById('days').textContent = days;
            document.getElementById('hours').textContent = String(hours).padStart(2, '0');
            document.getElementById('minutes').textContent = String(minutes).padStart(2, '0');
            document.getElementById('seconds').textContent = String(seconds).padStart(2, '0');

            setTimeout(updateCountdown, 1000);
        }

        updateCountdown();
    </script>
</body>
</html>
