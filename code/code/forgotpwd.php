<?php
session_start(); // Start the session at the top!
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="fg.css">
    <title>Forgot Password</title> <!-- fixed typo: Forgaet -> Forgot -->

    <style>
        /* Optional in case fg.css isn't styled */
        body {
            font-family: 'Roboto', sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f9fafb;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .login-box {
            background-color: #ffffff;
            padding: 2rem;
            width: 400px;
            border-radius: 16px;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        .login-header header {
            font-family: 'Playfair Display', serif;
            color: #FF69B4;
            font-size: 2rem;
            margin-bottom: 1.5rem;
        }

        .input-box {
            margin-bottom: 1rem;
        }

        .input-field {
            width: 90%;
            padding: 0.75rem 1rem;
            border: 1px solid #ddd;
            border-radius: 0.75rem;
            font-size: 1rem;
        }

        .submit-btn {
            width: 100%;
            padding: 0.75rem 1rem;
            background-color: #FF69B4;
            color: white;
            border: none;
            border-radius: 0.75rem;
            cursor: pointer;
            font-size: 1rem;
            transition: background-color 0.3s ease;
        }

        .submit-btn:hover {
            background-color: #e05d9c;
        }
    </style>
</head>

<body>

    <form action="" method="post" id="forgotForm">
        <div class="login-box">
            <div class="login-header">
                <header>Get Your Password</header>
            </div>

            <div class="input-box">
                <input type="text" class="input-field" placeholder="Enter your email" autocomplete="off" name="email" id="email" required>
            </div>

            <button type="submit" name="submit" class="submit-btn">Next</button>
        </div>
    </form>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('forgotForm');

            form.addEventListener('submit', function(event) {
                const username = document.getElementById('email').value.trim();

                if (email === '') {
                    event.preventDefault();
                    alert('Please enter your email.');
                } else {
                    // You can show a loading message or animation here if needed.
                }
            });
        });
    </script>

</body>

</html>

<?php
if (isset($_POST['submit'])) {
    require 'db.php'; // In case you need to check the username exists!

    $email = trim($_POST['email']);
    $_SESSION['email'] = $email;

    // OPTIONAL: Check if username exists before proceeding!
    $q = "SELECT user_id FROM tbl_user WHERE email  ='$email'";
    $res = mysqli_query($mysql, $q);

    if (mysqli_num_rows($res) > 0) {
        // Proceed to security question page
        header("Location: security.php");
        exit();
    } else {
        // User doesn't exist, show error (you can also use JS alert here)
        echo "<script>alert('Username not found!');</script>";
    }
}
?>