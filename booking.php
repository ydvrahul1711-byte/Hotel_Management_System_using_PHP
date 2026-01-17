<?php 
// Include header
include 'header.php'; 

// Check if room type is passed via URL query parameter
$roomType = isset($_GET['room']) ? $_GET['room'] : '';
$price = 0;

// Set room price based on the room type
if ($roomType == 'deluxe') {
    $roomTypeName = 'Deluxe Room';
    $price = 200;  // Price for Deluxe Room
} elseif ($roomType == 'standard') {
    $roomTypeName = 'Standard Room';
    $price = 100;  // Price for Standard Room
} else {
    $roomTypeName = 'Unknown Room';
    $price = 0;
}
?>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - RRR Hotel</title>
    <link rel="stylesheet" href="CSSFOLDER/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" />
    <style>
        /* General page styling */
.booking-container {
    background: url('image/rooms/e.png') no-repeat center center fixed; 
    background-size: cover;  /* Ensure the background image covers the entire container */
    padding: 100px 0;
    color: #fff;  /* White text on dark background */
}

.booking-content {
    background: rgba(0, 0, 0, 0.6); /* Semi-transparent black background for readability */
    padding: 40px;
    border-radius: 10px;
    max-width: 600px;
    margin: 0 auto;
    box-shadow: 0px 6px 15px rgba(0, 0, 0, 0.3);
    text-align: center;
}

.booking-content h1 {
    font-size: 36px;
    margin-bottom: 20px;
}

.room-info {
    margin-bottom: 20px;
}

.room-info h2 {
    font-size: 28px;
    margin-bottom: 10px;
}

.room-info p {
    font-size: 20px;
    margin-bottom: 20px;
}

.booking-form {
    display: flex;
    flex-direction: column;
}

.booking-form input {
    padding: 15px;
    margin: 10px 0;
    font-size: 16px;
    border-radius: 8px;
    border: none;
}

.booking-form button {
    padding: 15px;
    font-size: 18px;
    background-color: #4CAF50;
    color: white;
    border-radius: 8px;
    border: none;
    cursor: pointer;
}

.booking-form button:hover {
    background-color: #45a049;
}

.booking-form label {
    font-size: 16px;
    margin-top: 10px;
}

   </style>
</head>
<body>




<div class="booking-container">
    <div class="booking-content">
        <h1>Book Your Room</h1>
        
        <div class="room-info">
            <h2><?php echo htmlspecialchars($roomTypeName); ?></h2>
            <p>Price: $<?php echo $price; ?> per night</p>
        </div>

        <form action="confirm-booking.php" method="POST" class="booking-form">
            <label for="name">Full Name</label>
            <input type="text" id="name" name="name" required placeholder="Enter your full name">
            
            <label for="email">Email</label>
            <input type="email" id="email" name="email" required placeholder="Enter your email address">

            <label for="checkin">Check-in Date</label>
            <input type="date" id="checkin" name="checkin" required>

            <label for="checkout">Check-out Date</label>
            <input type="date" id="checkout" name="checkout" required>

            <input type="hidden" name="room" value="<?php echo htmlspecialchars($roomType); ?>"> <!-- Pass room type to confirm-booking -->
            <input type="hidden" name="price" value="<?php echo $price; ?>"> <!-- Pass room price to confirm-booking -->
            
            <a class="btn btn-primary" href="booking_status.php" role="button">confirm</a>
        </form>
    </div>
</div>

<?php 
// Include footer
include 'footer.php'; 
?>

</body>
</html>
