<?php
require 'db.php';

// Authentication check
if (!isset($_SESSION['aid']) || !isset($_SESSION['email'])) {
    header("Location: home.php");
    exit;
}

$aid = $_SESSION['aid'];
$email = $_SESSION['email'];

$q = "SELECT artist_name FROM tbl_artist WHERE aid='$aid'";
$res = mysqli_query($mysql, $q);

if (!$res || mysqli_num_rows($res) === 0) {
    session_destroy();
    header("Location: home.php");
    exit;
}
$r = mysqli_fetch_assoc($res);
$name = $r['artist_name'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Pacifico&family=Roboto:wght@400;500;700&family=Lato:wght@400;700&display=swap" rel="stylesheet" />

    <!-- Remix Icon for icons -->
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.0.0/fonts/remixicon.css" rel="stylesheet" />
    <style>
        /* Reset */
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
        .profile span {
            display: inline-block;
            margin-left: 12px;
            font-family: 'Roboto', sans-serif;
            /* Or 'Playfair Display' for an elegant serif */
            font-size: 18px;
            color: #333;
            /* Dark text for readability */
            font-weight: 600;
            /* Bold for emphasis */
            letter-spacing: 0.5px;
            /* A bit of spacing for readability */
            transition: color 0.3s ease;
            /* Smooth transition on hover */
        }

        .profile span:hover {
            color: #FF69B4;
            /* Pink color on hover to match your theme */
        }
    </style>
</head>

<body>
    <div class="navbar">
        <div class="logo">Glossify</div>

        <div class="nav-links">
            <a href="dashboard.php">Dashboard</a>
            <a href="presson.php">Product</a>
            <a href="appointment.php">Appointments</a>
            <a href="leave.php">Leave</a>
            <a href="profile.php">Profile</a>
            <a href="logout.php" class="logout-link">
                <svg xmlns="http://www.w3.org/2000/svg" height="24" width="24" fill="#FF69B4" style="vertical-align: middle; margin-right: 8px;">
                    <path d="M16 13v-2H7V8l-5 4 5 4v-3Zm4-11H8a2 2 0 0 0-2 2v5h2V4h12v16H8v-5H6v5a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V4a2 2 0 0 0-2-2Z" />
                </svg>
                Logout
            </a>
        
    </div>
    <div class="profile">
            <!-- <img src="/aicode/admin/profilepicartist/  <?php echo $pp; ?>" alt="Artist Profile" />-->
            <span><?php echo $name; ?></span>
        </div>
        </div>
</body>

</html>