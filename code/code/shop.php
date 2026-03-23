<?php
session_start();

// Check if user is logged in
$isLoggedIn = isset($_SESSION['user_id']);
$userId = $_SESSION['user_id'] ?? null;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gallery - Nail Salon</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Pacifico&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.5.0/fonts/remixicon.css" rel="stylesheet">
    <link rel="stylesheet" href="shop.css">
    <link rel="stylesheet" href="comman.css">
    <link rel="stylesheet" href="dropdown.css">
    <style>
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

        .gallery-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 16px;
            justify-content: flex-start;
        }

        .gallery-card {
            border: 1px solid #ccc;
            border-radius: 8px;
            overflow: hidden;
            width: calc(25% - 12px);
            text-align: center;
            box-sizing: border-box;
            background-color: #fff;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
        }

        .gallery-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
        }

        .gallery-card img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-bottom: 1px solid #eee;
            cursor: pointer;
            transition: opacity 0.3s ease;
        }

        .gallery-card img:hover {
            opacity: 0.9;
        }

        .card-content {
            padding: 15px;
        }

        .card-category {
            font-size: 14px;
            color: #555;
            margin-bottom: 8px;
        }

        .card-title {
            font-size: 16px;
            margin: 8px 0;
            color: #333;
            font-weight: bold;
        }

        .card-price {
            font-size: 16px;
            color: #ff69b4;
            font-weight: bold;
            margin: 10px 0;
        }

        .card-actions {
            display: flex;
            justify-content: center;
            gap: 8px;
            margin-top: 15px;
            flex-wrap: wrap;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .gallery-card {
                width: calc(50% - 8px);
            }
        }

        @media (max-width: 480px) {
            .gallery-card {
                width: 100%;
            }
        }

        .action-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 8px 12px;
            background-color: #ff69b4;
            color: #fff;
            text-decoration: none;
            border-radius: 4px;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.2s ease;
            border: none;
            cursor: pointer;
            min-width: 80px;
        }

        .action-button:hover {
            background-color: #e05d9c;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .action-button:active {
            background-color: #d45490;
        }

        .action-button i {
            margin-right: 5px;
        }

        .view-button {
            background-color: #6c757d;
        }

        .view-button:hover {
            background-color: #5a6268;
        }

        /* Filter button styles */
        .filter-button {
            padding: 8px 16px;
            margin: 0 5px 10px 0;
            background-color: #f0f0f0;
            border: 1px solid #ddd;
            border-radius: 20px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .filter-button:hover {
            background-color: #e0e0e0;
        }

        .filter-button.active {
            background-color: #ff69b4;
            color: white;
            border-color: #e05d9c;
        }

        /* Loading spinner */
        .loading-spinner {
            display: none;
            text-align: center;
            padding: 20px;
        }

        .spinner {
            border: 4px solid rgba(0, 0, 0, 0.1);
            border-radius: 50%;
            border-top: 4px solid #ff69b4;
            width: 30px;
            height: 30px;
            animation: spin 1s linear infinite;
            margin: 0 auto;
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }
            100% {
                transform: rotate(360deg);
            }
        }

        /* Image Viewer Modal */
        .image-viewer {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.9);
            overflow: auto;
        }

        .image-viewer-content {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100%;
            width: 100%;
            position: relative;
        }

        .image-viewer img {
            max-width: 90%;
            max-height: 90%;
            object-fit: contain;
        }

        .close-viewer {
            position: absolute;
            top: 20px;
            right: 35px;
            color: #fff;
            font-size: 40px;
            font-weight: bold;
            cursor: pointer;
            transition: color 0.3s;
        }

        .close-viewer:hover {
            color: #ff69b4;
        }

        /* Navigation arrows */
        .viewer-nav {
            position: absolute;
            top: 50%;
            width: 100%;
            display: flex;
            justify-content: space-between;
            padding: 0 20px;
            box-sizing: border-box;
            transform: translateY(-50%);
        }

        .viewer-arrow {
            color: white;
            font-size: 40px;
            cursor: pointer;
            background-color: rgba(0, 0, 0, 0.5);
            border-radius: 50%;
            width: 50px;
            height: 50px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s;
        }

        .viewer-arrow:hover {
            background-color: rgba(255, 105, 180, 0.7);
        }

        /* Image Viewer Modal */
        .image-viewer {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.9);
            overflow: auto;
        }

        .image-viewer-content {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100%;
            width: 100%;
            position: relative;
        }

        .image-viewer img {
            max-width: 90%;
            max-height: 90%;
            object-fit: contain;
        }

        .close-viewer {
            position: fixed;
            top: 20px;
            right: 35px;
            color: #fff;
            font-size: 40px;
            font-weight: bold;
            cursor: pointer;
            transition: color 0.3s;
            z-index: 1001;
        }

        .close-viewer:hover {
            color: #ff69b4;
        }

        /* Navigation arrows */
        .viewer-nav {
            position: fixed;
            top: 50%;
            width: 100%;
            display: flex;
            justify-content: space-between;
            padding: 0 20px;
            box-sizing: border-box;
            transform: translateY(-50%);
            z-index: 1001;
        }

        .viewer-arrow {
            color: white;
            font-size: 40px;
            cursor: pointer;
            background-color: rgba(0, 0, 0, 0.5);
            border-radius: 50%;
            width: 50px;
            height: 50px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s;
        }

        .viewer-arrow:hover {
            background-color: rgba(255, 105, 180, 0.7);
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
                    <a href="artitswork.php" class="nav-link">Artist work</a>
                    <a href="shop.php" class="nav-link active">Shop</a>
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

    <main class="main-content">
        <div class="container">
            <div class="breadcrumb">
                <a href="home.php" class="breadcrumb-link">Home</a>
                <i class="ri-arrow-right-s-line"></i>
                <span class="breadcrumb-current">Gallery</span>
            </div>

            <div class="gallery-controls">
                <div class="filter-buttons">
                    <button class="filter-button active" data-filter="all">All</button>
                    <button class="filter-button" data-filter="square">Square</button>
                    <button class="filter-button" data-filter="coffina">Coffina</button>
                    <button class="filter-button" data-filter="almond">Almond</button>
                    <button class="filter-button" data-filter="stiletto">Stiletto</button>
                    <button class="filter-button" data-filter="oval">Oval</button>
                    <button class="filter-button" data-filter="ballerina">Ballerina</button>
                </div>
            </div>

            <div class="loading-spinner" id="loadingSpinner">
                <div class="spinner"></div>
                <p>Loading products...</p>
            </div>

            <div class="gallery-grid" id="galleryGrid">
                <?php
                require 'db.php';
                $sql = "SELECT prod_id, image, prod_name, prod_price FROM tbl_prod WHERE status = 'approved'";
                $result = mysqli_query($mysql, $sql);

                if (mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) {
                        $id = $row["prod_id"];
                        $image = $row["image"];
                        $name = $row["prod_name"];
                        $price = $row["prod_price"];
                        // Extract shape from product name (case insensitive)
                        $shape = 'other';
                        $nameLower = strtolower($name);

                        $shapes = [
                            'square' => ['square', 'sq'],
                            'coffina' => ['coffin', 'coffina'],
                            'almond' => ['almond'],
                            'stiletto' => ['stiletto'],
                            'oval' => ['oval'],
                            'ballerina' => ['ballerina']
                        ];

                        foreach ($shapes as $shapeKey => $keywords) {
                            foreach ($keywords as $keyword) {
                                if (strpos($nameLower, $keyword) !== false) {
                                    $shape = $shapeKey;
                                    break 2;
                                }
                            }
                        }

                        echo '<div class="gallery-card" data-shape="' . htmlspecialchars($shape) . '">';
                        echo '<img src="artist/productimage/' . htmlspecialchars($image) . '" alt="' . htmlspecialchars($name) . '" onclick="openImageViewer(\'artist/productimage/' . htmlspecialchars($image) . '\')">';
                        echo '<div class="card-content">';
                        echo '<h3 class="card-title">' . htmlspecialchars($name) . '</h3>';
                        echo '<p class="card-price">₹' . htmlspecialchars($price) . '</p>';
                        
                        echo '<div class="card-actions">';
                        
                        // Buy Now Button
                        echo '<form action="payment.php" method="get" style="display:inline;">';
                        echo '<input type="hidden" name="product_id" value="' . $id . '">';
                        echo '<input type="hidden" name="product_name" value="' . htmlspecialchars($name) . '">';
                        echo '<input type="hidden" name="product_price" value="' . htmlspecialchars($price) . '">';
                        echo '<button type="submit" class="action-button" name="buy">';
                        echo '<i class="ri-shopping-bag-line"></i> Buy';
                        echo '</button>';
                        echo '</form>';
                        
                        // Add to Cart Button
                        echo '<form action="add_to_cart.php" method="post" style="display:inline;">';
                        echo '<input type="hidden" name="product_id" value="' . $id . '">';
                        echo '<input type="hidden" name="product_name" value="' . htmlspecialchars($name) . '">';
                        echo '<input type="hidden" name="product_price" value="' . htmlspecialchars($price) . '">';
                        echo '<button type="submit" class="action-button">';
                        echo '<i class="ri-shopping-cart-line"></i> Cart';
                        echo '</button>';
                        echo '</form>';
                        
                        // Add to Wishlist Button
                        if ($isLoggedIn) {
                            echo '<form action="add_to_wishlist.php" method="post" style="display:inline;">';
                            echo '<input type="hidden" name="product_id" value="' . $id . '">';
                            echo '<input type="hidden" name="product_name" value="' . htmlspecialchars($name) . '">';
                            echo '<input type="hidden" name="product_price" value="' . htmlspecialchars($price) . '">';
                            echo '<button type="submit" class="action-button">';
                            echo '<i class="ri-heart-line"></i> Wish';
                            echo '</button>';
                            echo '</form>';
                        }
                        
                        echo '</div>'; // Close card-actions
                        echo '</div></div>'; // Close card-content and gallery-card
                    }
                } else {
                    echo '<div class="no-products">No products found</div>';
                }
                ?>
            </div>
        </div>
    </main>


    <!-- Image Viewer Modal -->
    <div id="imageViewer" class="image-viewer">
        <span class="close-viewer" onclick="closeImageViewer()">&times;</span>
        <div class="viewer-nav">
            <div class="viewer-arrow" onclick="navigateImageViewer(-1)">&#10094;</div>
            <div class="viewer-arrow" onclick="navigateImageViewer(1)">&#10095;</div>
        </div>
        <div class="image-viewer-content">
            <img id="viewedImage" src="" alt="Product Image">
        </div>
    </div>

    <script>
        // Filter functionality
