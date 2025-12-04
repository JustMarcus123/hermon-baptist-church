<?php
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

session_start();

// Fix the correct path to your DB config class
require_once '../common/db_config.php';  // This is now correct

// Prevent direct access
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../login.php');
    exit;
}

$email    = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$remember = isset($_POST['remember']);

if (!$email || !$password) {
    $_SESSION['login_error'] = 'Please fill in both email and password.';
    header('Location: ../login.php');
    exit;
}

try {
    // Get MySQLi connection from your class
    $conn = SimpleDBConfig::getConnection();

    // Prepare and execute query safely
    $stmt = $conn->prepare("SELECT id, username, email, password, role FROM users WHERE email = ? LIMIT 1");
    if (!$stmt) {
        throw new Exception("Prepare failed: " . $conn->error);
    }

    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if ($user && password_verify($password, $user['password'])) {

        // Regenerate session for security
        session_regenerate_id(true);

        // Set session variables
        $_SESSION['user_id']    = $user['id'];
        $_SESSION['username']   = $user['username'];
        $_SESSION['email']      = $user['email'];
        $_SESSION['role']       = $user['role'];
        $_SESSION['loggedin']   = true;
        $_SESSION['login_time'] = time();

        // Optional: Secure "Remember Me" (recommended)
        if ($remember) {
            $token = bin2hex(random_bytes(32));
            $expiry = time() + (30 * 24 * 60 * 60); // 30 days

            // Hash the token before storing (extra security)
            $hashed_token = password_hash($token, PASSWORD_DEFAULT);

            $token_stmt = $conn->prepare("INSERT INTO remember_tokens (user_id, token, expires_at) 
                                          VALUES (?, ?, DATE_ADD(NOW(), INTERVAL 30 DAY))
                                          ON DUPLICATE KEY UPDATE token = ?, expires_at = DATE_ADD(NOW(), INTERVAL 30 DAY))");
            $token_stmt->bind_param("iss", $user['id'], $hashed_token, $hashed_token);
            $token_stmt->execute();
            $token_stmt->close();

            // Set secure cookies
            setcookie('remember_token', $token, $expiry, '/', '', true, true);   // Secure + HttpOnly
            setcookie('remember_user', $user['id'], $expiry, '/', '', true, false);
        }

        $stmt->close();
        $conn->close();

        header('Location: ../index.php');
        exit;
    } else {
        $stmt->close();
        $conn->close();
        $_SESSION['login_error'] = 'Invalid email or password.';
        header('Location:./welcome.php');
        exit;
    }
} catch (Exception $e) {
    error_log("Login Error: " . $e->getMessage());
    $_SESSION['login_error'] = 'Login failed. Please try again later.';
    header('Location: ../login.php');
    exit;
}
