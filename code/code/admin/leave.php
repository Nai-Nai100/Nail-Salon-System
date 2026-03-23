<?php
session_start();
require 'db.php';

// Check authentication (optional)
if (!isset($_SESSION['artist_id']) || !isset($_SESSION['contactno'])) {
    header("Location: home.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Leave Feature - Coming Soon</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Pacifico&family=Roboto:wght@400;500;700&family=Lato:wght@400;700&display=swap" rel="stylesheet" />

    <!-- Remix Icon -->
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.0.0/fonts/remixicon.css" rel="stylesheet" />

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Roboto', sans-serif;
            background-color: #fff0f6;
            color: #333;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        .navbar {
            position: fixed;
            top: 20px;
            left: 50%;
            transform: translateX(-50%);
            width: 90%;
            background: #ffffff;
            border-radius: 30px;
            box-shadow: 0 12px 25px rgba(255, 105, 180, 0.15);
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 40px;
            z-index: 999;
            transition: all 0.3s ease;
        }

        .logo {
            font-family: 'Pacifico', cursive;
            color: #FF69B4;
            font-size: 2rem;
        }

        .nav-links {
            display: flex;
            gap: 30px;
        }

        .nav-links a {
            font-family: 'Lato', sans-serif;
            font-size: 1rem;
            color: #555;
            padding: 10px 20px;
            border-radius: 25px;
            transition: all 0.3s ease;
        }

        .nav-links a:hover {
            background-color: #FF69B4;
            color: #fff;
        }

        .coming-soon-container {
            margin-top: 150px;
            padding: 40px;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
            background: #fff;
            border-radius: 25px;
            box-shadow: 0 12px 25px rgba(255, 105, 180, 0.1);
            text-align: center;
        }

        .coming-soon-container h2 {
            font-family: 'Playfair Display', serif;
            color: #FF69B4;
            font-size: 2.5rem;
            margin-bottom: 10px;
        }

        .coming-soon-container p {
            font-family: 'Lato', sans-serif;
            color: #555;
            font-size: 1.1rem;
            margin-bottom: 30px;
        }

        .coming-soon-icon {
            font-size: 5rem;
            color: #FF69B4;
            margin-bottom: 20px;
        }

        @media (max-width: 768px) {
            .navbar {
                flex-direction: column;
                gap: 15px;
                padding: 20px;
            }

            .nav-links {
                flex-direction: column;
                gap: 15px;
            }

            .coming-soon-container {
                padding: 20px;
                width: 90%;
            }
        }
    </style>
</head>

<body>

    <!-- Navigation Bar -->
    <div class="navbar">
        <div class="logo">Glossify</div>

        <div class="nav-links">
            <a href="dashboard.php">Dashboard</a>
            <a href="products.php">Product</a>
            <a href="#">Appointments</a>
            <a href="leave.php" class="active">Leave</a>
            <a href="profile.php">Profile</a>
            <a href="logout.php" class="logout-link">
                <svg xmlns="http://www.w3.org/2000/svg" height="24" width="24" fill="#FF69B4" style="vertical-align: middle; margin-right: 8px;">
                    <path d="M16 13v-2H7V8l-5 4 5 4v-3Zm4-11H8a2 2 0 0 0-2 2v5h2V4h12v16H8v-5H6v5a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V4a2 2 0 0 0-2-2Z" />
                </svg>
                Logout
            </a>
        </div>
    </div>

    <!-- Coming Soon Message -->
    <div class="coming-soon-container">
        <i class="ri-time-line coming-soon-icon"></i>
        <h2>Leave Feature Coming Soon!</h2>
        <p>We're working on adding leave management to your dashboard. Stay tuned for future updates!</p>
    </div>

</body>

</html>