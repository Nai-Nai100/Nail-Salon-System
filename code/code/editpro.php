<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    include 'login.php'; // Show the login page if the user is not logged in
    exit();
}

$uid = $_SESSION['user_id'];
$q = "SELECT * FROM tbl_user WHERE user_id='$uid'";
$res = mysqli_query($mysql, $q);
$r = mysqli_fetch_array($res);

if (isset($_POST['edit'])) {
    ob_start(); // Start output buffering

    $name = $_POST['name'];
    $email = $_POST['email'];
    $pwd = $_POST['pwd'];
    $add = $_POST['add'];
    $sq = $_POST['sq'];
    $sa = $_POST['sa'];

    // Handle profile picture upload
    if (!empty($_FILES['profileImage']['name'])) {
        $img = $_FILES['profileImage']['name'];
        $tmp = $_FILES['profileImage']['tmp_name'];
        move_uploaded_file($tmp, "profilepic/$img");
    } else {
        // If no new image is uploaded, retain the existing image
        $img = $r[7]; // Assuming $r[7] contains the current profile picture filename
    }

    // Update query
    $q = "UPDATE tbl_user SET uname='$name', email='$email', password='$pwd', address='$add', security_question='$sq', security_answer='$sa', pro_pic='$img' WHERE user_id='$uid'";
    $res = mysqli_query($mysql, $q);

    if ($res) {
        ob_end_clean(); // Clean the output buffer
        header("Location: profile.php");
        exit();
    } else {
        echo "<script>alert('Error: " . mysqli_error($mysql) . "');</script>";
    }

    ob_end_flush(); // End output buffering
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Account Settings</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Pacifico&family=Roboto&family=Lato&display=swap" rel="stylesheet">

    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Lato', sans-serif;
            background-color: rgba(225, 156, 191, 0.83);
            background-size: cover;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .modal {
            background-color: #fff;
            width: 600px;
            max-width: 90%;
            height: 50%;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            overflow: hidden;
            animation: fadeIn 0.5s ease-in-out;
            padding: 20px;
        }

        .modal-header {
            padding-bottom: 20px;
            font-family: 'Pacifico', cursive;
            font-size: 2rem;
            color: #333;
            text-align: center;
        }

        .profile-form {
            display: flex;
            flex-direction: column;
        }

        .profile-picture {
            display: flex;
            flex-direction: column;
            align-items: center;
            margin-bottom: 30px;
        }

        .profile-pic {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            margin-bottom: 10px;
        }

        .change-btn {
            background-color: #FF69B4;
            color: #fff;
            border: none;
            padding: 8px 15px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 0.9rem;
            transition: background-color 0.3s;
        }

        .change-btn:hover {
            background-color: #e05d9c;
        }

        .input-group {
            display: flex;
            flex-direction: column;
            margin-bottom: 20px;
        }

        .input-group input,
        .input-group textarea {
            border: none;
            border-bottom: 1px solid #ddd;
            padding: 10px;
            font-size: 1rem;
            background-color: transparent;
            transition: border-color 0.3s;
            outline: none;
        }

        .input-group input:focus,
        .input-group textarea:focus {
            border-color: #FF69B4;
        }

        .input-group textarea {
            resize: vertical;
            height: 80px;
        }

        #submit input[type="submit"] {
            background-color: #FF69B4;
            color: #fff;
            border: none;
            padding: 12px;
            font-size: 1.1rem;
            border-radius: 12px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        #submit input[type="submit"]:hover {
            background-color: #e05d9c;
        }

        .change-password {
            margin-top: 15px;
            text-align: center;
        }

        .change-password a {
            color: #FF69B4;
            text-decoration: none;
            font-size: 0.9rem;
            transition: color 0.3s;
        }

        .change-password a:hover {
            color: #e05d9c;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Responsive */
        @media (max-width: 600px) {
            .modal-header {
                font-size: 1.5rem;
            }
        }
    </style>
</head>

<body>

    <div class="modal">
        <div class="modal-header">Account Settings</div>

        <form class="profile-form" method="post" enctype="multipart/form-data">
            <div class="profile-picture">
                <?php
                echo "<img class='profile-pic' src='profilepic/$r[7]' alt='Profile Picture'>";
                ?>
                <label for="profileImage" class="change-btn">Change Photo</label>
                <input type="file" id="profileImage" name="profileImage" style="display: none;">
            </div>

            <div class="input-group">
                <input type="text" placeholder="Name" name="name" value="<?php echo $r[1]; ?>" required>
            </div>

            <div class="input-group">
                <input type="email" placeholder="Email" name="email" value="<?php echo $r[2]; ?>" required>
            </div>

            <div class="input-group">
                <input type="password" placeholder="Password" name="pwd" value="<?php echo $r[3]; ?>" required>
            </div>

            <div class="input-group">
                <textarea name="add" placeholder="Address"><?php echo $r[4]; ?></textarea>
            </div>

            <div class="input-group">
                <input type="text" placeholder="Security Question" name="sq" value="<?php echo $r[5]; ?>" required>
            </div>

            <div class="input-group">
                <input type="text" placeholder="Answer" name="sa" value="<?php echo $r[6]; ?>" required>
            </div>

            <div class="input-group" id="submit">
                <input name="edit" type="submit" value="Edit Profile">
            </div>

        </form>
    </div>

</body>

</html>