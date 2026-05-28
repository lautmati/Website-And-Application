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

// Handle status update
$message = '';
$message_type = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];
    $table = isset($_POST['table']) ? $_POST['table'] : '';
    $registration_id = isset($_POST['registration_id']) ? intval($_POST['registration_id']) : 0;
    $new_status = isset($_POST['status']) ? $_POST['status'] : '';
    
    // Validate table name
    $valid_tables = ['race_13k', 'race_27k', 'race_42k', 'race_70k', 'race_100k', 'race_161k'];
    
    if (in_array($table, $valid_tables) && $registration_id > 0 && in_array($new_status, ['registered', 'confirmed', 'cancelled'])) {
        $query = "UPDATE $table SET status = ? WHERE id = ?";
        $stmt = $conn->prepare($query);
        
        if ($stmt) {
            $stmt->bind_param("si", $new_status, $registration_id);
            if ($stmt->execute()) {
                $message = "Status peserta berhasil diperbarui menjadi: " . ucfirst($new_status);
                $message_type = 'success';
            } else {
                $message = "Gagal memperbarui status peserta";
                $message_type = 'error';
            }
            $stmt->close();
        }
    }
}

// Get all registrations with status
$categories_list = ['13k', '27k', '42k', '70k', '100k', '161k'];
$all_registrations = [];

foreach ($categories_list as $cat) {
    $query = "SELECT r.id, r.user_id, r.name, r.email, r.phone, r.bib_number, r.status, r.registration_date, rc.name as category_name FROM race_" . $cat . " r JOIN race_categories rc ON rc.name LIKE '%" . strtoupper($cat) . "%' ORDER BY r.registration_date DESC";
    $result = $conn->query($query);
    
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $row['table_name'] = 'race_' . $cat;
            $all_registrations[] = $row;
        }
    }
}

// Sort by registration date (newest first)
usort($all_registrations, function($a, $b) {
    return strtotime($b['registration_date']) - strtotime($a['registration_date']);
});

