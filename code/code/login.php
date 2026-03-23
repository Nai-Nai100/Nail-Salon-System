<?php
session_start();
require 'db.php';

if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $pwd = $_POST['pwd'];
    $captcha = $_POST['captcha'];

    if ($captcha !== $_SESSION["captcha_code"]) {
        $_SESSION['alert'] = [
            'icon' => 'error',
            'title' => 'CAPTCHA Incorrect!',
            'text' => 'Please try again.'
        ];
        header("Location: login.php");
        exit();
    }

    $stmt = $mysql->prepare("SELECT user_id, email, password FROM tbl_user WHERE email = ?");
    if (!$stmt) {
        die("SQL error: " . $mysql->error);
    }

    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        if (password_verify($pwd, $row['password'])) {
            $_SESSION["user_id"] = $row['user_id']; // Set session

            if (isset($_POST['remember'])) {
                setcookie("cemail", $email, time() + 7 * 24 * 60 * 60, "/");
            }

            $_SESSION['alert'] = [
                'icon' => 'success',
                'title' => 'Login Successful!',
                'text' => 'Welcome back!',
                'redirect' => 'home.php'
            ];
        } else {
            $_SESSION['alert'] = [
                'icon' => 'error',
                'title' => 'Invalid Credentials!',
                'text' => 'Incorrect email or password.'
            ];
        }
    } else {
        $_SESSION['alert'] = [
            'icon' => 'error',
            'title' => 'Invalid Credentials!',
            'text' => 'Incorrect email or password.'
        ];
    }

    header("Location: login.php");
    exit();
}

?>



<!-- Include SweetAlert -->



<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nail Salon Management System</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Pacifico&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert2/11.10.5/sweetalert2.all.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.5.0/fonts/remixicon.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            <?php if (isset($_SESSION['alert'])) : ?>
                Swal.fire({
                    icon: "<?php echo $_SESSION['alert']['icon']; ?>",
                    title: "<?php echo $_SESSION['alert']['title']; ?>",
                    text: "<?php echo $_SESSION['alert']['text']; ?>",
                    confirmButtonColor: "#FF69B4"
                }).then(() => {
                    <?php if (isset($_SESSION['alert']['redirect'])) : ?>
                        window.location.href = "<?php echo $_SESSION['alert']['redirect']; ?>";
                    <?php endif; ?>
                });
                <?php unset($_SESSION['alert']); ?>
            <?php endif; ?>
        });
    </script>


    <style>
        body {
            background-color: #FFF5F7;
            font-family: 'Playfair Display', serif;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }

        .form {
            width: 100%;
            max-width: 420px;
            background: white;
            padding: 2rem;
            border-radius: 12px;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }

        h2 {
            text-align: center;
            font-family: 'Pacifico', cursive;
            font-size: 2rem;
            color: #FF69B4;
            margin-bottom: 1.5rem;
        }

        .form-group {
            margin-bottom: 1rem;
        }

        .input-wrapper {
            position: relative;
            width: 100%;
        }

        .input-icon {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #9CA3AF;
            font-size: 18px;
        }

        input {
            width: 80%;
            padding: 12px 42px;
            border: 1px solid #E5E7EB;
            border-radius: 8px;
            font-size: 14px;
            transition: border 0.3s ease;
        }

        .show-password {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #9CA3AF;
        }

        label {
            font-size: 14px;
            color: #4B5563;
        }

        .captcha-img {
            display: block;
            margin: 10px 0;
            border-radius: 5px;
            width: 100%;
            max-width: 150px;
        }

        .form-group-inline {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
        }

        .custom-checkbox {
            width: 18px;
            height: 18px;
            border: 2px solid #E5E7EB;
            border-radius: 4px;
            display: inline-block;
        }

        .text-sm {
            font-size: 0.875rem;
            color: #4B5563;
        }

        .text-primary {
            font-size: 0.875rem;
            color: #FF69B4;
            text-decoration: none;
            font-weight: 600;
        }

        .btn-primary {
            width: 100%;
            padding: 12px;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            transition: background-color 0.2s;
            border: none;
            background-color: #FF69B4;
            color: white;
            font-weight: bold;
        }
    </style>

</head>

<body>

    <form id="loginForm" class="form" method="post">

        <h2>Login</h2>

        <div class="form-group">
            <div class="input-wrapper">
                <i class="ri-user-line input-icon"></i>
                <input type="email" name="email" placeholder="Email Address" required>
            </div>
        </div>

        <div class="form-group">
            <div class="input-wrapper">
                <i class="ri-lock-line input-icon"></i>
                <input type="password" name="pwd" placeholder="Password" required>
                <div class="show-password">
                    <i class="ri-eye-line"></i>
                </div>
            </div>
        </div>

        <!-- CAPTCHA -->
        <div class="form-group">
            <label>Enter the text from the Captcha:</label>
            <img src="captcha.php" alt="CAPTCHA" class="captcha-img">
            <input type="text" name="captcha" placeholder="Enter CAPTCHA" required>
        </div>

        <div class="form-group-inline">
            <!-- <label>
                <input type="checkbox" name="remember" style="display: none;">
                <div class="custom-checkbox"></div>
                <span class="text-sm">Remember me</span>
            </label> -->
            <a href="forgotpwd.php" class="text-primary">Forgot Password?</a>
        </div>

        <button type="submit" name="login" class="btn-primary">Login</button>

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
    </script>

</body>

</html>