document.addEventListener('DOMContentLoaded', function() {
    const filterButtons = document.querySelectorAll('.filter-button');
    const galleryCards = document.querySelectorAll('.gallery-card');
    
    // Show loading spinner (optional - if you have many products)
    // document.getElementById('loadingSpinner').style.display = 'block';
    
    // Filter products when a button is clicked
    filterButtons.forEach(button => {
        button.addEventListener('click', function() {
            const filterValue = this.getAttribute('data-filter');
            
            // Update active button
            filterButtons.forEach(btn => btn.classList.remove('active'));
            this.classList.add('active');
            
            // Filter cards
            galleryCards.forEach(card => {
                const cardShape = card.getAttribute('data-shape');
                
                if (filterValue === 'all' || cardShape === filterValue) {
                    card.style.display = 'block';
                } else {
                    card.style.display = 'none';
                }
            });
            
            // Hide loading spinner after filtering is done
            // document.getElementById('loadingSpinner').style.display = 'none';
        });
    });
    
    // Hide loading spinner when page is loaded
    // document.getElementById('loadingSpinner').style.display = 'none';
});
        // Image Viewer functionality
        let currentImageIndex = 0;
        const allProductImages = [];

        function openImageViewer(imageSrc) {
            // Get all product images on the page
            const productImages = document.querySelectorAll('.gallery-card img');
            allProductImages.length = 0; // Clear array
            
            productImages.forEach(img => {
                allProductImages.push(img.src);
            });
            
            // Find the index of the clicked image
            currentImageIndex = allProductImages.indexOf(imageSrc);
            
            // Set the image source and show the viewer
            document.getElementById('viewedImage').src = imageSrc;
            document.getElementById('imageViewer').style.display = 'block';
            document.body.style.overflow = 'hidden'; // Prevent scrolling
        }

        function closeImageViewer() {
            document.getElementById('imageViewer').style.display = 'none';
            document.body.style.overflow = 'auto'; // Re-enable scrolling
        }

        function navigateImageViewer(direction) {
            currentImageIndex += direction;
            
            // Wrap around if at beginning or end
            if (currentImageIndex >= allProductImages.length) {
                currentImageIndex = 0;
            } else if (currentImageIndex < 0) {
                currentImageIndex = allProductImages.length - 1;
            }
            
            document.getElementById('viewedImage').src = allProductImages[currentImageIndex];
        }

        // Close viewer when clicking outside the image
        document.getElementById('imageViewer').addEventListener('click', function(e) {
            if (e.target === this || e.target.classList.contains('image-viewer-content')) {
                closeImageViewer();
            }
        });

        // Prevent closing when clicking on the image or navigation elements
        document.getElementById('viewedImage').addEventListener('click', function(e) {
            e.stopPropagation();
        });

        document.querySelector('.viewer-nav').addEventListener('click', function(e) {
            e.stopPropagation();
        });

        // Keyboard navigation
        document.addEventListener('keydown', function(e) {
            const viewer = document.getElementById('imageViewer');
            if (viewer.style.display === 'block') {
                if (e.key === 'Escape') {
                    closeImageViewer();
                } else if (e.key === 'ArrowLeft') {
                    navigateImageViewer(-1);
                } else if (e.key === 'ArrowRight') {
                    navigateImageViewer(1);
                }
            }
        });
    </script>
</body>
</html>