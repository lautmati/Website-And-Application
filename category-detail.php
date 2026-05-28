<?php
session_start();
require_once '../config/database.php';

$category_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Get category details
$query = "SELECT * FROM race_categories WHERE id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $category_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    header('Location: /bdg_ultra/');
    exit();
}

$category = $result->fetch_assoc();
$isLoggedIn = isset($_SESSION['user_id']);
?>
<?php include '../includes/header.php'; ?>

<body>
    <?php include '../includes/navbar.php'; ?>

    <div class="min-h-screen bg-gray-50 py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-4xl mx-auto">
            <!-- Breadcrumb -->
            <div class="mb-6">
                <a href="/bdg_ultra/" class="text-blue-600 hover:text-blue-800">Home</a>
                <span class="mx-2 text-gray-500">/</span>
                <a href="/bdg_ultra/pages/categories.php" class="text-blue-600 hover:text-blue-800">Categories</a>
                <span class="mx-2 text-gray-500">/</span>
                <span class="text-gray-900"><?php echo htmlspecialchars($category['name']); ?></span>
            </div>

            <div class="bg-white rounded-lg shadow-lg overflow-hidden">
                <!-- Header -->
                <div class="bg-gradient-to-r from-blue-600 to-blue-800 text-white p-8">
                    <h1 class="text-4xl font-bold mb-2"><?php echo htmlspecialchars($category['name']); ?></h1>
                    <p class="text-xl text-blue-100"><?php echo htmlspecialchars($category['description']); ?></p>
                </div>

                <!-- Content -->
                <div class="p-8">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
                        <!-- Left Column -->
                        <div>
                            <h2 class="text-2xl font-bold text-gray-900 mb-6">Details</h2>

                            <div class="space-y-6">
                                <div class="border-b pb-4">
                                    <h3 class="text-gray-600 text-sm font-semibold mb-2 uppercase">Distance</h3>
                                    <p class="text-3xl font-bold text-blue-600"><?php echo htmlspecialchars($category['distance']); ?></p>
                                </div>

                                <div class="border-b pb-4">
                                    <h3 class="text-gray-600 text-sm font-semibold mb-2 uppercase">Start Time</h3>
                                    <p class="text-2xl font-bold text-gray-900"><?php echo htmlspecialchars($category['start_time']); ?> WIB</p>
                                </div>

                                <div class="border-b pb-4">
                                    <h3 class="text-gray-600 text-sm font-semibold mb-2 uppercase">Duration</h3>
                                    <p class="text-2xl font-bold text-gray-900"><?php echo htmlspecialchars($category['duration']); ?></p>
                                </div>

                                <div class="border-b pb-4">
                                    <h3 class="text-gray-600 text-sm font-semibold mb-2 uppercase">Elevation Gain</h3>
                                    <p class="text-2xl font-bold text-gray-900"><?php echo htmlspecialchars($category['elevation_gain']); ?></p>
                                </div>

                                <div>
                                    <h3 class="text-gray-600 text-sm font-semibold mb-2 uppercase">Registration Fee</h3>
                                    <p class="text-3xl font-bold text-blue-600">Rp <?php echo number_format($category['price'], 0, ',', '.'); ?></p>
                                </div>
                            </div>
                        </div>

                        <!-- Right Column -->
                        <div>
                            <h2 class="text-2xl font-bold text-gray-900 mb-6">Quota & Registration</h2>

                            <div class="bg-gray-50 rounded-lg p-6 mb-6">
                                <div class="text-center mb-6">
                                    <h3 class="text-gray-600 text-sm font-semibold mb-2 uppercase">Available Slots</h3>
                                    <p class="text-5xl font-bold text-green-600"><?php echo ($category['quota'] - $category['registered_count']); ?></p>
                                    <p class="text-gray-600 mt-2">of <?php echo $category['quota']; ?> total slots</p>
                                </div>

                                <!-- Progress bar -->
                                <div class="w-full bg-gray-200 rounded-full h-4">
                                    <div class="bg-blue-600 h-4 rounded-full" style="width: <?php echo ($category['registered_count'] / $category['quota']) * 100; ?>%"></div>
                                </div>
                                <p class="text-gray-600 text-sm mt-2 text-center"><?php echo $category['registered_count']; ?> registered</p>
                            </div>

                            <?php if ($isLoggedIn): ?>
                            <a href="/bdg_ultra/dashboard/register-race.php" class="block w-full text-center bg-blue-600 text-white py-4 rounded-lg font-bold hover:bg-blue-700 transition">
                                Register for This Race
                            </a>
                            <?php else: ?>
                            <a href="/bdg_ultra/auth/login.php" class="block w-full text-center bg-blue-600 text-white py-4 rounded-lg font-bold hover:bg-blue-700 transition">
                                Login to Register
                            </a>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Description -->
                    <div class="mt-12 border-t pt-8">
                        <h2 class="text-2xl font-bold text-gray-900 mb-4">About This Category</h2>
                        <p class="text-gray-700 text-lg leading-relaxed">
                            <?php echo htmlspecialchars($category['description']); ?>
                        </p>
                        <p class="text-gray-700 text-lg leading-relaxed mt-4">
                            This challenging race will take you through the beautiful trails of Bandung's northern mountains. 
                            Experience the natural beauty and test your endurance on one of the region's most demanding ultra trail races.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include '../includes/footer.php'; ?>
</body>
</html>
