<?php 
include 'header.php';
include 'db_connection.php';

// Start session and check if user is logged in
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Get user data from database
$stmt = $pdo->prepare("SELECT * FROM users WHERE user_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();

if (!$user) {
    // User not found in database (shouldn't happen if session is valid)
    session_destroy();
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<!-- Your existing HTML and CSS remains the same, just update the form values -->

    <div class="profile-info">
        <label for="name">Name:</label>
        <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($user['name']); ?>" disabled>

        <label for="mobile">Mobile No:</label>
        <input type="text" id="mobile" name="mobile" value="<?php echo htmlspecialchars($user['mobile'] ?? ''); ?>" disabled>

        <label for="address">Address:</label>
        <textarea id="address" name="address" disabled><?php echo htmlspecialchars($user['address'] ?? ''); ?></textarea>

        <label for="email">Email:</label>
        <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" disabled>

        <label for="city">City:</label>
        <input type="text" id="city" name="city" value="<?php echo htmlspecialchars($user['city'] ?? ''); ?>" disabled>

        <label for="country">Country:</label>
        <input type="text" id="country" name="country" value="<?php echo htmlspecialchars($user['country'] ?? ''); ?>" disabled>

        <label for="pin-code">Pin Code:</label>
        <input type="text" id="pin-code" name="pin_code" value="<?php echo htmlspecialchars($user['pin_code'] ?? ''); ?>" disabled>
    </div>
    
    <!-- Form to redirect to updateprofile.php -->
    <form id="updateProfileForm" action="updateprofile.php" method="get">
        <button type="submit" class="update-btn">Update Profile</button>
    </form>

    <!-- Rest of your HTML remains the same -->
<?php include 'footer.php'; ?>