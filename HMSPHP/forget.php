<?php

include 'header.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];
    
    // Simple login validation for demonstration purposes
    if ($email == "user@example.com" && $password == "password") {
        $_SESSION['logged_in'] = true;
        header("Location: home.php");
    } else {
        echo "<p class='error-message'>Invalid credentials</p>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 0;
            background: url('image/rooms/17.png') no-repeat center center fixed;
            background-size: cover;
            color: #fff;
            background-color: #f8f9fa;
            background-color: #f8f9fa;
        }
        .forgot-password-container {
            min-height: 100vh;
        }
        .forgot-password-card {
            max-width: 400px;
            width: 100%;
            border-radius: 10px;
        }
    </style>
</head>
<body >

<div class="container d-flex justify-content-center align-items-center forgot-password-container">
    <div class="card p-4 shadow-lg forgot-password-card">
        <h4 class="text-center mb-4">Forgot Password</h4>
        <p class="text-center">Enter your email address below, and we'll send you a link to reset your password.</p>
        <form>
            <div class="mb-3">
                <label for="email" class="form-label">Email address</label>
                <input type="email" class="form-control" id="email" placeholder="Enter your email" required>
            </div>
            <button type="submit" class="btn btn-primary w-100">Send Reset Link</button>
        </form>
        <p class="text-center mt-3">
            <a href="login.php">Back to Login</a>
        </p>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<?php include 'footer.php'; ?>
</body>
</html>