// Get counts
$registered_count = count(array_filter($all_registrations, function($r) { return $r['status'] === 'registered'; }));
$confirmed_count = count(array_filter($all_registrations, function($r) { return $r['status'] === 'confirmed'; }));
$cancelled_count = count(array_filter($all_registrations, function($r) { return $r['status'] === 'cancelled'; }));
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Registrations - BDG Ultra 100 Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .admin-header {
            background: linear-gradient(135deg, #dc2626 0%, #991b1b 100%);
        }
        .status-badge {
            display: inline-block;
            padding: 0.5rem 1rem;
            border-radius: 0.375rem;
            font-weight: 600;
            font-size: 0.875rem;
        }
        .status-registered {
            background-color: rgba(59, 130, 246, 0.1);
            color: #3b82f6;
            border: 1px solid rgba(59, 130, 246, 0.3);
        }
        .status-confirmed {
            background-color: rgba(34, 197, 94, 0.1);
            color: #22c55e;
            border: 1px solid rgba(34, 197, 94, 0.3);
        }
        .status-cancelled {
            background-color: rgba(239, 68, 68, 0.1);
            color: #ef4444;
            border: 1px solid rgba(239, 68, 68, 0.3);
        }
        .action-button {
            padding: 0.5rem 1rem;
            border-radius: 0.375rem;
            font-size: 0.875rem;
            transition: all 0.3s ease;
        }
        .action-button:hover {
            transform: translateY(-2px);
        }
        .confirm-btn {
            background-color: #22c55e;
            color: white;
        }
        .confirm-btn:hover {
            background-color: #16a34a;
        }
        .cancel-btn {
            background-color: #ef4444;
            color: white;
        }
        .cancel-btn:hover {
            background-color: #dc2626;
        }
    </style>
</head>
<body class="bg-gray-50">
    <?php include 'navbar.php'; ?>

    <div class="min-h-screen bg-gray-100 py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="admin-header text-white rounded-lg shadow-lg p-8 mb-8">
                <div class="flex items-center gap-4">
                    <i class="fas fa-clipboard-check text-4xl"></i>
                    <div>
                        <h1 class="text-4xl font-bold">Kelola Registrasi Peserta</h1>
                        <p class="text-red-100 mt-2">Update status peserta dan kelola entry list</p>
                    </div>
                </div>
            </div>

            <!-- Messages -->
            <?php if (!empty($message)): ?>
                <div class="mb-6 p-4 rounded-lg <?php echo $message_type === 'success' ? 'bg-green-50 border border-green-200 text-green-700' : 'bg-red-50 border border-red-200 text-red-700'; ?>">
                    <i class="fas fa-<?php echo $message_type === 'success' ? 'check-circle' : 'exclamation-circle'; ?> mr-2"></i>
                    <?php echo $message; ?>
                </div>
            <?php endif; ?>

            <!-- Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="bg-white rounded-lg shadow p-6 border-l-4 border-blue-500">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="text-gray-600 text-sm font-semibold">PENDING (Registered)</p>
                            <p class="text-3xl font-bold text-blue-600 mt-2"><?php echo $registered_count; ?></p>
                        </div>
                        <i class="fas fa-hourglass-end text-blue-500 text-2xl opacity-50"></i>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow p-6 border-l-4 border-green-500">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="text-gray-600 text-sm font-semibold">CONFIRMED (Entry List)</p>
                            <p class="text-3xl font-bold text-green-600 mt-2"><?php echo $confirmed_count; ?></p>
                        </div>
                        <i class="fas fa-check-circle text-green-500 text-2xl opacity-50"></i>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow p-6 border-l-4 border-red-500">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="text-gray-600 text-sm font-semibold">CANCELLED</p>
                            <p class="text-3xl font-bold text-red-600 mt-2"><?php echo $cancelled_count; ?></p>
                        </div>
                        <i class="fas fa-times-circle text-red-500 text-2xl opacity-50"></i>
                    </div>
                </div>
            </div>

            <!-- Registrations Table -->
            <div class="bg-white rounded-lg shadow-lg overflow-hidden">
                <div class="px-6 py-4 bg-gray-900 text-white">
                    <h2 class="text-2xl font-bold flex items-center gap-2">
                        <i class="fas fa-list"></i>
                        Daftar Semua Peserta
                    </h2>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-100 border-b border-gray-200">
                            <tr>
                                <th class="px-6 py-4 text-left text-gray-900 font-semibold text-sm">BIB</th>
                                <th class="px-6 py-4 text-left text-gray-900 font-semibold text-sm">Nama Peserta</th>
                                <th class="px-6 py-4 text-left text-gray-900 font-semibold text-sm">Kategori</th>
                                <th class="px-6 py-4 text-left text-gray-900 font-semibold text-sm">Email</th>
                                <th class="px-6 py-4 text-left text-gray-900 font-semibold text-sm">Telepon</th>
                                <th class="px-6 py-4 text-left text-gray-900 font-semibold text-sm">Status</th>
                                <th class="px-6 py-4 text-left text-gray-900 font-semibold text-sm">Tanggal Daftar</th>
                                <th class="px-6 py-4 text-left text-gray-900 font-semibold text-sm">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($all_registrations)): ?>
                                <tr>
                                    <td colspan="8" class="px-6 py-8 text-center text-gray-500">
                                        <i class="fas fa-inbox text-2xl mb-2 block"></i>
                                        Belum ada pendaftaran
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($all_registrations as $reg): ?>
                                    <tr class="border-b border-gray-200 hover:bg-gray-50 transition">
                                        <td class="px-6 py-4">
                                            <span class="font-mono font-bold text-red-600 text-sm"><?php echo htmlspecialchars($reg['bib_number']); ?></span>
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="font-semibold text-gray-900"><?php echo htmlspecialchars($reg['name']); ?></span>
                                        </td>
                                        <td class="px-6 py-4 text-sm text-gray-600">
                                            <?php echo htmlspecialchars(str_replace(' - ', ' - ', explode(' - ', $reg['category_name'])[0] . ' - ' . (explode(' - ', $reg['category_name'])[1] ?? ''))); ?>
                                        </td>
                                        <td class="px-6 py-4 text-sm text-gray-600">
                                            <?php echo htmlspecialchars($reg['email']); ?>
                                        </td>
                                        <td class="px-6 py-4 text-sm text-gray-600">
                                            <?php echo htmlspecialchars($reg['phone'] ?? '-'); ?>
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="status-badge status-<?php echo $reg['status']; ?>">
                                                <?php 
                                                    $status_label = [
                                                        'registered' => '⏳ Pending',
                                                        'confirmed' => '✓ Confirmed',
                                                        'cancelled' => '✕ Cancelled'
                                                    ];
                                                    echo $status_label[$reg['status']] ?? $reg['status'];
                                                ?>
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 text-sm text-gray-600">
                                            <?php echo date('d/m/Y H:i', strtotime($reg['registration_date'])); ?>
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="flex gap-2">
                                                <?php if ($reg['status'] !== 'confirmed'): ?>
                                                    <form method="POST" class="inline">
                                                        <input type="hidden" name="action" value="update_status">
                                                        <input type="hidden" name="table" value="<?php echo htmlspecialchars($reg['table_name']); ?>">
                                                        <input type="hidden" name="registration_id" value="<?php echo $reg['id']; ?>">
                                                        <input type="hidden" name="status" value="confirmed">
                                                        <button type="submit" class="action-button confirm-btn" title="Tandai sebagai Confirmed">
                                                            <i class="fas fa-check mr-1"></i> Confirm
                                                        </button>
                                                    </form>
                                                <?php endif; ?>
                                                
                                                <?php if ($reg['status'] !== 'cancelled'): ?>
                                                    <form method="POST" class="inline" onsubmit="return confirm('Yakin ingin membatalkan registrasi peserta ini?');">
                                                        <input type="hidden" name="action" value="update_status">
                                                        <input type="hidden" name="table" value="<?php echo htmlspecialchars($reg['table_name']); ?>">
                                                        <input type="hidden" name="registration_id" value="<?php echo $reg['id']; ?>">
                                                        <input type="hidden" name="status" value="cancelled">
                                                        <button type="submit" class="action-button cancel-btn" title="Batalkan registrasi">
                                                            <i class="fas fa-times mr-1"></i> Cancel
                                                        </button>
                                                    </form>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Info Box -->
            <div class="mt-8 bg-blue-50 border border-blue-200 rounded-lg p-6">
                <h3 class="font-bold text-blue-900 mb-2">
                    <i class="fas fa-info-circle mr-2"></i>
                    Informasi Penting
                </h3>
                <ul class="text-blue-800 text-sm space-y-1">
                    <li>• Klik tombol <strong>Confirm</strong> untuk menandai peserta sebagai confirmed (payment & qualification selesai)</li>
                    <li>• Peserta yang confirmed akan otomatis muncul di Entry List yang bisa dilihat publik</li>
                    <li>• Peserta akan menerima notifikasi di dashboard mereka saat status berubah menjadi confirmed</li>
                    <li>• Klik tombol <strong>Cancel</strong> untuk membatalkan registrasi peserta</li>
                </ul>
            </div>
        </div>
    </div>

    <?php include '../includes/footer.php'; ?>
</body>
</html>
