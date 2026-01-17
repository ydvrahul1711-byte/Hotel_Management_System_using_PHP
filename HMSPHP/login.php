<?php
include 'db_connection.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    
    // Validate inputs
    if (empty($email) || empty($password)) {
        $_SESSION['login_error'] = "Email and password are required";
        header("Location: login.php");
        exit();
    }
    
    // Get user from database
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    
    if ($user && password_verify($password, $user['password'])) {
        // Login successful
        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['logged_in'] = true;
        
        // Check if "Remember me" was checked
        if (isset($_POST['rememberMe']) && $_POST['rememberMe'] == 'on') {
            // Create a remember token and store in database and cookie
            $token = bin2hex(random_bytes(32));
            $expiry = time() + 30 * 24 * 60 * 60; // 30 days from now
            
            $stmt = $pdo->prepare("UPDATE users SET remember_token = ?, token_expiry = ? WHERE user_id = ?");
            $stmt->execute([$token, date('Y-m-d H:i:s', $expiry), $user['user_id']]);
            
            setcookie('remember_token', $token, $expiry, '/');
        }
        
        // Redirect to appropriate page
        if (isset($_SESSION['redirect_url'])) {
            $redirect_url = $_SESSION['redirect_url'];
            unset($_SESSION['redirect_url']);
            header("Location: $redirect_url");
        } else {
            header("Location: profile.php");
        }
        exit();
    } else {
        $_SESSION['login_error'] = "Invalid email or password";
        header("Location: login.php");
        exit();
    }
} else {
    header("Location: login.php");
    exit();
}
?>