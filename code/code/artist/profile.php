<?php
session_start();
require 'db.php';

// Authentication check
if (!isset($_SESSION['aid']) || !isset($_SESSION['email'])) {
    header("Location: home.php");
    exit;
}

$artist_id = $_SESSION['aid'];
$email = $_SESSION['email'];

// Fetch artist profile info
$q = "SELECT artist_name, pro_pic, contactno FROM tbl_artist WHERE email='$email'";
$res = mysqli_query($mysql, $q);

if (!$res || mysqli_num_rows($res) === 0) {
    session_destroy();
    header("Location: home.php");
    exit;
}

$r = mysqli_fetch_assoc($res);
$pp = $r['pro_pic'];
$name = $r['artist_name'];
$contactno = $r['contactno'];

// Handle work upload
if (isset($_POST['upload_work'])) {
    // Validate inputs
    if(empty($_POST['work_name'])) {
        $error = "Work name is required";
    } elseif(empty($_FILES['work_image']['name'])) {
        $error = "Please select an image to upload";
    } else {
        $pw = $_FILES['work_image']['name'];
        $location = $_FILES['work_image']['tmp_name'];
        $work_name = mysqli_real_escape_string($mysql, $_POST['work_name']);
        
        // Validate file type
        $allowed_types = ['image/jpeg', 'image/png', 'image/gif'];
        $file_type = $_FILES['work_image']['type'];
        
        if(!in_array($file_type, $allowed_types)) {
            $error = "Only JPG, PNG, and GIF files are allowed";
        } else {
            $image_ext = pathinfo($pw, PATHINFO_EXTENSION);
            $new_image_name = "work_" . time() . "_" . rand(1000, 9999) . "." . $image_ext;
            $target_dir = "prework/";
            
            // Create directory if it doesn't exist
            if (!file_exists($target_dir)) {
                mkdir($target_dir, 0755, true);
            }
            
            $target_file = $target_dir . $new_image_name;

            // Insert into database
            $q = "INSERT INTO tbl_prework (image, name, aid) VALUES ('$new_image_name', '$work_name', '$artist_id')";

            if (mysqli_query($mysql, $q)) {
                if (move_uploaded_file($location, $target_file)) {
                    header("Location: profile.php?success=1");
                    exit();
                } else {
                    $error = "Failed to move uploaded file. Check directory permissions.";
                }
            } else {
                $error = "Database error: " . mysqli_error($mysql);
            }
        }
    }
}

// Handle work deletion
if (isset($_GET['delete'])) {
    $work_id = $_GET['delete'];
    
    // First get the image filename to delete from server
    $query = "SELECT image FROM tbl_prework WHERE id='$work_id' AND aid='$artist_id'";
    $result = mysqli_query($mysql, $query);
    
    if ($result && mysqli_num_rows($result) > 0) {
        $work = mysqli_fetch_assoc($result);
        $image_path = "prework/" . $work['image'];
        
        // Delete from database
        $delete_query = "DELETE FROM tbl_prework WHERE id='$work_id' AND aid='$artist_id'";
        if (mysqli_query($mysql, $delete_query)) {
            // Delete the file
            if (file_exists($image_path)) {
                unlink($image_path);
            }
            header("Location: profile.php?deleted=1");
            exit();
        } else {
            $error = "Error deleting work: " . mysqli_error($mysql);
        }
    } else {
        $error = "Work not found or you don't have permission to delete it";
    }
}

