<?php
session_start();
require 'db.php';

// Authentication check
if (!isset($_SESSION['aid']) || !isset($_SESSION['email'])) {
    header("Location: home.php");
    exit;
}

$aid = $_SESSION['aid'];
$email = $_SESSION['email'];

$q = "SELECT artist_name , pro_pic FROM tbl_artist WHERE email='$email'";
$res = mysqli_query($mysql, $q);

if (!$res || mysqli_num_rows($res) === 0) {
    session_destroy();
    header("Location: home.php");
    exit;
}
$r = mysqli_fetch_assoc($res);
$pp = $r['pro_pic'];
$name = $r['artist_name'];
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Artist Dashboard</title>

    <!-- Google Fonts -->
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

        /* Dashboard Section */
        .dashboard-container {
            margin-top: 120px;
            padding: 40px;
            max-width: 1200px;
            margin-left: auto;
            margin-right: auto;
        }

        .dashboard-header {
            margin-bottom: 30px;
        }

        .dashboard-header h2 {
            font-family: 'Pacifico', cursive;
            color: #FF69B4;
            font-size: 2.5rem;
            margin-bottom: 10px;
        }

        .dashboard-header p {
            font-family: 'Lato', sans-serif;
            color: #555;
            font-size: 1rem;
        }

        .dashboard-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
        }

        .card {
            background-color: #ffffff;
            width:70%;
            border-radius: 25px;
            box-shadow: 0 12px 25px rgba(255, 105, 180, 0.1);
            padding: 30px 25px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            transition: all 0.3s ease;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(255, 105, 180, 0.2);
        }

        .card-icon {
            font-size: 2.5rem;
            color: #FF69B4;
            margin-bottom: 20px;
        }

        .card h3 {
            font-family: 'Lato', sans-serif;
            font-size: 1.3rem;
            color: #333;
            margin-bottom: 10px;
        }

        .card p {
            font-family: 'Lato', sans-serif;
            color: #777;
            font-size: 0.95rem;
        }

        /* Responsive */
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

            .dashboard-container {
                padding: 20px;
            }
        }

        .logout-link {
            font-family: 'Lato', sans-serif;
            font-size: 1rem;
            color: #555;
            padding: 10px 20px;
            border-radius: 25px;
            display: flex;
            align-items: center;
            transition: all 0.3s ease;
        }

        .logout-link:hover {
            background-color: #FF69B4;
            color: #fff;
        }

        .logout-link:hover svg {
            fill: #fff;
        }
    </style>
</head>

<body>

    <!-- Navigation Bar -->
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

    <!-- Dashboard Content -->
    <div class="dashboard-container">
        <div class="dashboard-header">
            <h2>Welcome Back!</h2>
            <p>Manage your appointments, profile, and view your reports here.</p>
        </div>

        <div class="dashboard-cards">
        <a href="appointment.php" style="text-decoration: none; color: inherit;">
            <div class="card">
                <i class="ri-calendar-check-line card-icon"></i>
                <h3>My Appointments</h3>
                <p>Check and manage all your upcoming and past appointments.</p>
            </div>
    </a>
            
            <a href="editprofile.php" style="text-decoration: none; color: inherit;">
                <div class="card">
                     <i class="ri-user-settings-line card-icon"></i>
                    <h3>Edit Profile</h3>
                    <p>Keep your information updated for better client communication.</p>
                 </div>
            </a>
        </div>
    </div>

</body>

</html>
<!-- <?php
        echo $pp;
        ?> -->