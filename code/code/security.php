<?php
session_start();

if (!isset($_SESSION['email'])) {
    header("Location: forgotpwd.php");
    exit();
}

require 'db.php';

$uid = mysqli_real_escape_string($mysql, $_SESSION['email']);

$q = "SELECT security_question FROM tbl_user WHERE email='$uid'";
$res = mysqli_query($mysql, $q) or die("Error in query");

if (mysqli_num_rows($res) == 0) {
    echo "<script>alert('User not found.'); window.location.href='forgotpwd.php';</script>";
    exit();
}

$r = mysqli_fetch_row($res);
$security_question = $r[0];
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Security Question</title>
    <link rel="stylesheet" href="sec.css">

    <style>
        /* Optional, or keep in sec.css */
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

        .readonly-field {
            background-color: #f1f1f1;
        }
    </style>
</head>

<body>

    <form action="" method="post" id="securityForm">
        <div class="login-box">
            <div class="login-header">
                <header>Get Your Password</header>
            </div>

            <div class="input-box">
                <!-- Security Question (readonly input or plain text) -->
                <input type="text" class="input-field readonly-field" value="<?php echo htmlspecialchars($security_question); ?>" readonly>
            </div>

            <div class="input-box">
                <input type="text" class="input-field" placeholder="Your Answer" name="ans" required>
            </div>

            <button type="submit" name="next" class="submit-btn">Next</button>
        </div>
    </form>

</body>

</html>

<?php
if (isset($_POST['next'])) {
    $ans = trim($_POST['ans']);

    // Optional: sanitize input further if needed
    $q = "SELECT security_answer FROM tbl_user WHERE email='$uid'";
    $res = mysqli_query($mysql, $q) or die("Error in query");

    if (mysqli_num_rows($res) == 0) {
        echo "<script>alert('User not found.'); window.location.href='forgotpwd.php';</script>";
        exit();
    }

    $r = mysqli_fetch_row($res);
    $correct_answer = $r[0];

    if (strcasecmp($ans, $correct_answer) === 0) {
        // Answer matches (case insensitive comparison)
        header("Location: enterpasskey.php");
        exit();
    } else {
        echo "<script>alert('Incorrect answer. Please try again.');</script>";
    }
}
?>