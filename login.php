<?php
session_start();
require_once '../config/database.php';

$error_message = '';

// Handle Login
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'login') {
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';

    if (empty($email) || empty($password)) {
        $error_message = 'Email dan password harus diisi!';
    } else {
        // Get user from database
        $query = "SELECT id, name, email, password FROM users WHERE email = ? AND auth_provider = 'email'";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 0) {
            $error_message = 'Email tidak terdaftar!';
        } else {
            $user = $result->fetch_assoc();

            if (!password_verify($password, $user['password'])) {
                $error_message = 'Password salah!';
            } else {
                // Login successful
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'];
                $_SESSION['user_email'] = $user['email'];

                // Redirect to dashboard or previous page
                $redirect_url = isset($_SESSION['redirect_after_login']) ? $_SESSION['redirect_after_login'] : '/bdg_ultra/dashboard/register-race.php';
                unset($_SESSION['redirect_after_login']);
                
                header('Location: ' . $redirect_url);
                exit();
            }
        }
    }
}

// Check if coming from social login
if (isset($_GET['provider'])) {
    $provider = $_GET['provider'];
    $_SESSION['auth_provider'] = $provider;
    
    // For demo purposes, we'll redirect to a simple provider handler
    header('Location: social-login.php?provider=' . urlencode($provider));
    exit();
}

// Check for success message
if (isset($_SESSION['success_message'])) {
    $success_message = $_SESSION['success_message'];
    unset($_SESSION['success_message']);
}
?>
<?php include '../includes/header.php'; ?>

<body>
    <?php include '../includes/navbar.php'; ?>

    <div class="min-h-screen bg-gradient-to-br from-blue-50 to-indigo-100 py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-md mx-auto bg-white rounded-lg shadow-md p-8">
            <div class="text-center mb-8">
                <h2 class="text-3xl font-bold text-gray-900">Login</h2>
                <p class="text-gray-600 mt-2">Masuk ke akun Anda untuk mendaftar race</p>
            </div>

            <?php if (isset($success_message)): ?>
            <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded">
                <?php echo htmlspecialchars($success_message); ?>
            </div>
            <?php endif; ?>

            <?php if ($error_message): ?>
            <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded">
                <?php echo htmlspecialchars($error_message); ?>
            </div>
            <?php endif; ?>

            <form method="POST" action="">
                <input type="hidden" name="action" value="login">

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Email</label>
                    <input type="email" name="email" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500" required>
                </div>

                <div class="mb-6">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Password</label>
                    <input type="password" name="password" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500" required>
                </div>

                <button type="submit" class="w-full bg-blue-600 text-white py-3 rounded-lg font-bold hover:bg-blue-700 transition">
                    Login
                </button>
            </form>

            <div class="mt-6 border-t border-gray-300 pt-6">
                <p class="text-center text-gray-600 mb-4">atau login dengan</p>
                
                <a href="?provider=google" class="w-full block text-center bg-white border-2 border-gray-300 text-gray-700 py-2 rounded-lg font-bold hover:bg-gray-50 transition mb-3">
                    <i class="fab fa-google mr-2"></i> Google
                </a>

                <a href="?provider=bdg_explorer" class="w-full block text-center bg-white border-2 border-gray-300 text-gray-700 py-2 rounded-lg font-bold hover:bg-gray-50 transition">
                    <i class="fas fa-user mr-2"></i> BDG Explorer
                </a>
            </div>

            <div class="mt-6 text-center">
                <p class="text-gray-600">Belum punya akun? <a href="register.php" class="text-blue-600 font-bold hover:underline">Daftar di sini</a></p>
            </div>
        </div>
    </div>

    <?php include '../includes/footer.php'; ?>
</body>
</html>
