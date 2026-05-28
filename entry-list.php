<?php
session_start();
include('../config/database.php');
include('../config/helpers.php');

// Get selected category from URL parameter
$selectedCategory = isset($_GET['category']) ? sanitizeInput($_GET['category']) : '';

// Get all race categories for the dropdown
$categoriesQuery = "SELECT * FROM race_categories ORDER BY id ASC";
$categoriesResult = $conn->query($categoriesQuery);
$categories = $categoriesResult->fetch_all(MYSQLI_ASSOC);

// Build the query for confirmed participants based on selected category
$queries = [];
$categoryMapping = [
    'race_13k' => ['table' => 'race_13k', 'pattern' => '%13K%'],
    'race_27k' => ['table' => 'race_27k', 'pattern' => '%27K%'],
    'race_42k' => ['table' => 'race_42k', 'pattern' => '%42K%'],
    'race_70k' => ['table' => 'race_70k', 'pattern' => '%70K%'],
    'race_100k' => ['table' => 'race_100k', 'pattern' => '%100K%'],
    'race_161k' => ['table' => 'race_161k', 'pattern' => '%161K%']
];

// Determine which categories to query
$categoriesToQuery = empty($selectedCategory) ? array_keys($categoryMapping) : [$selectedCategory];

// Build individual queries
foreach ($categoriesToQuery as $catKey) {
    if (!isset($categoryMapping[$catKey])) continue;
    
    $tableInfo = $categoryMapping[$catKey];
    $queries[] = "
        SELECT 
            '{$catKey}' as category_id,
            rc.name as category_name,
            r.id,
            r.name,
            r.bib_number,
            r.registration_date,
            rc.distance,
            rc.start_time
        FROM {$tableInfo['table']} r
        JOIN race_categories rc ON rc.name LIKE '{$tableInfo['pattern']}'
        WHERE r.status = 'confirmed'
    ";
}

// Combine queries with UNION
$query = !empty($queries) ? implode(" UNION ALL ", $queries) . " ORDER BY bib_number ASC" : "";

$participants = [];
if (!empty($query)) {
    $result = $conn->query($query);
    $participants = $result->fetch_all(MYSQLI_ASSOC) ?: [];
}

