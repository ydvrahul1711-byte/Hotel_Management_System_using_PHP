<!DOCTYPE html>
<html lang="en">
<head>
    <title>Hotel Management</title>
    <link rel="stylesheet" href="CSSFOLDER/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" />
    <style>
        /* Style for the navbar */
        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background-color: #333;
            padding: 10px 20px;
            position: relative;
        }

        /* Style for the logo */
        .logo {
            font-size: 30px;
            color: #fff;
            font-family: 'Arial', sans-serif;
            display: flex;
            align-items: center;
        }

        .logo img {
            height: 40px; /* Adjust image size */
            margin-right: 10px; /* Spacing between logo and image */
        }

        /* Modify the color of the text elements in the logo */
        .logo b {
            color: #FFD700; /* Gold color for "RR" */
        }

        .logo i {
            color: #1E90FF; /* Blue color for "el" part */
        }

        /* Style for the menu */
        .menu {
            display: flex;
            align-items: center;
        }

        .menu ul {
            display: flex;
            margin: 0;
            padding: 0;
            list-style: none;
        }

        .menu ul li {
            margin-left: 20px;
        }

        .menu ul li a {
            color: #fff;
            text-decoration: none;
            font-size: 18px;
            padding: 8px 12px;
        }

        .menu ul li a:hover {
            background-color: #575757;
            border-radius: 5px;
        }

        /* Mobile responsive navbar */
        .menu-toggle {
            display: none;
            font-size: 30px;
            color: #fff;
            cursor: pointer;
        }

        /* For small screens */
        @media (max-width: 768px) {
            .menu {
                display: none;
                width: 100%;
                text-align: center;
                position: absolute;
                top: 60px;
                left: 0;
                background-color: #333;
                padding: 20px 0;
            }

            .menu ul {
                flex-direction: column;
                width: 100%;
            }

            .menu ul li {
                margin: 10px 0;
            }

            .menu ul li a {
                padding: 10px 20px;
                width: 100%;
                display: block;
            }

            .menu-toggle {
                display: block;
            }

            .menu.active {
                display: block;
            }
        }
    </style>
</head>
<body>
    <div class="navbar">
        <div class="icon">
            <h2 class="logo"><img src="image/rooms/RR.png" alt="" class="logo-img"><b><i>RR</i></b>я</b>Hot<b><i>el</i></h2>
        </div>
        <div class="menu-toggle" id="menu-toggle">
            <i class="fas fa-bars"></i>
        </div>
        <div class="menu" id="menu">
            <ul>
                <li><a href="home.php">Home</a></li>
                <li><a href="rooms.php">Rooms</a></li>
                <li><a href="about.php">About</a></li>
                <li><a href="contact.php">Contact</a></li>
                <li><a href="login.php">Login</a></li>
                <li><a href="register.php">Register</a></li>
                <li><a href="profile.php">Profile</a></li>
            </ul>
        </div>
    </div>

    <!-- Add your scripts here -->
    <script>
        // JavaScript to toggle the menu on small screens
        const menuToggle = document.getElementById('menu-toggle');
        const menu = document.getElementById('menu');

        menuToggle.addEventListener('click', () => {
            menu.classList.toggle('active');
        });
    </script>
</body>
</html>