<?php
session_start();
require 'db.php';

// Authentication check
if (!isset($_SESSION['aid'])) {
    header("Location: home.php");
    exit;
}

$aid = $_SESSION['aid'];

// Get artist info by ID
$q = "SELECT * FROM tbl_artist WHERE aid='$aid'";
$res = mysqli_query($mysql, $q);

if (!$res || mysqli_num_rows($res) === 0) {
    // Handle case where artist not found
    header("Location: home.php");
    exit;
}

$r = mysqli_fetch_assoc($res);

// Set default values
$pp = $r['pro_pic'] ?? '';
$name = $r['artist_name'] ?? '';
$email = $r['email'] ?? '';
$contactno = $r['contactno'] ?? '';

// Handle update form submission
if (isset($_POST['submit'])) {
    $name = $_POST['name'] ?? '';
    $cno = $_POST['cno'] ?? '';
    $email = $_POST['email'] ?? '';

    // Profile picture logic
    if (!empty($_FILES['pp']['name'])) {
        $pp = $_FILES['pp']['name'];
        $location = $_FILES['pp']['tmp_name'];
        move_uploaded_file($location, "../admin/profilepicartist/" . $pp);
    }

    // Update query
    $query = "UPDATE tbl_artist SET 
        artist_name='".mysqli_real_escape_string($mysql, $name)."', 
        contactno='".mysqli_real_escape_string($mysql, $cno)."', 
        email='".mysqli_real_escape_string($mysql, $email)."',  
        pro_pic='".mysqli_real_escape_string($mysql, $pp)."' 
        WHERE aid='".mysqli_real_escape_string($mysql, $aid)."'";

    if (mysqli_query($mysql, $query)) {
        header("Location: profile.php");
        exit();
    } else {
        echo "<script>alert('Failed to update artist.');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profile</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Pacifico&family=Roboto&display=swap" rel="stylesheet">
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Roboto', sans-serif;
            background: #ffeef4;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .landscape-container {
            display: flex;
            background-color: #fff;
            padding: 30px;
            border-radius: 25px;
            box-shadow: 0 12px 25px rgba(255, 105, 180, 0.25);
            width: 800px;
            max-width: 90%;
            min-height: 400px;
        }

        .profile-section {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 20px;
            border-right: 2px solid #ffb6c1;
        }

        .form-section {
            flex: 2;
            padding: 20px;
        }

        .profile-pic {
            width: 150px;
            height: 150px;
            border-radius: 20%;
            object-fit: cover;
            border: 3px solid #FF69B4;
            margin-bottom: 20px;
        }

        h2 {
            font-family: 'Pacifico', cursive;
            color: #FF69B4;
            font-size: 1.8rem;
            margin-bottom: 20px;
            text-align: center;
        }

        label {
            display: block;
            color: #d63384;
            font-size: 1rem;
            margin-bottom: 8px;
            margin-top: 15px;
            font-weight: 500;
        }

        input[type="text"],
        input[type="number"],
        input[type="email"] {
            width: 100%;
            padding: 10px;
            border: 2px solid #ffb6c1;
            border-radius: 50px;
            background-color: #fff0f6;
            font-size: 1rem;
        }

        input[type="text"]:focus,
        input[type="number"]:focus,
        input[type="email"]:focus {
            border-color: #FF69B4;
            background-color: #ffe6f0;
            outline: none;
        }

        .custom-file-upload {
            display: inline-block;
            width: 100%;
            padding: 12px;
            background-color: #FF69B4;
            color: #fff;
            border-radius: 50px;
            text-align: center;
            cursor: pointer;
            margin-top: 10px;
        }

        .custom-file-upload:hover {
            background-color: #e05d9c;
            box-shadow: 0 12px 20px rgba(224, 93, 156, 0.3);
        }

        input[type="file"] {
            display: none;
        }

        button {
            width: 100%;
            padding: 12px;
            background-color: #FF69B4;
            color: #fff;
            border: none;
            border-radius: 50px;
            font-size: 1rem;
            cursor: pointer;
            margin-top: 20px;
        }

        button:hover {
            background-color: #e05d9c;
            box-shadow: 0 12px 20px rgba(224, 93, 156, 0.3);
            transform: translateY(-3px) scale(1.02);
        }

        button:active {
            transform: translateY(0) scale(0.98);
            box-shadow: 0 6px 10px rgba(224, 93, 156, 0.3);
        }

        @media (max-width: 850px) {
            .landscape-container {
                flex-direction: column;
                width: 90%;
            }
            
            .profile-section {
                border-right: none;
                border-bottom: 2px solid #ffb6c1;
                padding-bottom: 30px;
            }
            
            .profile-pic {
                width: 120px;
                height: 120px;
            }
        }

        .back-btn {
            position: absolute;
            top: 20px;
            right: 20px;
            display: inline-block;
            padding: 14px 28px;
            background-color: #ff69b4;
            color: #fff;
            text-decoration: none;
            border-radius: 50px;
            font-family: 'Pacifico', cursive;
            font-size: 18px;
            font-weight: 400;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 8px 15px rgba(255, 105, 180, 0.3);
            letter-spacing: 1px;
            z-index: 1000;
        }

        .back-btn:hover {
            background-color: #e754a0;
            box-shadow: 0 15px 20px rgba(231, 84, 160, 0.4);
            transform: translateY(-5px) scale(1.05);
        }

        .back-btn:active {
            transform: translateY(0) scale(0.98);
            box-shadow: 0 6px 10px rgba(231, 84, 160, 0.4);
        }
    </style>
</head>
<body>
    <header>
        <?php require 'navbar.php'; ?>
    </header>
    <div class="landscape-container">
        <!-- Profile Picture Section (Left Side) -->
        <div class="profile-section">
            <img src="../admin/profilepicartist/<?php echo htmlspecialchars($pp); ?>" alt="Profile Picture" class="profile-pic">
            <h2><?php echo htmlspecialchars($name); ?></h2>
        </div>

        <!-- Form Section (Right Side) -->
        <div class="form-section">
            <h2>Edit Profile</h2>
            <form action="" method="POST" enctype="multipart/form-data">
                <label for="name">Artist Name:</label>
                <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($name); ?>" required>

                <label for="cno">Contact Number:</label>
                <input type="number" id="cno" name="cno" value="<?php echo htmlspecialchars($contactno); ?>" required>

                <label for="email">Email Address:</label>
                <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($email); ?>" required>

                <label for="pp">Change Profile Picture:</label>
                <label class="custom-file-upload">
                    Choose File
                    <input type="file" id="pp" name="pp">
                </label>

                <button type="submit" name="submit">Update Profile</button>
            </form>
        </div>
    </div>
</body>
</html>