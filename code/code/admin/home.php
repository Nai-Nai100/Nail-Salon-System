<?php
if (isset($_POST['login'])) {
    session_start();
    require 'db.php';

    $uname = mysqli_real_escape_string($mysql, $_POST['uname']);
    $pwd = mysqli_real_escape_string($mysql, $_POST['pwd']);

    $q = "SELECT id, name, password FROM admin WHERE name='$uname' AND password='$pwd'";
    $res = mysqli_query($mysql, $q) or die("Error in query");

    if (mysqli_num_rows($res) > 0) {
        $row = mysqli_fetch_assoc($res);
        $_SESSION["admin_id"] = $row['id'];

        if (isset($_POST['remember'])) {
            setcookie("cuname", $uname, time() + (7 * 24 * 60 * 60));
            setcookie("cpwd", $pwd, time() + (7 * 24 * 60 * 60));
        }

        header("Location: dashboard.php");
        exit();
    } else {
        // Redirect back to login with error query
        header("Location: home.php?error=invalid");
        exit();
    }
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
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="home.css">
    <link rel="stylesheet" href="comman.css">
</head>

<body>
    <div class="form-container">
        <div class="form-box">
            <div class="header">
                <h1 class="logo">Glossify</h1>
                <p class="welcome-text">Welcome Admin World!!</p>
            </div>

            <form id="loginForm" class="form visible" method="post">
                <div class="form-group">
                    <div class="input-wrapper">
                        <i class="ri-user-line input-icon"></i>
                        <input type="text" name="uname" placeholder="Usename" class="input">
                    </div>
                </div>

                <div class="form-group">
                    <div class="input-wrapper">
                        <i class="ri-lock-line input-icon"></i>
                        <input type="password" name="pwd" placeholder="Password" class="input">
                        <div class="show-password">
                            <i class="ri-eye-line"></i>
                        </div>
                    </div>
                </div>

                <div class="form-group" style="display: flex; justify-content: space-between; align-items: center;">
                    <!-- <label class="checkbox-wrapper">
                        <input type="checkbox" name="remember" class="hidden">
                        <div class="custom-checkbox"></div>
                        <span class="text-sm text-gray-600" style="margin-left: 8px;">Remember me</span>
                    </label> -->
                </div>

                <button type="submit" name="login" class="btn btn-primary">Login</button>

            </form>


        </div>
    </div>

    <script>
        // Password toggle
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

        // Form validation
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            const uname = this.uname.value.trim();
            const pwd = this.pwd.value.trim();

            if (!uname || !pwd) {
                e.preventDefault();
                Swal.fire({
                    icon: 'warning',
                    title: 'Missing Fields',
                    text: 'Please fill in both username and password.'
                });
            }
        });

        // Show error from PHP via query string
        const urlParams = new URLSearchParams(window.location.search);
        if (urlParams.get('error') === 'invalid') {
            Swal.fire({
                icon: 'error',
                title: 'Login Failed',
                text: 'Invalid Credentials!',
                text: 'Invalid username or password!'
            });
        }
    </script>

</body>

</html>