// Get category-specific counts
$categoryCounts = [
    '13K' => $conn->query("SELECT COUNT(*) as count FROM race_13k WHERE status = 'confirmed'")->fetch_assoc()['count'],
    '27K' => $conn->query("SELECT COUNT(*) as count FROM race_27k WHERE status = 'confirmed'")->fetch_assoc()['count'],
    '42K' => $conn->query("SELECT COUNT(*) as count FROM race_42k WHERE status = 'confirmed'")->fetch_assoc()['count'],
    '70K' => $conn->query("SELECT COUNT(*) as count FROM race_70k WHERE status = 'confirmed'")->fetch_assoc()['count'],
    '100K' => $conn->query("SELECT COUNT(*) as count FROM race_100k WHERE status = 'confirmed'")->fetch_assoc()['count'],
    '161K' => $conn->query("SELECT COUNT(*) as count FROM race_161k WHERE status = 'confirmed'")->fetch_assoc()['count']
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Entry List - BDG Ultra 100</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="/bdg_ultra/assets/css/animations.css">
    <style>
        body {
            background: linear-gradient(135deg, #0f0f0f 0%, #1a1a2e 100%);
        }
        .category-filter-btn {
            transition: all 0.3s ease;
        }
        .category-filter-btn:hover {
            transform: translateY(-2px);
        }
        .category-filter-btn.active {
            background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%);
            box-shadow: 0 0 20px rgba(220, 38, 38, 0.5);
        }
        .entry-card {
            animation: slideIn 0.5s ease-out;
        }
        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        .header-accent {
            background: linear-gradient(90deg, #dc2626 0%, #991b1b 100%);
        }
        table tbody tr:hover {
            background-color: rgba(220, 38, 38, 0.1);
        }
    </style>
</head>
<body class="text-white min-h-screen">
    <?php include('../includes/navbar.php'); ?>

    <!-- Header Section -->
    <div class="header-accent py-12 px-4">
        <div class="max-w-7xl mx-auto">
            <div class="flex items-center gap-3 mb-2">
                <i class="fas fa-clipboard-list text-3xl"></i>
                <h1 class="text-4xl sm:text-5xl font-bold">OFFICIAL ENTRY LIST</h1>
            </div>
            <p class="text-red-100 text-lg">Confirmed participants - Payment & Qualification Complete</p>
        </div>
    </div>

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto px-4 py-12">
        <!-- Category Filter Section -->
        <div class="mb-8">
            <h2 class="text-2xl font-bold mb-4 text-red-500">Select Race Category</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3">
                <!-- All Categories Button -->
                <a href="/bdg_ultra/pages/entry-list.php" 
                   class="category-filter-btn <?php echo empty($selectedCategory) ? 'active' : ''; ?> p-4 rounded-lg border border-red-600/30 hover:border-red-600 text-center font-semibold transition">
                    <i class="fas fa-align-justify block mb-2 text-xl"></i>
                    <div>All Categories</div>
                    <div class="text-sm text-gray-300 mt-1"><?php echo count($participants); ?> participants</div>
                </a>

                <!-- Individual Category Buttons -->
                <?php foreach ($categories as $cat): 
                    $categoryId = 'race_' . strtolower(str_replace('K', 'k', explode('-', trim($cat['name']))[0]));
                    $categoryKey = trim(explode('-', $cat['name'])[0]);
                    $count = $categoryCounts[$categoryKey] ?? 0;
                    $isActive = $selectedCategory === $categoryId;
                ?>
                <a href="/bdg_ultra/pages/entry-list.php?category=<?php echo $categoryId; ?>" 
                   class="category-filter-btn <?php echo $isActive ? 'active' : ''; ?> p-4 rounded-lg border border-red-600/30 hover:border-red-600 text-center font-semibold transition">
                    <i class="fas fa-flag block mb-2 text-xl"></i>
                    <div><?php echo trim(explode('-', $cat['name'])[0]); ?></div>
                    <div class="text-sm text-gray-300 mt-1"><?php echo $count; ?> participants</div>
                </a>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Participants Table -->
        <div class="bg-gradient-to-br from-gray-900 to-gray-800 rounded-lg border border-red-600/20 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="header-accent">
                        <tr>
                            <th class="px-6 py-4 font-bold">BIB #</th>
                            <th class="px-6 py-4 font-bold">PARTICIPANT NAME</th>
                            <th class="px-6 py-4 font-bold">CATEGORY</th>
                            <th class="px-6 py-4 font-bold">DISTANCE</th>
                            <th class="px-6 py-4 font-bold">START TIME</th>
                            <th class="px-6 py-4 font-bold">STATUS</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($participants)): ?>
                            <tr>
                                <td colspan="6" class="px-6 py-8 text-center text-gray-400">
                                    <i class="fas fa-inbox text-3xl mb-2 block"></i>
                                    No confirmed participants yet for this category
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($participants as $index => $participant): ?>
                                <tr class="entry-card border-t border-red-600/10 hover:bg-red-600/5 transition">
                                    <td class="px-6 py-4 font-bold text-red-500">
                                        <span class="bg-red-600/20 px-3 py-1 rounded-lg">#<?php echo htmlspecialchars($participant['bib_number']); ?></span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="font-semibold"><?php echo htmlspecialchars($participant['name']); ?></span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="text-red-400"><?php echo htmlspecialchars(explode('-', $participant['category_name'])[0]); ?></span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="text-gray-300"><?php echo htmlspecialchars($participant['distance']); ?></span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="text-gray-300"><?php echo htmlspecialchars($participant['start_time']); ?></span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="bg-green-600/30 text-green-300 px-3 py-1 rounded-lg font-semibold">
                                            <i class="fas fa-check-circle"></i> Confirmed
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <!-- Stats Footer -->
            <div class="bg-gray-900 border-t border-red-600/20 px-6 py-4">
                <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4">
                    <div class="text-gray-300">
                        <span class="font-semibold text-red-500"><?php echo count($participants); ?></span> confirmed participants
                        <?php if (!empty($selectedCategory)): ?>
                            in <span class="font-semibold text-red-500"><?php echo trim(explode('-', $participants[0]['category_name'] ?? '')[0]); ?></span>
                        <?php endif; ?>
                    </div>
                    <div class="text-xs text-gray-400">
                        Last updated: <?php echo date('M d, Y H:i'); ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Info Banner -->
        <div class="mt-8 bg-gradient-to-r from-red-600/20 to-red-700/10 border border-red-600/30 rounded-lg p-6">
            <div class="flex gap-4">
                <i class="fas fa-info-circle text-red-500 text-xl flex-shrink-0 mt-1"></i>
                <div>
                    <h3 class="font-bold text-red-400 mb-2">Entry List Information</h3>
                    <p class="text-gray-300 text-sm">This list displays all confirmed participants who have completed payment and qualification requirements. Participants are listed by BIB number within their selected race category.</p>
                </div>
            </div>
        </div>
    </div>

    <?php include('../includes/footer.php'); ?>

    <script>
        // Smooth scroll and tab switching
        document.querySelectorAll('.category-filter-btn').forEach(btn => {
            btn.addEventListener('click', function(e) {
                // Smooth scroll to table
                setTimeout(() => {
                    document.querySelector('table').scrollIntoView({ behavior: 'smooth', block: 'start' });
                }, 100);
            });
        });
    </script>
</body>
</html>
