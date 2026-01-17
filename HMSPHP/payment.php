<?php 
// Include header
include 'header.php'; 

// Check if booking details are received
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = isset($_POST['name']) ? htmlspecialchars($_POST['name']) : '';
    $email = isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '';
    $checkin = isset($_POST['checkin']) ? htmlspecialchars($_POST['checkin']) : '';
    $checkout = isset($_POST['checkout']) ? htmlspecialchars($_POST['checkout']) : '';
    $roomType = isset($_POST['room']) ? htmlspecialchars($_POST['room']) : '';
    $price = isset($_POST['price']) ? htmlspecialchars($_POST['price']) : '';
} else {
    // Redirect to booking page if accessed directly
    header("Location: booking.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment - RRR Hotel</title>
    <link rel="stylesheet" href="CSSFOLDER/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" />
    <style>
        .payment-container {
            text-align: center;
            padding: 50px;
        }
        .payment-content {
            background: rgba(0, 0, 0, 0.6);
            padding: 30px;
            border-radius: 10px;
            max-width: 500px;
            margin: 0 auto;
            color: white;
        }
        .payment-content h1 {
            color: #ffcc00;
        }
        .payment-form {
            text-align: left;
        }
        .payment-form label {
            font-size: 16px;
            display: block;
            margin: 10px 0 5px;
        }
        .payment-form input, .payment-form select {
            width: 100%;
            padding: 10px;
            border-radius: 5px;
            border: none;
            font-size: 16px;
        }
        .payment-form button {
            background-color: #28a745;
            color: white;
            padding: 12px;
            border: none;
            cursor: pointer;
            width: 100%;
            margin-top: 20px;
            border-radius: 5px;
            font-size: 18px;
        }
        .payment-form button:hover {
            background-color: #218838;
        }
    </style>
</head>
<body>

<div class="payment-container">
    <div class="payment-content">
        <h1>Choose Payment Method</h1>
        <p><strong>Name:</strong> <?php echo $name; ?></p>
        <p><strong>Email:</strong> <?php echo $email; ?></p>
        <p><strong>Room Type:</strong> <?php echo ucfirst($roomType); ?></p>
        <p><strong>Price:</strong> $<?php echo $price; ?> per night</p>
        <p><strong>Check-in:</strong> <?php echo $checkin; ?></p>
        <p><strong>Check-out:</strong> <?php echo $checkout; ?></p>

        <form action="payment_confirmation.php" method="POST" class="payment-form">
            <label for="payment_method">Select Payment Method:</label>
            <select id="payment_method" name="payment_method" required>
                <option value="credit_card">Credit/Debit Card</option>
                <option value="upi">UPI Payment</option>
                <option value="paypal">PayPal</option>
                <option value="cash">Cash on Arrival</option>
            </select>

            <input type="hidden" name="name" value="<?php echo $name; ?>">
            <input type="hidden" name="email" value="<?php echo $email; ?>">
            <input type="hidden" name="room" value="<?php echo $roomType; ?>">
            <input type="hidden" name="price" value="<?php echo $price; ?>">
            <input type="hidden" name="checkin" value="<?php echo $checkin; ?>">
            <input type="hidden" name="checkout" value="<?php echo $checkout; ?>">

            <!--<button type="submit">Proceed to Payment</button> -->
            <a class="btn btn-primary" href="booking_status.php" role="button">Proceed to Payment</a>
        </form>
    </div>
</div>

<?php 
// Include footer
include 'footer.php'; 
?>

</body>
</html>
