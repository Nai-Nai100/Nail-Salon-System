<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require 'db.php'; // Ensure no output before this

if (!$mysql) {
    die("Database connection failed: " . mysqli_connect_error());
}

// Initialize message for feedback
$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['register'])) {
    $name = mysqli_real_escape_string($mysql, $_POST['fullName']);
    $email = mysqli_real_escape_string($mysql, $_POST['email']);
    $add = mysqli_real_escape_string($mysql, $_POST['add']);
    $cno = mysqli_real_escape_string($mysql, $_POST['cno']);
    $password = $_POST['password'];
    $confirmPassword = $_POST['confirmPassword'];
    $sq = mysqli_real_escape_string($mysql, $_POST['securityQuestion']);
    $sa = mysqli_real_escape_string($mysql, $_POST['securityAnswer']);
    $passkey = $_POST['passkey'];
    $reg_date = date("Y-m-d H:i:s");
    $pp = $_FILES['pp']['name'];
    $location = $_FILES['pp']['tmp_name'];

    // Validate passkey (6 digits)
    if (!preg_match('/^\d{6}$/', $passkey)) {
        $message = "Passkey must be exactly 6 digits.";
    } elseif ($password !== $confirmPassword) {
        $message = "Passwords do not match.";
    } else {
        // Hash the password after validation
        $pwd = password_hash($password, PASSWORD_DEFAULT);

        $target_dir = "profilepic/";
        $target_file = $target_dir . basename($pp);

        // Ensure the correct table column names
        $q = "INSERT INTO tbl_user (uname, email, password, address, contactno, security_question, security_answer, pro_pic, date, passkey) 
              VALUES ('$name', '$email', '$pwd', '$add', '$cno', '$sq', '$sa', '$pp', '$reg_date', '$passkey')";

        if (mysqli_query($mysql, $q)) {
            if (move_uploaded_file($location, $target_file)) {
                echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>";
                echo "<script>
                        document.addEventListener('DOMContentLoaded', function() {
                            Swal.fire({
                                icon: 'success',
                                title: 'Registered Successfully',
                                text: 'Welcome to Glossify!!.',
                                confirmButtonText: 'OK'
                            }).then(() => { window.location.href = 'login.php'; });
                        });
                      </script>";
                die(); // Prevents further execution
            } else {
                $message = "Failed to upload profile picture.";
            }
        } else {
            $message = "Database error: " . mysqli_error($mysql); // Debugging error message
        }
    }
}

if ($message) {
    echo "<script>alert('$message');</script>";
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nail Salon Management System</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Pacifico&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.5.0/fonts/remixicon.css" rel="stylesheet">
    <link rel="stylesheet" href="login.css">
    <link rel="stylesheet" href="comman.css">
</head>

<body>
    <form action="" method="post" enctype="multipart/form-data">
        <div class="form-container" style="min-height: 90vh;">
            <div class="form-box">
                <div class="header">
                    <h1 class="logo">Glossify</h1>
                    <p class="welcome-text">Welcome to Nail Salon</p>
                </div>

                <form id="registerForm" class="form visible">
                    <div class="form-group">
                        <div class="input-wrapper">
                            <i class="ri-user-line input-icon"></i>
                            <input type="text" placeholder="Full Name" class="input" name="fullName">
                        </div>
                    </div>

                    <div class="form-group">
                        <div class="input-wrapper">
                            <i class="ri-mail-line input-icon"></i>
                            <input type="email" placeholder="Email Address" class="input" name="email">
                        </div>
                    </div>

                    <div class="form-group">
                        <div class="input-wrapper">
                            <i class="ri-phone-line input-icon"></i>
                            <input type="text" placeholder="Contact Number" class="input" name="cno">
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="input-wrapper">
                            <i class="ri-home-line input-icon"></i>
                            <textarea placeholder="Adress" class="input" name="add"></textarea>
                        </div>
                    </div>

                    <div class="form-group">
                        <div class="input-wrapper">
                            <i class="ri-lock-line input-icon"></i>
                            <input type="password" placeholder="Create Password" class="input" name="password">
                            <div class="show-password">
                                <i class="ri-eye-line"></i>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <div class="input-wrapper">
                            <i class="ri-lock-line input-icon"></i>
                            <input type="password" placeholder="Confirm Password" class="input" name="confirmPassword">
                            <div class="show-password">
                                <i class="ri-eye-line"></i>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <div class="input-wrapper">
                            <i class="ri-lock-line input-icon"></i>
                            <select class="input" name="securityQuestion" style="width: 114%;">
                                <option value="" disabled selected>Select a Security Question</option>
                                <option value="What is your bestfriend name?">What is your bestfriend name?</option>
                                <option value="What is your pet's name?">What is your pet's name?</option>
                                <option value="What is your teachers name?">What is your teachers name?</option>
                            </select>
                        </div>
                    </div>


                    <div class="form-group">
                        <div class="input-wrapper">
                            <i class="ri-lock-line input-icon"></i>
                            <input type="text" placeholder="Security Answer" class="input" name="securityAnswer">

                        </div>
                    </div>
                    <div class="form-group">
                        <div class="file-upload-wrapper">
                            <label for="pp" class="file-upload-label">Choose Profile Picture</label>
                            <input type="file" name="pp" id="pp" class="file-upload-input">
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="input-wrapper">
                            <input type="text" id="passkey" placeholder="Enter 6-digit Passkey" class="input" name="passkey" pattern="\d{6}" required>
                        </div>
                        <span id="passkey-error" style="color: red; font-size: 12px; display: none;">Passkey must be exactly 6 digits.</span>
                    </div>
                    <button type="submit" class="btn btn-primary" name="register">Register</button>
                </form>


            </div>
        </div>
    </form>
    <script>
        document.querySelectorAll('.show-password').forEach(toggle => {
            toggle.addEventListener('click', function() {
                const input = this.previousElementSibling;
                const icon = this.querySelector('i');
                if (input.type === 'password') {
                    input.type = 'text';
                    icon.classList.replace('ri-eye-line', 'ri-eye-off-line');
                } else {
                    input.type = 'password';
                    icon.classList.replace('ri-eye-off-line', 'ri-eye-line');
                }
            });
        });
        document.getElementById('passkey').addEventListener('input', function() {
            const passkeyInput = this.value;
            const errorMessage = document.getElementById('passkey-error');

            if (!/^\d{6}$/.test(passkeyInput)) {
                errorMessage.style.display = 'block';
            } else {
                errorMessage.style.display = 'none';
            }
        });
    </script>
</body>

</html>