// Fetch all works for this artist
$works_query = "SELECT id, name, image FROM tbl_prework WHERE aid='$artist_id' ORDER BY id DESC";
$works_result = mysqli_query($mysql, $works_query);
$works = [];
if ($works_result && mysqli_num_rows($works_result) > 0) {
    $works = mysqli_fetch_all($works_result, MYSQLI_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>My Profile</title>
    <link href="https://fonts.googleapis.com/css2?family=Pacifico&family=Roboto:wght@400;500;700&family=Lato:wght@400;700&display=swap" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.0.0/fonts/remixicon.css" rel="stylesheet" />
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Roboto', sans-serif;
            background-color: #fff0f6;
            color: #333;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        .navbar {
            position: fixed;
            top: 20px;
            left: 50%;
            transform: translateX(-50%);
            width: 90%;
            background: #ffffff;
            border-radius: 30px;
            box-shadow: 0 12px 25px rgba(255, 105, 180, 0.15);
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 40px;
            z-index: 999;
        }

        .logo {
            font-family: 'Pacifico', cursive;
            color: #FF69B4;
            font-size: 2rem;
        }

        .nav-links {
            display: flex;
            gap: 30px;
        }

        .nav-links a {
            font-family: 'Lato', sans-serif;
            font-size: 1rem;
            color: #555;
            padding: 10px 20px;
            border-radius: 25px;
            transition: all 0.3s ease;
        }

        .nav-links a:hover {
            background-color: #FF69B4;
            color: #fff;
        }

        .profile-container {
            margin-top: 150px;
            padding: 40px;
            max-width: 1000px;
            margin-left: auto;
            margin-right: auto;
            background: #fff;
            border-radius: 25px;
            box-shadow: 0 12px 25px rgba(255, 105, 180, 0.1);
        }

        .profile-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .profile-header img {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid #FF69B4;
            margin-bottom: 20px;
        }

        .profile-header h2 {
            font-family: 'Pacifico', cursive;
            color: #FF69B4;
            font-size: 2.5rem;
            margin-bottom: 10px;
        }

        .profile-header p {
            font-family: 'Lato', sans-serif;
            color: #555;
            font-size: 1.1rem;
            margin-bottom: 10px;
        }

        .edit-btn {
            display: inline-block;
            margin-top: 20px;
            padding: 12px 25px;
            background-color: #FF69B4;
            color: #fff;
            border-radius: 30px;
            font-family: 'Lato', sans-serif;
            font-size: 1rem;
            transition: background-color 0.3s ease;
        }

        .edit-btn:hover {
            background-color: #ff2d94;
        }

        .works-section {
            margin-top: 40px;
        }

        .works-section h3 {
            font-family: 'Pacifico', cursive;
            color: #FF69B4;
            font-size: 1.8rem;
            margin-bottom: 20px;
            text-align: center;
        }

        .works-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }

        .work-card {
            background: #fff;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
        }

        .work-card:hover {
            transform: translateY(-5px);
        }

        .work-image {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }

        .work-info {
            padding: 15px;
        }

        .work-title {
            font-weight: 600;
            margin-bottom: 5px;
            color: #333;
        }

        .work-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 10px;
        }
        
        .view-btn {
            background-color: #4CAF50;
            color: white;
            border: none;
            padding: 5px 10px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 0.9rem;
            transition: background-color 0.3s ease;
            text-decoration: none;
            display: flex;
            align-items: center;
        }
        
        .view-btn:hover {
            background-color: #45a049;
        }
        
        .view-btn i {
            margin-right: 5px;
        }
        
        .delete-btn {
            background-color: #ff4444;
            color: white;
            border: none;
            padding: 5px 10px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 0.9rem;
            transition: background-color 0.3s ease;
            display: flex;
            align-items: center;
        }
        
        .delete-btn:hover {
            background-color: #cc0000;
        }
        
        .delete-btn i {
            margin-right: 5px;
        }

        .upload-form {
            background: #fff;
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            margin-bottom: 30px;
        }

        .upload-form h4 {
            font-family: 'Lato', sans-serif;
            color: #FF69B4;
            margin-bottom: 15px;
            text-align: center;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: 500;
        }

        .form-group input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }

        .upload-btn {
            background-color: #FF69B4;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            width: 100%;
            font-size: 1rem;
            transition: background-color 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .upload-btn i {
            margin-right: 8px;
        }

        .upload-btn:hover {
            background-color: #ff2d94;
        }

        .error-message {
            color: red;
            margin: 10px 0;
            text-align: center;
            padding: 10px;
            background-color: #ffeeee;
            border-radius: 5px;
        }

        .success-message {
            color: green;
            margin: 10px 0;
            text-align: center;
            padding: 10px;
            background-color: #eeffee;
            border-radius: 5px;
        }

        .previous-work-btn {
            position: fixed;
            bottom: 30px;
            right: 30px;
            background-color: #FF69B4;
            color: white;
            border: none;
            padding: 15px;
            border-radius: 50%;
            box-shadow: 0 5px 15px rgba(255, 105, 180, 0.3);
            cursor: pointer;
            font-size: 24px;
            transition: all 0.3s ease;
            z-index: 100;
        }

        .previous-work-btn:hover {
            background-color: #ff2d94;
            transform: scale(1.1);
        }

        /* Popup Styles */
        .popup {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.7);
            align-items: center;
            justify-content: center;
        }

        .popup-content {
            background: white;
            padding: 30px;
            border-radius: 20px;
            width: 90%;
            max-width: 500px;
            box-shadow: 0 12px 25px rgba(255, 105, 180, 0.1);
            position: relative;
        }

        .close-btn {
            position: absolute;
            top: 15px;
            right: 20px;
            font-size: 28px;
            cursor: pointer;
            color: #FF69B4;
        }

        /* Remove the upload-form from main content */
        .upload-form {
            display: none;
        }
        .profile-header {
        display: flex;
        align-items: center;
        text-align: left;
        margin-bottom: 30px;
        gap: 40px;
    }

    .profile-header img {
        width: 200px;
        height: 200px;
        border-radius: 10%;
        object-fit: cover;
        border: 4px solid #FF69B4;
        margin-bottom: 0;
        flex-shrink: 0;
    }

    .profile-details {
        flex-grow: 1;
    }

    .profile-header h2 {
        font-family: 'Pacifico', cursive;
        color: #FF69B4;
        font-size: 2.5rem;
        margin-bottom: 15px;
    }

    .profile-header p {
        font-family: 'Lato', sans-serif;
        color: #555;
        font-size: 1.1rem;
        margin-bottom: 10px;
    }

    .edit-btn {
        display: inline-block;
        margin-top: 20px;
        padding: 12px 25px;
        background-color: #FF69B4;
        color: #fff;
        border-radius: 30px;
        font-family: 'Lato', sans-serif;
        font-size: 1rem;
        transition: background-color 0.3s ease;
    }

    /* Responsive adjustments */
    @media (max-width: 768px) {
        .profile-header {
            flex-direction: column;
            text-align: center;
            gap: 20px;
        }
        
        .profile-header img {
            width: 150px;
            height: 150px;
        }
    }
    </style>
    <script>
        function openWorkPopup() {
            document.getElementById("workPopup").style.display = "flex";
        }

        function closeWorkPopup() {
            document.getElementById("workPopup").style.display = "none";
        }
        
        function confirmDelete(workId) {
            if (confirm('Are you sure you want to delete this artwork? This action cannot be undone.')) {
                window.location.href = 'profile.php?delete=' + workId;
            }
        }
    </script>
