<?php
session_start(); // Must be at the top, before any output

// Check if 'user_id' is set in the session
if (!isset($_SESSION['user_id'])) {
    // Redirect to login page or display an error
    header("Location: login.php");
    exit();
}

$uid = $_SESSION['user_id']; // Retrieve user ID from session
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="changepwd.css">
    <title>Change Password</title>
</head>
<body>
    <form action="" method="post" id="passwordForm">
        <div class="login-box">
            <h2>Glossify</h2>
            <div class="login-header">
                <header>Change Password</header>
            </div>

            <div class="input-box">
                <input type="password" class="input-field" name="current_pwd" placeholder="Enter Current Password" autocomplete="off" id="current_pwd" required>
            </div>

            <div class="input-box">
                <input type="password" class="input-field" name="new_pwd" placeholder="Enter New Password" autocomplete="off" id="new_pwd" required>
            </div>

            <div class="input-box">
                <input type="password" class="input-field" name="confirm_pwd" placeholder="Re-enter New Password" autocomplete="off" id="confirm_pwd" required>
            </div>

            <button type="submit" name="update" class="submit-btn">Update</button>
        </div>
    </form>
</body>
</html>

<?php
if (isset($_POST['update'])) {
    require 'db.php';

    $current_pwd = $_POST['current_pwd'];
    $new_pwd = $_POST['new_pwd'];
    $confirm_pwd = $_POST['confirm_pwd'];

    // Check if new password and confirm password match
    if ($new_pwd !== $confirm_pwd) {
        echo "<script>alert('New password and confirm password do not match.');</script>";
        exit();
    }

    // Fetch current password from DB
    $q = "SELECT password FROM tbl_user WHERE user_id='$uid'";
    $result = mysqli_query($mysql, $q);
    $row = mysqli_fetch_assoc($result);

    if ($row) {
        // Verify current password (assuming plain text for now; use password_verify() if hashed)
        if ($current_pwd === $row['password']) {
            // Update password (hash it if needed)
            $update_query = "UPDATE tbl_user SET password='$new_pwd' WHERE user_id='$uid'";
            if (mysqli_query($mysql, $update_query)) {
                echo "<script>alert('Password updated successfully!');</script>";
                header("Location: home.php");
                exit();
            } else {
                echo "<script>alert('Error updating password.');</script>";
            }
        } else {
            echo "<script>alert('Current password is incorrect.');</script>";
        }
    } else {
        echo "<script>alert('User not found.');</script>";
    }
}
?>