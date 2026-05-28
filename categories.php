<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once '../config/database.php';

$isLoggedIn = isset($_SESSION['user_id']);

// Get all categories
$query = "SELECT * FROM race_categories ORDER BY name ASC";
$result = $conn->query($query);
$categories = [];
while ($row = $result->fetch_assoc()) {
    $categories[] = $row;
}
?>
<?php include '../includes/header.php'; ?>

<body>
    <?php include '../includes/navbar.php'; ?>

    <!-- Header Section -->
    <section class="bg-gray-900 text-white py-16 border-b-4 border-red-600 mt-2">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center gap-4 mb-4">
                <div class="h-12 w-1 bg-gradient-to-b from-red-600 to-red-700 rounded-full"></div>
                <h1 class="text-5xl font-black text-red-600">All Race Categories</h1>
            </div>
            <p class="text-lg text-gray-300 ml-4 border-l-2 border-red-500 pl-4">Choose the perfect distance for your mountain adventure</p>
        </div>
    </section>

    <!-- Categories Grid -->
    <section class="py-12 bg-gray-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <?php foreach ($categories as $index => $category): ?>
                <div class="relative h-96 rounded-lg overflow-hidden shadow-lg hover:shadow-2xl transition group cursor-pointer">
                    <!-- Background Image -->
                    <div class="absolute inset-0 bg-cover bg-center group-hover:scale-105 transition duration-300" style="background-image: url('<?php echo htmlspecialchars($category['image_url']); ?>');"></div>
                    
                    <!-- Dark Overlay -->
                    <div class="absolute inset-0 bg-black bg-opacity-40 group-hover:bg-opacity-50 transition"></div>
                    
                    <!-- Content Container -->
                    <div class="relative h-full flex flex-col justify-between p-6">
                        <!-- Top Section -->
                        <div class="flex justify-between items-start">
                            <!-- Category Number Badge -->
                            <div class="bg-gray-900 bg-opacity-70 rounded px-3 py-1 backdrop-blur-sm">
                                <span class="text-white font-bold text-sm"><?php echo $index + 1; ?></span>
                            </div>
                            
                            <!-- Category Title Badge -->
                            <div class="bg-red-600 bg-opacity-80 rounded px-3 py-1 backdrop-blur-sm max-w-xs">
                                <span class="text-white font-bold text-xs text-right block"><?php echo htmlspecialchars(str_replace(' - ', '<br>', $category['name'])); ?></span>
                            </div>
                        </div>
                        
                        <!-- Center - Distance -->
                        <div class="text-center">
                            <div class="text-6xl font-black text-white drop-shadow-lg">
                                <?php 
                                    $parts = explode(' ', $category['distance']);
                                    echo $parts[0];
                                ?>
                            </div>
                            <div class="text-2xl font-bold text-white drop-shadow-lg">KM</div>
                        </div>
                        
                        <!-- Bottom Section - Details -->
                        <div class="bg-gray-900 bg-opacity-60 rounded-lg p-4 backdrop-blur-sm">
                            <div class="grid grid-cols-3 gap-2 text-center mb-3">
                                <div class="text-xs text-gray-200">
                                    <div class="font-bold text-sm text-white"><?php echo htmlspecialchars($category['start_time']); ?> WIB</div>
                                    <div class="text-xs">Start Time</div>
                                </div>
                                <div class="text-xs text-gray-200">
                                    <div class="font-bold text-sm text-white"><?php echo htmlspecialchars($category['duration']); ?></div>
                                    <div class="text-xs">Duration</div>
                                </div>
                                <div class="text-xs text-gray-200">
                                    <div class="font-bold text-sm text-white"><?php echo htmlspecialchars($category['elevation_gain']); ?></div>
                                    <div class="text-xs">Elevation</div>
                                </div>
                            </div>
                            
                            <a href="category-detail.php?id=<?php echo $category['id']; ?>" class="block w-full text-center bg-red-600 hover:bg-red-700 text-white py-2 rounded font-bold text-sm transition">
                                DETAIL CATEGORY →
                            </a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <?php include '../includes/footer.php'; ?>
</body>
</html>
