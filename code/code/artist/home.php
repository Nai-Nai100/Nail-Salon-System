<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'C:/xampp/htdocs/glossify/code/code/vendor/autoload.php';  // Make sure this file exists!

session_start();
require 'db.php'; // Your database connection

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['send_otp'])) {
    $email = trim(mysqli_real_escape_string($mysql, $_POST['email']));

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Invalid email format!";
    } else {
        // Fetch artist email from the database
        $q = "SELECT * FROM tbl_artist WHERE email='$email'";
        $res = mysqli_query($mysql, $q);

        if (mysqli_num_rows($res) > 0) {
            $artist = mysqli_fetch_assoc($res);
            $otp = rand(1000, 9999);
            $update = "UPDATE tbl_artist SET otp='$otp', otp_created_at=NOW() WHERE email='$email'";
            mysqli_query($mysql, $update);


            // Store in session
            $_SESSION['email'] = $email;
            $_SESSION['aid'] = $artist['aid'];

            // Send Email
            $mail = new PHPMailer(true);

            try {
                // SMTP Settings
                $mail->isSMTP();
                $mail->Host = 'smtp.gmail.com';
                $mail->SMTPAuth = true;
                $mail->Username = 'glossify662@gmail.com';
                $mail->Password = 'xahj iirn bscs faik';
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                $mail->Port = 587;

                // Email Content
                $mail->setFrom('glossify662@gmail.com', 'Glossify');
                $mail->addAddress($email);
                $mail->Subject = "Your OTP Code";
                $mail->Body = "Your OTP is: $otp";

                $mail->send();
                $message = "OTP sent successfully!";
            } catch (Exception $e) {
                $message = "Failed to send OTP! Error: " . $mail->ErrorInfo;
            }
        } else {
            $message = "Email not registered!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Login with OTP</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Pacifico&family=Roboto&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Roboto', sans-serif;
            background-color: #ffeef4;
            margin: 0;
            padding: 0;
        }

        /* Modal styling */
        .modal {
            display: block;
            /* Always show on load */
            position: fixed;
            z-index: 9999;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background-color: rgba(0, 0, 0, 0.6);
        }

        .modal-content {
            background-color: #fff;
            margin: 10% auto;
            padding: 30px;
            border-radius: 20px;
            width: 350px;
            box-shadow: 0 8px 20px rgba(255, 105, 180, 0.3);
            text-align: center;
            animation: popIn 0.5s ease;
        }

        .modal-content h2 {
            font-family: 'Pacifico', cursive;
            color: #FF69B4;
            margin-bottom: 20px;
        }

        .modal-content input[type="email"] {
            width: 90%;
            padding: 12px;
            margin: 10px 0;
            border-radius: 50px;
            border: 2px solid #ffb6c1;
            background-color: #fff0f6;
            font-size: 1rem;
        }

        .modal-content button {
            width: 100%;
            padding: 12px;
            background-color: #FF69B4;
            color: #fff;
            border: none;
            border-radius: 50px;
            font-size: 1rem;
            cursor: pointer;
            margin-top: 10px;
            font-family: 'Pacifico', cursive;
            transition: all 0.3s ease;
        }

        .modal-content button:hover {
            background-color: #e05d9c;
        }

        .close-btn {
            background-color: #ccc !important;
            margin-top: 15px;
        }

        .otp-message {
            color: #d63384;
            font-size: 1rem;
            margin-top: 20px;
        }

        @keyframes popIn {
            0% {
                transform: scale(0.8);
                opacity: 0;
            }

            80% {
                transform: scale(1.05);
                opacity: 1;
            }

            100% {
                transform: scale(1);
            }
        }
    </style>
</head>

<body>
    <!-- OTP Modal -->
    <div id="otpModal" class="modal">
        <div class="modal-content">
            <h2>Artist Login</h2>

            <?php if (empty($message)) { ?>
                <!-- Only show this if OTP is NOT generated yet -->
                <form method="POST" action="">
                    <label for="contactno">Email Adressed:</Address>:</label><br>
                    <input type="email" name="email" id="email" placeholder="Enter Email Adress" required><br>
                    <button type="submit" name="send_otp">Send OTP</button>
                </form>
            <?php } ?>

            <?php if (!empty($message)) { ?>
                <!-- Show OTP message and Done button after OTP is generated -->
                <div class="otp-message"><?php echo $message; ?></div>

                <form action="otpverify.php" method="GET">
                    <button type="submit" class="done-btn">Done</button>
                </form>
            <?php } ?>

            <button class="close-btn" onclick="closeModal()">Close</button>
        </div>
    </div>

    <script>
        function closeModal() {
            document.getElementById('otpModal').style.display = 'none';
        }
    </script>


</body>

</html>