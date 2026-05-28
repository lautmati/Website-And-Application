<?php
session_start();
require_once '../config/database.php';

// Check if admin is logged in
if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    header('Location: login.php');
    exit();
}

$admin_name = $_SESSION['user_name'] ?? 'Admin';
$admin_email = $_SESSION['user_email'] ?? '';

// Get statistics
$users_query = "SELECT COUNT(*) as total FROM users WHERE role = 'user'";
$users_result = $conn->query($users_query);
$users_count = $users_result->fetch_assoc()['total'];

$categories_list = ['13k', '27k', '42k', '70k', '100k', '161k'];
$total_registrations = 0;
$total_confirmed = 0;
$category_stats = [];

foreach ($categories_list as $cat) {
    $query = "SELECT COUNT(*) as count, SUM(IF(status='confirmed', 1, 0)) as confirmed FROM race_" . $cat;
    $result = $conn->query($query);
    $row = $result->fetch_assoc();
    $count = $row['count'] ?? 0;
    $confirmed = $row['confirmed'] ?? 0;
    $total_registrations += $count;
    $total_confirmed += $confirmed;
    $category_stats[$cat] = ['total' => $count, 'confirmed' => $confirmed];
}

// Get race categories info
$categories_query = "SELECT * FROM race_categories ORDER BY name ASC";
$categories_result = $conn->query($categories_query);
$categories = [];
while ($row = $categories_result->fetch_assoc()) {
    $categories[] = $row;
}
?>
<?php include '../includes/header.php'; ?>

<body>
    <?php include 'navbar.php'; ?>

    <div class="min-h-screen bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="mb-8">
                <h1 class="text-4xl font-bold text-gray-900">Admin Dashboard</h1>
                <p class="text-gray-600 mt-2">Statistics and management of BDG Ultra 100</p>
            </div>

            <!-- Management Section -->
            <div class="mb-8">
                <h2 class="text-2xl font-bold text-gray-900 mb-4">Management</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <a href="manage-registrations.php" class="flex items-center gap-4 bg-red-600 hover:bg-red-700 text-white p-6 rounded-lg shadow-lg transition font-bold text-lg">
                        <i class="fas fa-clipboard-list text-3xl"></i>
                        <div>
                            <div>Kelola Registrasi Peserta</div>
                            <div class="text-sm font-normal text-red-100">Update status & Entry List</div>
                        </div>
                        <i class="fas fa-arrow-right ml-auto"></i>
                    </a>
                </div>
            </div>

            <!-- Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                <div class="bg-white rounded-lg shadow-md p-6">
                    <div class="text-blue-600 text-4xl mb-4"><i class="fas fa-users"></i></div>
                    <h3 class="text-gray-600 text-sm font-semibold mb-1">Total Users</h3>
                    <p class="text-3xl font-bold text-gray-900"><?php echo $users_count; ?></p>
                </div>

                <div class="bg-white rounded-lg shadow-md p-6">
                    <div class="text-green-600 text-4xl mb-4"><i class="fas fa-registered"></i></div>
                    <h3 class="text-gray-600 text-sm font-semibold mb-1">Total Registrations</h3>
                    <p class="text-3xl font-bold text-gray-900"><?php echo $total_registrations; ?></p>
                </div>

                <div class="bg-white rounded-lg shadow-md p-6">
                    <div class="text-orange-600 text-4xl mb-4"><i class="fas fa-list"></i></div>
                    <h3 class="text-gray-600 text-sm font-semibold mb-1">Categories</h3>
                    <p class="text-3xl font-bold text-gray-900"><?php echo count($categories); ?></p>
                </div>

                <div class="bg-white rounded-lg shadow-md p-6">
                    <div class="text-purple-600 text-4xl mb-4"><i class="fas fa-chart-pie"></i></div>
                    <h3 class="text-gray-600 text-sm font-semibold mb-1">Avg Registration</h3>
                    <p class="text-3xl font-bold text-gray-900"><?php echo round($total_registrations / count($categories)); ?></p>
                </div>
            </div>

            <!-- Categories Table -->
            <div class="bg-white rounded-lg shadow-lg overflow-hidden mb-8">
                <div class="px-8 py-6 bg-blue-600 text-white">
                    <h2 class="text-2xl font-bold">Category Statistics</h2>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-100 border-b border-gray-200">
                            <tr>
                                <th class="px-6 py-4 text-left text-gray-900 font-semibold">Category</th>
                                <th class="px-6 py-4 text-left text-gray-900 font-semibold">Distance</th>
                                <th class="px-6 py-4 text-left text-gray-900 font-semibold">Price</th>
                                <th class="px-6 py-4 text-left text-gray-900 font-semibold">Registered</th>
                                <th class="px-6 py-4 text-left text-gray-900 font-semibold">Quota</th>
                                <th class="px-6 py-4 text-left text-gray-900 font-semibold">Progress</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($categories as $category): 
                                $percentage = ($category['registered_count'] / $category['quota']) * 100;
                            ?>
                            <tr class="border-b border-gray-200 hover:bg-gray-50 transition">
                                <td class="px-6 py-4 font-bold text-gray-900"><?php echo htmlspecialchars($category['name']); ?></td>
                                <td class="px-6 py-4 text-gray-600"><?php echo htmlspecialchars($category['distance']); ?></td>
                                <td class="px-6 py-4 text-gray-600">Rp <?php echo number_format($category['price'], 0, ',', '.'); ?></td>
                                <td class="px-6 py-4">
                                    <span class="font-bold text-blue-600"><?php echo $category['registered_count']; ?></span>
                                </td>
                                <td class="px-6 py-4 text-gray-600"><?php echo $category['quota']; ?></td>
                                <td class="px-6 py-4">
                                    <div class="w-full bg-gray-200 rounded-full h-2">
                                        <div class="bg-blue-600 h-2 rounded-full" style="width: <?php echo $percentage; ?>%"></div>
                                    </div>
                                    <span class="text-xs text-gray-600"><?php echo round($percentage); ?>%</span>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Export Data -->
            <div class="bg-white rounded-lg shadow-lg p-8">
                <h2 class="text-2xl font-bold text-gray-900 mb-4">Export Data</h2>
                <p class="text-gray-600 mb-6">Download registration data for analysis</p>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <a href="export-users.php" class="flex items-center justify-center bg-green-600 text-white py-4 rounded-lg hover:bg-green-700 transition font-bold">
                        <i class="fas fa-download mr-2"></i> Export Users
                    </a>
                    <a href="export-registrations.php" class="flex items-center justify-center bg-blue-600 text-white py-4 rounded-lg hover:bg-blue-700 transition font-bold">
                        <i class="fas fa-download mr-2"></i> Export All Registrations
                    </a>
                    <a href="export-categories.php" class="flex items-center justify-center bg-orange-600 text-white py-4 rounded-lg hover:bg-orange-700 transition font-bold">
                        <i class="fas fa-download mr-2"></i> Export Categories
                    </a>
                </div>
            </div>
        </div>
    </div>

    <?php include '../includes/footer.php'; ?>
</body>
</html>
