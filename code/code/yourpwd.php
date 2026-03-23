<?php
session_start();
require 'db.php';

$alertMessage = ""; // Variable to store alert message

if (isset($_POST['update'])) {
    $email = $_SESSION['email'] ?? ''; // Get email from session
    $new_pwd = $_POST['new_pwd'];
    $confirm_pwd = $_POST['confirm_pwd'];

    if (empty($email)) {
        $alertMessage = "Swal.fire({ icon: 'error', title: 'Session Expired!', text: 'Please restart the process.', }).then(() => { window.location.href = 'forgotpwd.php'; });";
    } elseif ($new_pwd !== $confirm_pwd) {
        $alertMessage = "Swal.fire({ icon: 'error', title: 'Oops!', text: 'New password and confirm password do not match.', });";
    } else {
        $hashed_new_pwd = password_hash($new_pwd, PASSWORD_DEFAULT);
        $update_query = "UPDATE tbl_user SET password=? WHERE email=?";
        $stmt = $mysql->prepare($update_query);

        if ($stmt) {
            $stmt->bind_param("ss", $hashed_new_pwd, $email);
            if ($stmt->execute()) {
                unset($_SESSION['email']); // Clear session after password reset
                $alertMessage = "Swal.fire({ icon: 'success', title: 'Success!', text: 'Password updated successfully! Please login.', confirmButtonText: 'OK' }).then(() => { window.location.href = 'login.php'; });";
            } else {
                $alertMessage = "Swal.fire({ icon: 'error', title: 'Error!', text: 'Error updating password. Please try again.', });";
            }
            $stmt->close();
        } else {
            $alertMessage = "Swal.fire({ icon: 'error', title: 'Database Error!', text: 'Please try again.', });";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="changepwd.css">
    <title>Change Password</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Pacifico&display=swap');
        @import url('https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap');
        @import url('https://fonts.googleapis.com/css2?family=Lato:wght@400;700&display=swap');
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&display=swap');

        body {
            font-family: 'Roboto', sans-serif;
            margin: 0;
            padding: 0;
            background: linear-gradient(to right, #ffe6f2, #ffb6c1);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        h2 {
            font-family: 'Pacifico', cursive;
            color: #FF69B4;
            font-size: 2.2rem;
            text-align: center;
            margin-bottom: 1.5rem;
        }

        .login-box {
            background: white;
            padding: 2.5rem;
            width: 400px;
            border-radius: 16px;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        .login-header header {
            font-family: 'Playfair Display', serif;
            color: #FF69B4;
            font-size: 1.8rem;
            margin-bottom: 1.5rem;
        }

        .input-box {
            position: relative;
            margin-bottom: 1rem;
        }

        .input-field {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 1rem;
            outline: none;
            transition: border 0.3s ease;
        }

        .input-field:focus {
            border: 1px solid #FF69B4;
            box-shadow: 0 0 8px rgba(255, 105, 180, 0.2);
        }

        .submit-btn {
            width: 100%;
            padding: 0.8rem;
            background: #FF69B4;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 1rem;
            transition: background 0.3s ease, transform 0.2s;
        }

        .submit-btn:hover {
            background: #e05d9c;
            transform: translateY(-2px);
        }

        .submit-btn:active {
            transform: translateY(1px);
        }
    </style>
</head>

<body>
    <form action="" method="post">
        <div class="login-box">
            <h2>Glossify</h2>
            <div class="login-header">
                <header>Change Password</header>
            </div>

            <div class="input-box">
                <input type="password" class="input-field" name="new_pwd" placeholder="Enter New Password" autocomplete="off" required>
            </div>

            <div class="input-box">
                <input type="password" class="input-field" name="confirm_pwd" placeholder="Re-enter New Password" autocomplete="off" required>
            </div>

            <button type="submit" name="update" class="submit-btn">Update</button>
        </div>
    </form>

    <!-- Execute SweetAlert if there's an alert message -->
    <script>
        <?php if (!empty($alertMessage)) {
            echo $alertMessage;
        } ?>
    </script>
</body>

</html>