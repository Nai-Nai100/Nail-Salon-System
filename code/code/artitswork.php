<?php
session_start();

// Check if user is logged in
$isLoggedIn = isset($_SESSION['user_id']);
$userId = $_SESSION['user_id'] ?? null;
require 'db.php';

// Fetch all artists for the filter
$artistsQuery = "SELECT aid, artist_name FROM tbl_artist ORDER BY artist_name ASC";
$artistsResult = mysqli_query($mysql, $artistsQuery);
$allArtists = mysqli_fetch_all($artistsResult, MYSQLI_ASSOC);

// Check if an artist filter is applied
$selectedArtist = $_GET['artist'] ?? null;

// Base query
$query = "SELECT p.id, p.image, p.name, a.artist_name, a.pro_pic, a.aid 
          FROM tbl_prework p
          JOIN tbl_artist a ON p.aid = a.aid";

// Add filter if artist is selected
if ($selectedArtist && is_numeric($selectedArtist)) {
    $query .= " WHERE a.aid = " . intval($selectedArtist);
}

$query .= " ORDER BY p.id DESC";
$result = mysqli_query($mysql, $query);
$artworks = mysqli_fetch_all($result, MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Artworks</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Pacifico&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/4.6.0/remixicon.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&family=Lato:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="comman.css">
    <link rel="stylesheet" href="dropdown.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Playfair Display', sans-serif;
            background-color: #f8f9fa;
            color: #333;
            padding: 20px;
            padding-top: 100px;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
        }

        .header h1 {
            font-size: 2.5rem;
            color: #333;
            margin-bottom: 10px;
        }

        .artworks-container {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 30px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .artwork-card {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
            display: flex;
            flex-direction: column;
        }

        .artwork-card:hover {
            transform: translateY(-5px);
        }

        .artwork-image {
            width: 100%;
            height: 300px;
            object-fit: cover;
            cursor: pointer;
        }

        .artwork-info {
            padding: 20px;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }

        .artwork-title {
            font-size: 1.2rem;
            font-weight: 600;
            margin-bottom: 15px;
            color: #333;
        }

        .artist-info {
            display: flex;
            align-items: center;
            margin-top: 15px;
            padding-top: 15px;
            border-top: 1px solid #eee;
        }

        .artist-avatar {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            object-fit: cover;
            margin-right: 15px;
            border: 2px solid #FF69B4;
        }

        .artist-name {
            font-weight: 500;
            color: #555;
        }

        .no-works {
            text-align: center;
            grid-column: 1 / -1;
            padding: 50px;
            color: #666;
            font-size: 1.2rem;
        }

        /* Popup styling */
        .popup {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.8);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 1000;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
        }

        .popup-content {
            position: relative;
            max-width: 90%;
            max-height: 90%;
        }

        .popup-image {
            max-width: 100%;
            max-height: 80vh;
            display: block;
            margin: 0 auto;
            border-radius: 5px;
        }

        .popup-close {
            position: absolute;
            top: -40px;
            right: 0;
            color: white;
            font-size: 2rem;
            cursor: pointer;
        }

        .popup:target {
            opacity: 1;
            visibility: visible;
        }

        .popup-artist-info {
            color: white;
            text-align: center;
            margin-top: 15px;
        }

        .popup-artist-name {
            font-size: 1.5rem;
            margin-bottom: 5px;
        }

        .popup-artwork-title {
            font-size: 1.2rem;
            font-style: italic;
        }

        /* Filter section */
        .filter-section {
            max-width: 1200px;
            margin: 0 auto 40px;
            display: flex;
            flex-direction: column;
            gap: 20px;
            padding: 0 20px;
        }

        .filter-label {
            font-weight: 600;
            color: #555;
            text-align: center;
            width: 100%;
            font-size: 1.1rem;
            margin-bottom: 10px;
        }

        .artist-filter-buttons {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            justify-content: center;
            align-items: center;
            padding: 10px 0;
        }

        .artist-button {
            padding: 10px 20px;
            border-radius: 30px;
            border: 2px solid #FF69B4;
            background-color: white;
            font-family: 'Roboto', sans-serif;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
            font-weight: 500;
            color: #555;
            text-decoration: none;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            position: relative;
            overflow: hidden;
        }

        .artist-button:hover {
            background-color: #FF69B4;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(255, 105, 180, 0.3);
        }

        .artist-button.active {
            background-color: #FF69B4;
            color: white;
            border-color: #FF69B4;
            box-shadow: 0 4px 12px rgba(255, 105, 180, 0.4);
        }

        .artist-button::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: 0.5s;
        }

        .artist-button:hover::before {
            left: 100%;
        }

        .reset-btn {
            padding: 10px 25px;
            background-color: #FF69B4;
            color: white;
            border: none;
            border-radius: 30px;
            cursor: pointer;
            transition: all 0.3s;
            margin: 10px auto 0;
            display: block;
            font-weight: 500;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            text-decoration: none;
            text-align: center;
            width: auto;
        }

        .reset-btn:hover {
            background-color: #e0559d;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(255, 105, 180, 0.3);
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .artist-filter-buttons {
                gap: 8px;
            }

            .artist-button {
                padding: 8px 15px;
                font-size: 0.9rem;
            }

            .filter-label {
                font-size: 1rem;
            }
        }

        @media (max-width: 480px) {
            .artist-filter-buttons {
                gap: 6px;
            }

            .artist-button {
                padding: 6px 12px;
                font-size: 0.8rem;
            }

            .reset-btn {
                padding: 8px 20px;
                font-size: 0.9rem;
            }
        }

        /* Navbar styles to match shop.php */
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
            font-weight: bold;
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
    <nav class="nav">
        <div class="nav-container">
            <div class="nav-content">
                <div class="nav-logo">
                    <span class="logo-text">Glossify</span>
                </div>
                <div class="nav-links">
                    <a href="home.php" class="nav-link">Home</a>
                    <a href="service.php" class="nav-link">Services</a>
                    <a href="aftercare.php" class="nav-link">After care</a>
                    <a href="artitswork.php" class="nav-link active">Artist work</a>
                    <a href="shop.php" class="nav-link">Shop</a>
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
                            <button class="icon-button">
                                <i class="ri-user-line"></i>
                            </button>
                            <div class="dropdown-content">
                                <a href="profile.php">Profile</a>
                                <a href="listapp.php">Appointments</a>
                                <a href="orderhistory.php">Orders</a>
                                <a href="feedback.php">Feedback</a>
                                <a href="logout.php">Logout</a>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <div class="header">
        <h1>All Artworks</h1>
    </div>

    <div class="filter-section">
        <div class="filter-label">Browse by Artist:</div>
        <div class="artist-filter-buttons">
            <a href="artitswork.php" class="artist-button <?php echo !$selectedArtist ? 'active' : ''; ?>">All Artists</a>
            <?php foreach ($allArtists as $artist): ?>
                <a href="artitswork.php?artist=<?php echo $artist['aid']; ?>"
                    class="artist-button <?php echo ($selectedArtist == $artist['aid']) ? 'active' : ''; ?>">
                    <?php echo htmlspecialchars($artist['artist_name']); ?>
                </a>
            <?php endforeach; ?>
        </div>
        <?php if ($selectedArtist): ?>
            <a href="artitswork.php" class="reset-btn">Reset Filter</a>
        <?php endif; ?>
    </div>

    <div class="artworks-container">
        <?php if (count($artworks) > 0): ?>
            <?php foreach ($artworks as $artwork): ?>
                <div class="artwork-card">
                    <a href="#popup-<?php echo $artwork['id']; ?>">
                        <img src="./artist/prework/<?php echo htmlspecialchars($artwork['image']); ?>"
                            alt="<?php echo htmlspecialchars($artwork['name']); ?>"
                            class="artwork-image">
                    </a>
                    <div class="artwork-info">
                        <h3 class="artwork-title"><?php echo htmlspecialchars($artwork['name']); ?></h3>
                        <div class="artist-info">
                            <img src="./admin/profilepicartist/<?php echo htmlspecialchars($artwork['pro_pic']); ?>"
                                alt="<?php echo htmlspecialchars($artwork['artist_name']); ?>"
                                class="artist-avatar">
                            <span class="artist-name"><?php echo htmlspecialchars($artwork['artist_name']); ?></span>
                        </div>
                    </div>
                </div>

                <!-- Popup for this artwork -->
                <div id="popup-<?php echo $artwork['id']; ?>" class="popup">
                    <div class="popup-content">
                        <a href="#" class="popup-close">&times;</a>
                        <img src="./artist/prework/<?php echo htmlspecialchars($artwork['image']); ?>"
                            alt="<?php echo htmlspecialchars($artwork['name']); ?>"
                            class="popup-image">
                        <div class="popup-artist-info">
                            <div class="popup-artist-name"><?php echo htmlspecialchars($artwork['artist_name']); ?></div>
                            <div class="popup-artwork-title"><?php echo htmlspecialchars($artwork['name']); ?></div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="no-works">
                <p>No artworks found<?php echo $selectedArtist ? ' for this artist' : ''; ?>.</p>
                <?php if ($selectedArtist): ?>
                    <a href="artitswork.php" class="reset-btn" style="margin-top: 15px;">Show All Artworks</a>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>

</body>

</html>