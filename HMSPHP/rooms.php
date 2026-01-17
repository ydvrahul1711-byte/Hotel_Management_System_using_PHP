<?php 
include 'header.php'; 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rooms - RRR Hotel</title>
    <link rel="stylesheet" href="CSSFOLDER/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" />
    <style>
        /* General reset */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        /* Full-screen background for rooms section */
        .rooms-container {
            background-image: url('https://source.unsplash.com/1600x900/?hotel,room'); /* Replace with your image path */
            background-size: cover;
            background-position: center;
            padding: 60px 20px;
            text-align: center;
            color: white;
            height: 100vh;
        }

        /* Navigation bar at the top */
        nav {
            background-color: #333;
            color: white;
            padding: 10px 0;
            position: fixed;
            top: 0;
            width: 100%;
            z-index: 1000;
        }

        nav ul {
            display: flex;
            justify-content: center;
            list-style: none;
        }

        nav ul li {
            margin: 0 15px;
        }

        nav ul li a {
            color: white;
            text-decoration: none;
            font-size: 18px;
        }

        nav ul li a:hover {
            color: #4CAF50;
        }

        /* Content container for the rooms section */
        .rooms-content {
            background-color: rgba(0, 0, 0, 0.6); /* Semi-transparent dark background */
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0px 8px 15px rgba(0, 0, 0, 0.2);
            width: 100%;
            max-width: 1200px;
            margin: auto;
            margin-top: 80px; /* To avoid overlap with navbar */
        }

        /* Heading for rooms */
        .rooms-content h1 {
            font-size: 36px;
            margin-bottom: 40px;
            color: #fff;
            font-weight: bold;
            text-transform: uppercase;
        }

        /* Rooms container grid */
        .rooms {
            display: flex;
            justify-content: space-between;
            gap: 20px;
            flex-wrap: wrap;
        }

        /* Individual room card styling */
        .room {
            background-color: rgba(255, 255, 255, 0.8);
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.2);
            width: calc(50% - 10px);
            text-align: center;
            color: #333;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        /* Room image styling */
        .room img {
            width: 100%;
            height: auto;
            border-radius: 8px;
            margin-bottom: 15px;
        }

        /* Room title styling */
        .room h2 {
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 10px;
            color: #333;
        }

        /* Room price styling */
        .room p {
            font-size: 18px;
            color: #4CAF50;
            margin-bottom: 20px;
        }

        /* Room hover effect */
        .room:hover {
            transform: scale(1.05);
            box-shadow: 0px 10px 15px rgba(0, 0, 0, 0.3);
        }

        /* Booking button */
        .room .btn {
            padding: 12px 20px;
            background-color: #4CAF50;
            color: white;
            font-size: 18px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            transition: background-color 0.3s ease;
        }

        .room .btn:hover {
            background-color: #45a049;
        }

        /* Responsive Design for smaller screens */
        @media (max-width: 768px) {
            .rooms {
                flex-direction: column;
                gap: 30px;
            }

            .room {
                width: 100%;
                margin: 0 auto;
            }

            .rooms-content {
                padding: 20px;
            }

            .rooms-content h1 {
                font-size: 28px;
            }

            .room .btn {
                font-size: 16px;
                padding: 10px 18px;
            }
        }
    </style>
</head>
<body>


    <!-- Rooms Section -->
    <div class="rooms-container">
        <div class="rooms-content">
            <h1>Our Rooms</h1>
            <div class="rooms">
                <div class="room">
                    <img src="image/rooms/16.png" alt="Deluxe Room">
                    <h2>Deluxe Room</h2>
                    <p>$200 per night</p>
                    <a href="booking.php"><button class="btn">Book Now</button></a>
                </div>
                <div class="room">
                    <img src="image/rooms/13.png" alt="Standard Room">
                    <h2>Standard Room</h2>
                    <p>$100 per night</p>
                    <a href="booking.php"><button class="btn">Book Now</button></a>
                </div>
            </div>
        </div>
    </div>

    <!-- Second Room Section -->
    <div class="rooms-container">
        <div class="rooms-content">
            <h1>Our Rooms</h1>
            <div class="rooms">
                <div class="room">
                    <img src="image/rooms/10.png" alt="ACC Room">
                    <h2>ACC Room</h2>
                    <p>$150 per night</p>
                    <a href="booking.php"><button class="btn">Book Now</button></a>
                </div>
                <div class="room">
                    <img src="image/rooms/11.png" alt="Non-ACC Room">
                    <h2>Non-ACC Room</h2>
                    <p>$50 per night</p>
                    <a href="booking.php"><button class="btn">Book Now</button></a>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <?php include 'footer.php'; ?>

</body>
</html>