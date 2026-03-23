<?php
session_start();
$isLoggedIn = isset($_SESSION['user_id']);
$userId = $_SESSION['user_id'] ?? null;

require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$uid = $_SESSION['user_id'];
$q = "SELECT * FROM tbl_user WHERE user_id='$uid'";
$res = mysqli_query($mysql, $q);
$r = mysqli_fetch_array($res);

// Handle profile update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    $name = mysqli_real_escape_string($mysql, $_POST['uname']);
    $email = mysqli_real_escape_string($mysql, $_POST['email']);
    $address = mysqli_real_escape_string($mysql, $_POST['address']);
    $contactno = mysqli_real_escape_string($mysql, $_POST['contactno']);
    $security_question = mysqli_real_escape_string($mysql, $_POST['security_question']);
    $security_answer = mysqli_real_escape_string($mysql, $_POST['security_answer']);
    $passkey = mysqli_real_escape_string($mysql, $_POST['passkey']);
    $card_no = mysqli_real_escape_string($mysql, $_POST['card_no']);
    $cw = mysqli_real_escape_string($mysql, $_POST['cw']);
    $exp_date = mysqli_real_escape_string($mysql, $_POST['exp_date']);

    // Handle file upload
    $pro_pic = $r['pro_pic']; // Keep existing if no new file uploaded
    if (isset($_FILES['profileImage']) && $_FILES['profileImage']['error'] === UPLOAD_ERR_OK) {
        $file = $_FILES['profileImage'];
        $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = uniqid() . '.' . $ext;
        $upload_path = 'profilepic/' . $filename;

        if (move_uploaded_file($file['tmp_name'], $upload_path)) {
            // Delete old profile picture if it exists
            if ($r['pro_pic'] && file_exists('profilepic/' . $r['pro_pic'])) {
                unlink('profilepic/' . $r['pro_pic']);
            }
            $pro_pic = $filename;
        }
    }

    $update_query = "UPDATE tbl_user SET 
                    uname='$name', 
                    email='$email', 
                    address='$address', 
                    contactno='$contactno',
                    security_question='$security_question', 
                    security_answer='$security_answer', 
                    passkey='$passkey',
                    pro_pic='$pro_pic',
                    card_no='$card_no',
                    cvv='$cw',
                    exp_date='$exp_date'
                    WHERE user_id='$uid'";

    if (mysqli_query($mysql, $update_query)) {
        // Refresh user data
        $res = mysqli_query($mysql, $q);
        $r = mysqli_fetch_array($res);
        $_SESSION['success'] = "Profile updated successfully!";
    } else {
        $_SESSION['error'] = "Error updating profile: " . mysqli_error($mysql);
    }

    header("Location: profile.php");
    exit();
}

