<?php
session_start();
// Check if user is logged in
$isLoggedIn = isset($_SESSION['user_id']);
$userId = $_SESSION['user_id'] ?? null;

require 'db.php';



$uid = $_SESSION['user_id'];

if (isset($_POST['submit'])) {
    $content = $_POST['content'];
    $date = $_POST['date'];
    
    $q = "INSERT INTO tbl_feedback (user_id, content, date) VALUES (?, ?, ?)";
    $stmt = mysqli_prepare($mysql, $q);
    mysqli_stmt_bind_param($stmt, "iss", $uid, $content, $date);
    $res = mysqli_stmt_execute($stmt);

    if ($res) {
        header("Location: feedback.php");
        exit();
    } else {
        echo "<script>alert('Error: " . mysqli_error($mysql) . "');</script>";
    }
    mysqli_stmt_close($stmt);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Feedback</title>
    <link href="https://fonts.googleapis.com/css2?family=:Lato&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.5.0/fonts/remixicon.css" rel="stylesheet">
    <link rel="stylesheet" href="comman.css">
    <link rel="stylesheet" href="dropdown.css">
    <style>
                .nav {
            background-color: white;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
            position: fixed;
            width: 95%;
            left: 50%;
            transform: translateX(-50%);
            z-index: 50;
            top: 0;
            border-radius: 20px;
            padding: 10px 0;
            /* Added padding for consistency */
        }

        .nav-container {
            max-width: 100%;
            padding: 0 1rem;
            width: 100%;
        }

        .nav-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            /* Ensures items align properly */
            height: 3rem;
            width: 95%;
        }

        .nav-logo {
            display: flex;
            align-items: center;
            margin-left: 20px;
        }

        .logo-text {
            font-size: 1.8rem;
            font-family: 'Pacifico', cursive;
            color: #FF69B4;
        }

        .nav-links {
            display: flex;
            gap: 15px;
            align-items: center;
            /* Ensures links align properly */
        }

        .nav-link {
            text-decoration: none;
            font-family: 'Playfair Display', sans-serif;
            font-size: 1rem;
            color: #333;
            padding: 8px 12px;
            transition: all 0.3s ease;
        }

        .nav-icons {
            margin-right: 50px;
        }

        .logo-text {
            font-size: 1.5rem;
            font-family: 'Pacifico';
            color: #FF69B4;
        }

        .nav-links {
            display: none;
        }

        @media (min-width: 768px) {
            .nav-links {
                display: flex;
                align-items: center;
                gap: 2rem;
            }
        }

        .nav-link {
            padding: 0.5rem 0.75rem;
            color: #4b5563;
            text-decoration: none;
            transition: color 0.2s;
        }

        .nav-link:hover {
            color: #FF69B4;
        }

        .nav-link.active {
            color: #FF69B4;
            border-bottom: 2px solid #FF69B4;
        }

        .nav-icons {
            display: flex;
            align-items: center;
            gap: 1rem;

        }

        .icon-button {
            width: 2.5rem;
            height: 2.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: white;
            border-radius: 25%;
        }

        .icon-button i {
            color: #4b5563;

        }

        body {
            font-family: 'Lato';
            background-color: #fce4ec;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .container {
            background: #ffffff;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            width: 400px;
            text-align: left;
        }

        h2 {
            color: #df7ea1;
        }

        label {
            
            display: block;
            margin-top: 10px;
        }

        input,
        select,
        textarea {
            width: 100%;
            padding: 10px;
            margin-top: 0px;
            margin-bottom: 5px;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-sizing: border-box;
            font-family: 'Lato';
        }

        .submit {
            width: 100%;
            padding: 10px;
            background-color: #FF69B4;
            border: none;
            color: white;
            font-size: 16px;
            border-radius: 5px;
            cursor: pointer;
            margin-top: 10px;
        }

        .submit:hover {
            background-color: rgba(255, 105, 180, 0.9);
        }
    </style>
</head>

<body>
<nav class="nav">
        <div class="nav-container">
            <div class="nav-content">
                <div class="nav-logo">
                    <span class="logo-text">Glossify</span>
                </div>
                <div class="nav-links">
                    <a href="home.php" class="nav-link ">Home</a>
                    <a href="service.php" class="nav-link">Services</a>
                    <a href="" class="nav-link">After care</a>
                    <a href="" class="nav-link">Artist work</a>
                    <a href="shop.php" class="nav-link ">Shop</a>
                    <a href="bookapp.php" class="nav-link">Book Now</a>
                    <a href="contactus.php" class="nav-link">Contact</a>

                    <?php if (!$isLoggedIn): ?>
                        <a href="login.php" class="nav-link">Log in</a>
                        <a href="reg.php" class="nav-link">Registration</a>
                        <a href="artist/home.php" class="nav-link">For Artist Only</a>
                    <?php endif; ?>

                </div>
                <?php if ($isLoggedIn): ?>
                    <div class="nav-icons">
                        <button class="icon-button">
                            <a href="cart.php"><i class="ri-shopping-cart-line"></i></a>
                        </button>
                        <div class="dropdown">
                            <button class="icon-button" onclick="toggleDropdown()">
                                <i class="ri-user-line"></i>
                            </button>
                            <div class="dropdown-content" id="dropdownContent">
                                <a href="profile.php">Profile</a>
                                <a href="listapp.php">Appointments</a>
                                <a href="orderhistory.php">Order</a>
                                <a href="feedback.php">Feedback</a>
                                <a href="logout.php">Logout</a>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <div class="container">
        <h2>Share Your Feedback</h2>
        <form action="feedback.php" method="post" enctype="multipart/form-data">
            <label for="content">Content:</label>
            <textarea id="content" name="content" rows="3" required></textarea>

            <label for="date">Date:</label>
            <input type="date" name="date" required>

            <button class="submit" type="submit" name="submit">Submit Feedback</button>
        </form>
    </div>
    <script src="dropdwon.js"></script>
</body>

</html>