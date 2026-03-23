<?php
session_start();
require 'db.php';

$message = "";

// Get email from session
$email = $_SESSION['email'] ?? "";

// Check if email exists
if (empty($email)) {
    header("Location: home.php");
    exit;
}

// Sanitize and validate email
$email = trim(mysqli_real_escape_string($mysql, $email));

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['verify_otp'])) {
    $entered_otp = trim(mysqli_real_escape_string($mysql, $_POST['otp']));

    // Validate OTP (4-digit numeric)
    if (!preg_match('/^[0-9]{4}$/', $entered_otp)) {
        $message = "Invalid OTP format!";
    } else {
        // Fetch OTP and timestamp from the database
        $query = "SELECT * FROM tbl_artist WHERE email='$email'";
        $result = mysqli_query($mysql, $query);

        if ($result && mysqli_num_rows($result) > 0) {
            $artist = mysqli_fetch_assoc($result);
            $db_otp = $artist['otp'];
            $otp_time = strtotime($artist['otp_created_at']);

            // Check if OTP matches
            if ($entered_otp === $db_otp) {
                // Check OTP expiry (5 minutes)
                if (time() - $otp_time > 300) {  // 300 seconds = 5 minutes
                    $message = "OTP expired! Please request a new one.";
                } else {
                    // OTP verified - Set session and redirect
                    $_SESSION['aid'] = $artist['aid'];

                    // Clear OTP after successful verification
                    $clear_otp = "UPDATE tbl_artist SET otp=NULL, otp_created_at=NULL WHERE email='$email'";
                    mysqli_query($mysql, $clear_otp);

                    header("Location: dashboard.php");
                    exit;
                }
            } else {
                $message = "Invalid OTP!";
            }
        } else {
            $message = "Email not found!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Verify OTP</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Pacifico&family=Roboto&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Roboto', sans-serif;
            background-color: #ffeef4;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
            margin: 0;
        }

        .container {
            background-color: #fff;
            padding: 40px 35px;
            border-radius: 25px;
            box-shadow: 0 12px 25px rgba(255, 105, 180, 0.25);
            width: 400px;
            text-align: center;
        }

        h2 {
            font-family: 'Pacifico', cursive;
            color: #FF69B4;
            margin-bottom: 25px;
        }

        p {
            color: #d63384;
            font-size: 1rem;
            margin-bottom: 25px;
        }

        input[type="text"] {
            width: 90%;
            padding: 12px;
            margin-bottom: 20px;
            border-radius: 50px;
            border: 2px solid #ffb6c1;
            background-color: #fff0f6;
            font-size: 1rem;
            outline: none;
            transition: all 0.3s ease;
            box-shadow: inset 0 2px 5px rgba(255, 105, 180, 0.1);
        }

        input[type="text"]:focus {
            border-color: #FF69B4;
            background-color: #ffe6f0;
        }

        button {
            width: 100%;
            padding: 14px;
            background-color: #FF69B4;
            color: #fff;
            border: none;
            border-radius: 50px;
            font-size: 1.1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            font-family: 'Pacifico', cursive;
            box-shadow: 0 8px 15px rgba(255, 105, 180, 0.2);
        }

        button:hover {
            background-color: #e05d9c;
            transform: translateY(-3px);
        }

        .message {
            margin-top: 15px;
            color: red;
            font-weight: 500;
        }

        .back-btn {
            display: inline-block;
            margin-top: 20px;
            color: #FF69B4;
            text-decoration: none;
            font-family: 'Pacifico', cursive;
        }

        .back-btn:hover {
            color: #e05d9c;
        }
    </style>
</head>

<body>

    <div class="container">
        <h2>Verify OTP</h2>
        <p>OTP sent to: <strong><?php echo htmlspecialchars($email); ?></strong></p>

        <form method="POST">
            <input type="text" name="otp" placeholder="Enter OTP" required>
            <button type="submit" name="verify_otp">Verify OTP</button>
        </form>

        <?php if (!empty($message)) { ?>
            <div class="message"><?php echo $message; ?></div>
        <?php } ?>

        <a href="home.php" class="back-btn">← Back to Login</a>
    </div>

</body>

</html>