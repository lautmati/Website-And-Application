<?php
session_start();

// This is a placeholder for social login
// In production, implement OAuth with Google or BDG Explorer

$provider = isset($_GET['provider']) ? $_GET['provider'] : '';

if ($provider === 'google') {
    // For demo: redirect to a simple Google login simulator
    // In production, use Google OAuth 2.0
    ?>
    <html>
    <body style="font-family: Arial; text-align: center; padding: 50px;">
        <div style="max-width: 500px; margin: 0 auto;">
            <h1>Login dengan Google</h1>
            <p>Dalam aplikasi production, di sini akan redirect ke Google OAuth.</p>
            
            <form method="POST">
                <input type="hidden" name="provider" value="google">
                <input type="email" name="email" placeholder="Email Google" required style="width: 100%; padding: 10px; margin-bottom: 10px;">
                <input type="text" name="name" placeholder="Nama Lengkap" required style="width: 100%; padding: 10px; margin-bottom: 20px;">
                <button type="submit" style="background: #4285f4; color: white; padding: 10px 20px; border: none; cursor: pointer; width: 100%;">
                    Lanjutkan dengan Google
                </button>
                <p><a href="login.php">Kembali ke Login</a></p>
            </form>
        </div>
    </body>
    </html>
    <?php
    exit();
} elseif ($provider === 'bdg_explorer') {
    ?>
    <html>
    <body style="font-family: Arial; text-align: center; padding: 50px;">
        <div style="max-width: 500px; margin: 0 auto;">
            <h1>Login dengan BDG Explorer</h1>
            <p>Dalam aplikasi production, di sini akan redirect ke portal BDG Explorer.</p>
            
            <form method="POST">
                <input type="hidden" name="provider" value="bdg_explorer">
                <input type="email" name="email" placeholder="Email BDG Explorer" required style="width: 100%; padding: 10px; margin-bottom: 10px;">
                <input type="text" name="name" placeholder="Nama Lengkap" required style="width: 100%; padding: 10px; margin-bottom: 20px;">
                <button type="submit" style="background: #FF6B35; color: white; padding: 10px 20px; border: none; cursor: pointer; width: 100%;">
                    Lanjutkan dengan BDG Explorer
                </button>
                <p><a href="login.php">Kembali ke Login</a></p>
            </form>
        </div>
    </body>
    </html>
    <?php
    exit();
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once '../config/database.php';
    
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $name = isset($_POST['name']) ? trim($_POST['name']) : '';
    $provider = isset($_POST['provider']) ? $_POST['provider'] : '';
    
    if (empty($email) || empty($name)) {
        die('Email dan nama harus diisi!');
    }
    
    // Check if user exists
    $check_query = "SELECT id FROM users WHERE email = ? AND auth_provider = ?";
    $check_stmt = $conn->prepare($check_query);
    $check_stmt->bind_param("ss", $email, $provider);
    $check_stmt->execute();
    $check_result = $check_stmt->get_result();
    
    if ($check_result->num_rows > 0) {
        // User exists, login
        $user = $check_result->fetch_assoc();
        $user_id = $user['id'];
    } else {
        // Create new user
        $insert_query = "INSERT INTO users (name, email, auth_provider) VALUES (?, ?, ?)";
        $insert_stmt = $conn->prepare($insert_query);
        $insert_stmt->bind_param("sss", $name, $email, $provider);
        
        if ($insert_stmt->execute()) {
            $user_id = $insert_stmt->insert_id;
        } else {
            die('Error creating account!');
        }
    }
    
    // Get user data
    $user_query = "SELECT id, name, email FROM users WHERE id = ?";
    $user_stmt = $conn->prepare($user_query);
    $user_stmt->bind_param("i", $user_id);
    $user_stmt->execute();
    $user_result = $user_stmt->get_result();
    $user_data = $user_result->fetch_assoc();
    
    // Set session
    $_SESSION['user_id'] = $user_data['id'];
    $_SESSION['user_name'] = $user_data['name'];
    $_SESSION['user_email'] = $user_data['email'];
    
    // Redirect
    $redirect_url = isset($_SESSION['redirect_after_login']) ? $_SESSION['redirect_after_login'] : '/bdg_ultra/dashboard/register-race.php';
    unset($_SESSION['redirect_after_login']);
    
    header('Location: ' . $redirect_url);
    exit();
}

header('Location: login.php');
exit();
?>