// Handle password change
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['change_password'])) {
    $current_password = mysqli_real_escape_string($mysql, $_POST['current_password']);
    $new_password = mysqli_real_escape_string($mysql, $_POST['new_password']);
    $confirm_password = mysqli_real_escape_string($mysql, $_POST['confirm_password']);

    // Verify current password
    if (password_verify($current_password, $r['password'])) {
        if ($new_password === $confirm_password) {
            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
            $update_query = "UPDATE tbl_user SET password='$hashed_password' WHERE user_id='$uid'";

            if (mysqli_query($mysql, $update_query)) {
                $_SESSION['success'] = "Password changed successfully!";
            } else {
                $_SESSION['error'] = "Error changing password: " . mysqli_error($mysql);
            }
        } else {
            $_SESSION['error'] = "New passwords do not match!";
        }
    } else {
        $_SESSION['error'] = "Current password is incorrect!";
    }

    header("Location: profile.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile - Glossify</title>
    <link href="https://fonts.googleapis.com/css2?family=Pacifico&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.2.0/fonts/remixicon.css" rel="stylesheet">
    <link rel="stylesheet" href="dropdown.css">
    <link rel="stylesheet" href="comman.css">
    <style>
        /* Previous styles remain the same, just add these new ones */

        .password-modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 1000;
            justify-content: center;
            align-items: center;
        }

        .modal-content {
            background-color: white;
            padding: 30px;
            border-radius: 10px;
            width: 90%;
            max-width: 500px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .modal-title {
            font-size: 1.5rem;
            color: var(--primary);
        }

        .close-modal {
            background: none;
            border: none;
            font-size: 1.5rem;
            cursor: pointer;
            color: var(--gray);
        }

        .password-form .form-group {
            margin-bottom: 15px;
        }

        .password-form .form-label {
            display: block;
            margin-bottom: 5px;
        }

        .password-form .form-control {
            width: 100%;
            padding: 10px;
            border: 1px solid var(--light-gray);
            border-radius: 5px;
        }

        .password-form .action-buttons {
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }

        .change-password-link {
            display: block;
            margin-top: 20px;
            color: var(--primary);
            text-decoration: none;
            font-weight: 600;
            cursor: pointer;
            margin-left: 60px;
            font-size: large;
        }

        .change-password-link:hover {
            text-decoration: underline;
        }

        :root {
            --primary: #FF69B4;
            --primary-dark: #e05d9c;
            --light: #f8f9fa;
            --dark: #212529;
            --gray: #6c757d;
            --light-gray: #e9ecef;
            --white: #ffffff;
            --shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Playfair Display', sans-serif;
            background-color: #f5f5f5;
            color: var(--dark);
            line-height: 1.6;
            min-height: 100vh;
        }

        .container {
            max-width: 1200px;
            margin: 30px auto;
            padding: 20px;
        }

        .profile-header {
            text-align: center;
            margin-bottom: 30px;
            margin-top: 30px;
        }

        .profile-header .logo {
            font-family: 'Pacifico', cursive;
            font-size: 2rem;
            color: var(--primary);
            margin-bottom: 10px;
        }

        .profile-layout {
            display: flex;
            gap: 30px;
        }

        .profile-sidebar {
            flex: 1;
            max-width: 350px;
        }

        .profile-content {
            flex: 2;
        }

        .profile-card {
            background: var(--white);
            border-radius: 15px;
            box-shadow: var(--shadow);
            padding: 30px;
            height: 100%;
        }

        .profile-picture {
            position: relative;
            width: 200px;
            height: 200px;
            margin: 0 auto 20px;
            border-radius: 50%;
            border: 5px solid rgba(255, 105, 180, 0.3);
            overflow: hidden;
        }

        .profile-picture img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .profile-picture .change-photo {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: rgba(0, 0, 0, 0.5);
            color: var(--white);
            padding: 8px;
            font-size: 0.9rem;
            cursor: pointer;
            opacity: 0;
            transition: opacity 0.3s;
        }

        .profile-picture:hover .change-photo {
            opacity: 1;
        }

        .profile-name {
            font-size: 1.5rem;
            font-weight: 600;
            margin-bottom: 5px;
            text-align: center;
        }

        .profile-email {
            font-size: 0.9rem;
            opacity: 0.9;
            margin-bottom: 20px;
            text-align: center;
        }

        .section-title {
            font-size: 1.5rem;
            font-weight: 600;
            margin-bottom: 20px;
            color: var(--primary);
            position: relative;
            padding-bottom: 10px;
        }

        .section-title::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 50px;
            height: 3px;
            background-color: var(--primary);
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: var(--dark);
        }

        .form-control {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid var(--light-gray);
            border-radius: 8px;
            font-size: 1rem;
            transition: border-color 0.3s, box-shadow 0.3s;
            background-color: var(--light-gray);
            pointer-events: none;
            border: 1px solid transparent;
        }

        .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(255, 105, 180, 0.2);
            outline: none;
        }

        .edit-mode .form-control {
            background-color: var(--white);
            pointer-events: auto;
            border: 1px solid var(--light-gray);
        }

        textarea.form-control {
            min-height: 120px;
            resize: vertical;
        }

        .btn {
            display: inline-block;
            padding: 12px 25px;
            background-color: var(--primary);
            color: var(--white);
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 500;
            cursor: pointer;
            transition: background-color 0.3s, transform 0.2s;
            text-decoration: none;
        }

        .btn:hover {
            background-color: var(--primary-dark);
            transform: translateY(-2px);
        }

        .btn-outline {
            background-color: transparent;
            border: 1px solid var(--primary);
            color: var(--primary);
        }

        .btn-outline:hover {
            background-color: var(--primary);
            color: var(--white);
        }

        .action-buttons {
            display: flex;
            gap: 15px;
            margin-top: 30px;
        }

        .edit-button-container {
            margin-top: 30px;
            text-align: center;
        }

        .info-card {
            background-color: var(--white);
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        .alert {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 8px;
            font-size: 0.9rem;
        }

        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .alert-error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        @media (max-width: 992px) {
            .profile-layout {
                flex-direction: column;
            }

            .profile-sidebar {
                max-width: 100%;
            }
        }

        @media (max-width: 767px) {
            .container {
                padding: 15px;
            }

            .profile-card {
                padding: 20px;
            }

            .profile-picture {
                width: 150px;
                height: 150px;
            }
        }

        .nav {
            background-color: white;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
            position: fixed;
            width: 95%;
            left: 50%;
            transform: translateX(-50%);
            z-index: 50;
            top: 0;
            border-radius: 20px;
            padding: 10px 0;
            /* Added padding for consistency */
        }

        .nav-container {
            max-width: 100%;
            padding: 0 1rem;
            width: 100%;
        }

        .nav-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            /* Ensures items align properly */
            height: 3rem;
            width: 95%;
        }

        .nav-logo {
            display: flex;
            align-items: center;
            margin-left: 20px;
        }

        .logo-text {
            font-size: 1.8rem;
            font-family: 'Pacifico', cursive;
            color: #FF69B4;
        }

        .nav-links {
            display: flex;
            gap: 15px;
            align-items: center;
            /* Ensures links align properly */
        }

        .nav-link {
            text-decoration: none;
            font-family: 'Playfair Display', sans-serif;
            font-size: 1rem;
            color: #333;
            padding: 8px 12px;
            transition: all 0.3s ease;
        }

        .nav-icons {
            margin-right: 50px;
        }

        .logo-text {
            font-size: 1.5rem;
            font-family: 'Pacifico';
            color: #FF69B4;
        }

        .nav-links {
            display: none;
        }

        @media (min-width: 768px) {
            .nav-links {
                display: flex;
                align-items: center;
                gap: 2rem;
            }
        }

        .nav-link {
            padding: 0.5rem 0.75rem;
            color: #4b5563;
            text-decoration: none;
            transition: color 0.2s;

        }

        .nav-link:hover {
            color: #FF69B4;
        }

        .nav-link.active {
            color: #FF69B4;
            border-bottom: 2px solid #FF69B4;
        }

        .nav-icons {
            display: flex;
            align-items: center;
            gap: 1rem;

        }

        .icon-button {
            width: 2.5rem;
            height: 2.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: white;
            border-radius: 25%;
        }

        .icon-button i {
            color: #4b5563;

        }
    </style>
