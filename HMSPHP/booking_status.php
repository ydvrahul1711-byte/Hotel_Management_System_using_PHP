<?php
include 'header.php';
include 'db_connection.php';

// Check if user is logged in
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Get user's bookings
$stmt = $pdo->prepare("SELECT b.*, r.room_type, r.price_per_night 
                      FROM bookings b
                      JOIN rooms r ON b.room_id = r.room_id
                      WHERE b.user_id = ?
                      ORDER BY b.checkin_date DESC");
$stmt->execute([$_SESSION['user_id']]);
$bookings = $stmt->fetchAll();

// Display success message if exists
if (isset($_SESSION['booking_success'])) {
    echo '<div class="alert alert-success">' . $_SESSION['booking_success'] . '</div>';
    unset($_SESSION['booking_success']);
}
?>

<!DOCTYPE html>
<!-- Your booking status page HTML, displaying the $bookings array -->
<!-- You can use the enhanced version I provided earlier, just replace the sample data with the $bookings array -->
<?php include 'footer.php'; ?>