</head>
<body>
    <!-- Navigation Bar -->
    <header>
        <?php require 'navbar.php'; ?>
    </header>

    <!-- Profile Section -->
    <div class="profile-container">
    <div class="profile-header">
        <img src="../admin/profilepicartist/<?php echo htmlspecialchars($pp); ?>" alt="Profile Picture">
        <div class="profile-details">
            <h2><?php echo htmlspecialchars($name); ?></h2>
            <p>Email: <?php echo htmlspecialchars($email); ?></p>
            <p>Contact: <?php echo htmlspecialchars($contactno); ?></p>
            <a class="edit-btn" href="editprofile.php?no=<?php echo $artist_id; ?>">Edit Profile</a>
        </div>
    </div>

        <!-- Display messages -->
        <?php if(isset($error)): ?>
            <div class="error-message"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <?php if(isset($_GET['success'])): ?>
            <div class="success-message">Work uploaded successfully!</div>
        <?php endif; ?>
        
        <?php if(isset($_GET['deleted'])): ?>
            <div class="success-message">Artwork deleted successfully!</div>
        <?php endif; ?>

        <!-- Works Gallery Section -->
        <div class="works-section">
            <h3>My Artworks</h3>
            
            <?php if(count($works) > 0): ?>
                <div class="works-grid">
                    <?php foreach($works as $work): ?>
                        <div class="work-card">
                            <img src="prework/<?php echo htmlspecialchars($work['image']); ?>" alt="<?php echo htmlspecialchars($work['name']); ?>" class="work-image">
                            <div class="work-info">
                                <h4 class="work-title"><?php echo htmlspecialchars($work['name']); ?></h4>
                                <div class="work-actions">
                                    <a href="prework/<?php echo htmlspecialchars($work['image']); ?>" target="_blank" class="view-btn">
                                        <i class="ri-eye-line"></i> View
                                    </a>
                                    <button class="delete-btn" onclick="confirmDelete(<?php echo $work['id']; ?>)">
                                        <i class="ri-delete-bin-line"></i> Delete
                                    </button>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p style="text-align: center; color: #666;">No artworks uploaded yet.</p>
            <?php endif; ?>
        </div>
    </div>

    <!-- Floating Upload Button -->
    <button class="previous-work-btn" onclick="openWorkPopup()" title="Upload New Work">
        <i class="ri-upload-cloud-2-line"></i>
    </button>

    <!-- Upload Popup -->
    <div id="workPopup" class="popup">
        <div class="popup-content">
            <span class="close-btn" onclick="closeWorkPopup()">&times;</span>
            <h3 style="text-align: center; margin-bottom: 20px; color: #FF69B4;">Upload New Artwork</h3>
            <form method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="work_name">Artwork Title</label>
                    <input type="text" name="work_name" required placeholder="Enter artwork title">
                </div>
                <div class="form-group">
                    <label for="work_image">Artwork Image</label>
                    <input type="file" name="work_image" required accept="image/*">
                </div>
                <button type="submit" name="upload_work" class="upload-btn">
                    <i class="ri-upload-line"></i> Upload Artwork
                </button>
            </form>
        </div>
    </div>
</body>
</html>