</head>

<body>
    <div class="container">
        <nav class="nav">
            <div class="nav-container">
                <div class="nav-content">
                    <div class="nav-logo">
                        <span class="logo-text">Glossify</span>
                    </div>
                    <div class="nav-links">
                        <a href="home.php" class="nav-link ">Home</a>
                        <a href="service.php" class="nav-link">Services</a>
                        <a href="aftercare.php" class="nav-link">After care</a>
                        <a href="artistwork.php" class="nav-link">Artist work</a>
                        <a href="shop.php" class="nav-link ">Shop</a>
                        <a href="bookapp.php" class="nav-link">Book Now</a>
                        <a href="contactus.php" class="nav-link">Contact</a>

                        <?php if (!$isLoggedIn): ?>
                            <a href="login.php" class="nav-link">Log in</a>
                            <a href="reg.php" class="nav-link">Registration</a>
                            <a href="artist/home.php" class="nav-link">For Artist Only</a>
                        <?php endif; ?>
                    </div>
                    <?php if ($isLoggedIn): ?>
                        <div class="nav-icons">
                            <button class="icon-button">
                                <a href="cart.php"><i class="ri-shopping-cart-line"></i></a>
                            </button>
                            <div class="dropdown">
                                <button class="icon-button" onclick="toggleDropdown()">
                                    <i class="ri-user-line"></i>
                                </button>
                                <div class="dropdown-content" id="dropdownContent">
                                    <a href="profile.php">Profile</a>
                                    <a href="listapp.php">Appointments</a>
                                    <a href="feedback.php">Feedback</a>
                                    <a href="logout.php">Logout</a>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </nav>
        <br>
        <div class="profile-header">
            <h1>My Profile</h1>
        </div>

        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success"><?php echo $_SESSION['success'];
                                                unset($_SESSION['success']); ?></div>
        <?php endif; ?>
        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-error"><?php echo $_SESSION['error'];
                                            unset($_SESSION['error']); ?></div>
        <?php endif; ?>

        <div class="profile-layout">
            <div class="profile-sidebar">
                <div class="profile-card">
                    <div class="profile-picture">
                        <img src="profilepic/<?php echo $r['pro_pic']; ?>" alt="Profile Picture">
                        <label for="profileImage" class="change-photo">Change Photo</label>
                        <input type="file" id="profileImage" name="profileImage" style="display: none;">
                    </div>

                    <h2 class="profile-name"><?php echo $r['uname']; ?></h2>
                    <p class="profile-email"><?php echo $r['email']; ?></p>

                    <a href="#" id="changePasswordLink" class="change-password-link">
                        <i class="ri-lock-line"></i> Change Password
                    </a>

                    <div class="edit-button-container">
                        <button type="button" id="editProfileBtn" class="btn">
                            <i class="ri-edit-line"></i> Edit Profile
                        </button>
                    </div>
                </div>
            </div>

            <div class="profile-content">
                <form id="profileForm" method="post" enctype="multipart/form-data">
                    <div class="profile-card">
                        <h3 class="section-title">Personal Information</h3>

                        <div class="info-card">
                            <div class="form-group">
                                <label for="uname" class="form-label">Full Name</label>
                                <input type="text" id="uname" name="uname" class="form-control" value="<?php echo $r['uname']; ?>" required readonly>
                            </div>

                            <div class="form-group">
                                <label for="email" class="form-label">Email Address</label>
                                <input type="email" id="email" name="email" class="form-control" value="<?php echo $r['email']; ?>" required readonly>
                            </div>

                            <div class="form-group">
                                <label for="contactno" class="form-label">Contact Number</label>
                                <input type="text" id="contactno" name="contactno" class="form-control" value="<?php echo $r['contactno']; ?>" required readonly>
                            </div>
                        </div>

                        <div class="info-card">
                            <div class="form-group">
                                <label for="address" class="form-label">Address</label>
                                <textarea id="address" name="address" class="form-control" readonly><?php echo $r['address']; ?></textarea>
                            </div>
                        </div>

                        <div class="info-card">
                            <div class="form-group">
                                <label for="security_question" class="form-label">Security Question</label>
                                <input type="text" id="security_question" name="security_question" class="form-control" value="<?php echo $r['security_question']; ?>" readonly>
                            </div>

                            <div class="form-group">
                                <label for="security_answer" class="form-label">Security Answer</label>
                                <input type="text" id="security_answer" name="security_answer" class="form-control" value="<?php echo $r['security_answer']; ?>" readonly>
                            </div>
                        </div>
                        <div class="info-card">
                            <div class="form-group">
                                <label for="passkey">Passkey</label>
                                <input type="text" name="passkey" id="passkey" class="form-control" value="<?php echo $r['passkey']; ?>" readonly>
                            </div>
                        </div>

                        <div class="info-card">
                            <h4 class="section-title">Payment Information</h4>
                            <div class="form-group">
                                <label for="card_no" class="form-label">Card Number</label>
                                <input type="text" id="card_no" name="card_no" class="form-control" value="<?php echo $r['card_no']; ?>" readonly>
                            </div>

                            <div class="form-group">
                                <label for="cw" class="form-label">CVV/CW</label>
                                <input type="text" id="cw" name="cw" class="form-control" value="<?php echo $r['cvv']; ?>" readonly>
                            </div>

                            <div class="form-group">
                                <label for="exp_date" class="form-label">Expiration Date</label>
                                <input type="text" id="exp_date" name="exp_date" class="form-control" value="<?php echo $r['exp_date']; ?>" readonly>
                            </div>
                        </div>

                        <div class="action-buttons" style="display: none;">
                            <button type="submit" name="update_profile" class="btn">Save Changes</button>
                            <button type="button" id="cancelEditBtn" class="btn btn-outline">Cancel</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Password Change Modal -->
    <div class="password-modal" id="passwordModal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title">Change Password</h3>
                <button class="close-modal" id="closeModal">&times;</button>
            </div>
            <form class="password-form" method="post">
                <div class="form-group">
                    <label for="current_password" class="form-label">Current Password</label>
                    <input type="password" id="current_password" name="current_password" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="new_password" class="form-label">New Password</label>
                    <input type="password" id="new_password" name="new_password" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="confirm_password" class="form-label">Confirm New Password</label>
                    <input type="password" id="confirm_password" name="confirm_password" class="form-control" required>
                </div>
                <div class="action-buttons">
                    <button type="submit" name="change_password" class="btn">Change Password</button>
                    <button type="button" id="cancelPasswordChange" class="btn btn-outline">Cancel</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const navLinks = document.querySelectorAll('.nav-link');
            navLinks.forEach(link => {
                link.addEventListener('click', function() {
                    navLinks.forEach(l => l.classList.remove('active'));
                    this.classList.add('active');
                });
            });
        });

        function toggleDropdown() {
            const dropdownContent = document.getElementById("dropdownContent");
            dropdownContent.classList.toggle("show");
        }

        // Close the dropdown if the user clicks outside of it
        window.onclick = function(event) {
            if (!event.target.matches('.icon-button')) {
                const dropdowns = document.getElementsByClassName("dropdown-content");
                for (let i = 0; i < dropdowns.length; i++) {
                    const openDropdown = dropdowns[i];
                    if (openDropdown.classList.contains('show')) {
                        openDropdown.classList.remove('show');
                    }
                }
            }
        };
        document.addEventListener('DOMContentLoaded', function() {
            // Profile picture change
            document.getElementById('profileImage').addEventListener('change', function(e) {
                if (this.files && this.files[0]) {
                    const reader = new FileReader();
                    const profilePic = document.querySelector('.profile-picture img');

                    reader.onload = function(e) {
                        profilePic.src = e.target.result;
                    }

                    reader.readAsDataURL(this.files[0]);

                    // Automatically enable edit mode when changing profile picture
                    if (!document.getElementById('profileForm').classList.contains('edit-mode')) {
                        toggleEditMode();
                    }
                }
            });

            // Toggle edit mode
            function toggleEditMode() {
                const form = document.getElementById('profileForm');
                form.classList.toggle('edit-mode');

                const inputs = form.querySelectorAll('.form-control');
                inputs.forEach(input => {
                    input.readOnly = !input.readOnly;
                });

                document.querySelector('.edit-button-container').style.display =
                    form.classList.contains('edit-mode') ? 'none' : 'block';
                document.querySelector('.action-buttons').style.display =
                    form.classList.contains('edit-mode') ? 'flex' : 'none';

                if (form.classList.contains('edit-mode')) {
                    window.scrollTo({
                        top: form.offsetTop,
                        behavior: 'smooth'
                    });
                }
            }

            // Edit profile button click
            document.getElementById('editProfileBtn').addEventListener('click', function() {
                toggleEditMode();
            });

            // Cancel edit button click
            document.getElementById('cancelEditBtn').addEventListener('click', function() {
                // Reset form to original values
                document.getElementById('profileForm').reset();
                toggleEditMode();
            });

            // Password change modal
            const passwordModal = document.getElementById('passwordModal');
            const changePasswordLink = document.getElementById('changePasswordLink');
            const closeModal = document.getElementById('closeModal');
            const cancelPasswordChange = document.getElementById('cancelPasswordChange');

            changePasswordLink.addEventListener('click', function(e) {
                e.preventDefault();
                passwordModal.style.display = 'flex';
            });

            closeModal.addEventListener('click', function() {
                passwordModal.style.display = 'none';
            });

            cancelPasswordChange.addEventListener('click', function() {
                passwordModal.style.display = 'none';
            });

            // Close modal when clicking outside
            window.addEventListener('click', function(e) {
                if (e.target === passwordModal) {
                    passwordModal.style.display = 'none';
                }
            });
        });
    </script>
</body>

</html>