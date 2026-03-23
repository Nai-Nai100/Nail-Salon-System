<?php
session_start();

// Check if user is logged in
$isLoggedIn = isset($_SESSION['user_id']);
$userId = $_SESSION['user_id'] ?? null;

// Redirect to login if not logged in
// if (!$isLoggedIn) {
//     header('Location: login.php');
//     exit();
// }
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Services - Nail Salon</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Pacifico&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/4.6.0/remixicon.min.css" rel="stylesheet">
    <link rel="stylesheet" href="dropdown.css">
    <link rel="stylesheet" href="comman.css">
    <script src="dropdwon.js"></script>
    <style>
        /* Custom Fonts */
        @import url('https://fonts.googleapis.com/css2?family=Pacifico&display=swap');
        @import url('https://cdn.jsdelivr.net/npm/remixicon@4.5.0/fonts/remixicon.css');
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;0,800;0,900;1,400;1,500;1,600;1,700;1,800;1,900&display=swap');
        
        /* Base Styles */
        body {
            font-family: 'Playfair Display', serif;
            background-color: white;
            margin: 0;
            padding: 0;
            color: #333;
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


        /* Main Content */
        main {
            margin-top: 80px;
            min-height: calc(100vh - 80px);
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 48px 16px;
        }

        .breadcrumbs {
            display: flex;
            align-items: center;
            color: #6B7280;
            margin-bottom: 48px;
            justify-content: center;
        }

        .breadcrumbs a {
            color: #6B7280;
            text-decoration: none;
        }

        .breadcrumbs a:hover {
            color: #FF69B4;
        }

        .breadcrumbs span {
            margin: 0 8px;
        }

        /* Filter Buttons */
        .filter-buttons {
            display: flex;
            flex-wrap: wrap;
            gap: 16px;
            justify-content: center;
            margin-bottom: 48px;
        }

        .filter-btn {
            padding: 12px 32px;
            border-radius: 9999px;
            font-size: 16px;
            cursor: pointer;
            transition: all 0.2s;
            border: 2px solid #FF69B4;
            background: none;
        }

        .filter-btn.active {
            background-color: #FF69B4;
            color: white;
        }

        .filter-btn:not(.active) {
            color: #FF69B4;
            background-color: white;
        }

        .filter-btn:not(.active):hover {
            background-color: #f9fafb;
        }

        /* Filter Controls */
        .filter-controls {
            display: flex;
            justify-content: flex-end;
            margin-bottom: 32px;
            gap: 16px;
        }

        .filter-select {
            padding: 8px 12px;
            border-radius: 8px;
            border: 1px solid #D1D5DB;
            font-size: 14px;
            outline: none;
        }

        .filter-select:focus {
            border-color: #FF69B4;
            box-shadow: 0 0 0 1px #FF69B4;
        }

        /* Services Grid */
        .services-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 32px;
        }

        .service-card {
            background-color: white;
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            cursor: pointer;
            transition: box-shadow 0.2s;
        }

        .service-card:hover {
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
        }

        .service-image {
            position: relative;
            height: 192px;
        }

        .service-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .service-details {
            padding: 24px;
        }

        .service-name {
            font-size: 20px;
            font-weight: 600;
            color: #111827;
            margin-bottom: 8px;
        }

        .service-description {
            color: #6B7280;
            margin-top: 8px;
        }

        .service-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 16px;
        }

        .service-price {
            color: #FF69B4;
            font-weight: 600;
        }

        .service-duration {
            color: #6B7280;
        }

        /* Modal */
        .service-modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 1000;
            align-items: center;
            justify-content: center;
        }

        .service-modal.active {
            display: flex;
        }

        .modal-container {
            position: relative;
            width: 100%;
            max-width: 896px;
            margin: 32px auto;
            padding: 0 16px;
        }

        .modal-content {
            background-color: white;
            border-radius: 12px;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        .modal-close {
            position: absolute;
            top: 16px;
            right: 16px;
            color: #9CA3AF;
            background: none;
            border: none;
            cursor: pointer;
        }

        .modal-close:hover {
            color: #6B7280;
        }

        .modal-close i {
            font-size: 24px;
        }

        .modal-body {
            padding: 45px;
        }

        .modal-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 32px;
        }

        .modal-image img {
            width: 100%;
            height: 256px;
            object-fit: cover;
            border-radius: 8px;
        }

        .modal-title {
            font-size: 24px;
            font-weight: 700;
            color: #111827;
            margin-bottom: 16px;
        }

        .modal-description {
            color: #6B7280;
            margin-top: 16px;
        }

        .modal-price-container {
            margin-top: 24px;
        }

        .modal-price-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .modal-price {
            font-size: 24px;
            font-weight: 700;
            color: #FF69B4;
        }

        .modal-duration {
            color: #6B7280;
        }

        .modal-book-btn {
            display: block;
            width: 100%;
            background-color: #FF69B4;
            color: white;
            padding: 16px;
            border-radius: 9999px;
            font-size: 18px;
            font-weight: 500;
            text-align: center;
            text-decoration: none;
            margin-top: 32px;
            border: none;
            cursor: pointer;
            transition: background-color 0.2s;
        }

        .modal-book-btn:hover {
            background-color: #ff5aa6;
        }

        /* Footer */
        footer {
            background-color: #111827;
        }

        .footer-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 48px 16px;
        }

        .footer-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 32px;
        }

        .footer-section h3 {
            color: white;
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 16px;
        }

        .footer-section p {
            color: white;
            line-height: 1.5;
        }

        .footer-section ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .footer-section li {
            margin-bottom: 8px;
            color: white;
        }

        .footer-section a {
            color: white;
            text-decoration: none;
            transition: color 0.2s;
        }

        .footer-section a:hover {
            color: white;
        }

        .footer-section li:last-child {
            margin-bottom: 0;
            color: white;
        }

        .footer-social {
            display: flex;
            gap: 16px;
        }

        .footer-social a {
            color: white;
            font-size: 20px;
        }

        .footer-social a:hover {
            color: white;
        }

        .footer-bottom {
            margin-top: 32px;
            padding-top: 32px;
            border-top: 1px solid #374151;
        }

        .footer-bottom p {
            text-align: center;
            color: white;
            margin: 0;
        }

        .nav-link.active {
            color: #ff69b4;
            border-bottom: 2px solid #ff69b4;
        }

        /* Responsive Styles */
        @media (min-width: 768px) {
            .nav-links {
                display: flex;
                align-items: center;
            }

            .services-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .footer-grid {
                grid-template-columns: repeat(4, 1fr);
            }

            .modal-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (min-width: 1024px) {
            .services-grid {
                grid-template-columns: repeat(3, 1fr);
            }
        }

        /* Filter Buttons */
        .filter-buttons {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            justify-content: center;
            margin-bottom: 48px;
            padding: 0 16px;
        }

        .filter-btn {
            padding: 10px 24px;
            border-radius: 9999px;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
            border: 2px solid #FF69B4;
            background: none;
            font-family: 'Playfair Display', serif;
            letter-spacing: 0.5px;
        }

        .filter-btn.active {
            background-color: #FF69B4;
            color: white;
            box-shadow: 0 4px 6px rgba(255, 105, 180, 0.2);
        }

        .filter-btn:not(.active) {
            color: #FF69B4;
            background-color: white;
        }

        .filter-btn:not(.active):hover {
            background-color: #FFF0F5;
            transform: translateY(-2px);
        }

        /* Filter Controls */
        .filter-controls {
            display: flex;
            justify-content: center;
            margin-bottom: 32px;
            gap: 12px;
            flex-wrap: wrap;
            padding: 0 16px;
        }

        .filter-select {
            padding: 10px 16px;
            border-radius: 8px;
            border: 1px solid #E5E7EB;
            font-size: 14px;
            font-family: 'Playfair Display', serif;
            outline: none;
            background-color: white;
            color: #4B5563;
            min-width: 160px;
            transition: all 0.3s ease;
            appearance: none;
            background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6 9 12 15 18 9'%3e%3c/polyline%3e%3c/svg%3e");
            background-repeat: no-repeat;
            background-position: right 10px center;
            background-size: 16px;
        }

        .filter-select:focus {
            border-color: #FF69B4;
            box-shadow: 0 0 0 2px rgba(255, 105, 180, 0.2);
        }

        /* Responsive adjustments */
        @media (max-width: 640px) {
            .filter-buttons {
                gap: 8px;
            }

            .filter-btn {
                padding: 8px 16px;
                font-size: 13px;
            }

            .filter-controls {
                flex-direction: column;
                align-items: center;
            }

            .filter-select {
                width: 100%;
                max-width: 240px;
            }
        }

        @media (min-width: 768px) {
            .filter-buttons {
                gap: 16px;
            }

            .filter-btn {
                padding: 12px 28px;
                font-size: 15px;
            }
        }

        /* Book Now button in service cards */
        /* Book Now button styles */
        .book-now-btn {
            display: inline-block;
            padding: 10px 20px;
            background-color: #FF69B4;
            color: white;
            border: none;
            border-radius: 10px;
            font-family: 'Playfair Display', serif;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 15px;
            text-decoration: none;
            text-align: center;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        .book-now-btn:hover {
            background-color: #ff5aa6;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
        }

        .book-now-btn:active {
            transform: translateY(0);
            box-shadow: 0 2px 3px rgba(0, 0, 0, 0.1);
        }

        @media (max-width: 768px) {
            .book-now-btn {
                padding: 8px 16px;
                font-size: 13px;
            }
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
                    <a href="home.php" class="nav-link ">Home</a>
                    <a href="service.php" class="nav-link active">Services</a>
                    <a href="aftercare.php" class="nav-link">After care</a>
                    <a href="artitswork.php" class="nav-link">Artist work</a>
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

    <main>
        <div class="container">
            <div class="text-center mb-12">
                <div class="breadcrumbs">
                    <a href="home.php">Home</a>
                    <span>></span>
                    <span>Services</span>
                </div>
            </div>
            <div class="filter-buttons">
                <button class="filter-btn active" data-category="all">All</button>
                <button class="filter-btn" data-category="extensions">Nail Extensions</button>
                <button class="filter-btn" data-category="manicure">Manicure</button>
                <button class="filter-btn" data-category="pedicure">Pedicure</button>
            </div>
            <div class="filter-controls">
                <select id="priceFilter" class="filter-select">
                    <option value="">Price Range</option>
                    <option value="0-300">₹0 - ₹300</option>
                    <option value="301-500">₹301 - ₹500</option>
                    <option value="501+">₹501 - ₹1000</option>
                </select>
                <select id="durationFilter" class="filter-select">
                    <option value="">Duration</option>
                    <option value="30">30 mins</option>
                    <option value="60">60 mins</option>
                    <option value="90">90 mins</option>
                </select>
                <select id="sortFilter" class="filter-select">
                    <option value="popular">Most Popular</option>
                    <option value="priceAsc">Price: Low to High</option>
                    <option value="priceDesc">Price: High to Low</option>
                </select>
            </div>
            <div class="services-grid" id="servicesGrid">
                <?php
                require 'db.php';

                // Fetch services from database
                $sql = "SELECT * FROM tbl_service";
                $result = mysqli_query($mysql, $sql);


                if ($result->num_rows > 0) {
                    // Output data of each row
                    while ($row = $result->fetch_assoc()) {
                        // Extract numeric price for filtering
                        $price = (int)preg_replace('/[^0-9]/', '', $row["price"]);
                        // Extract numeric duration for filtering
                        $duration = (int)preg_replace('/[^0-9]/', '', $row["duration"]);

                        echo '
        <div class="service-card" 
             data-id="' . $row["service_id"] . '" 
             data-category="' . strtolower($row["category"]) . '" 
             data-price="' . $price . '" 
             data-duration="' . $duration . '">
            <div class="service-image">
               <img src="admin/' . $row["pic"] . '" alt="' . $row["name"] . '">
            </div>
            <div class="service-details">
                <h3 class="service-name">' . $row["name"] . '</h3>
                <p class="service-description">' . $row["des"] . '</p>
                <div class="service-meta">
                    <span class="service-price">₹' . $row["price"] . '</span>
                    <span class="service-duration">' . $row["duration"] . ' mins</span>
                </div>
                <a href="bookapp.php?service_id=' . $row["service_id"] . '&name=' . urlencode($row["name"]) . '&description=' . urlencode($row["des"]) . '&price=' . urlencode($row["price"]) . '&duration=' . urlencode($row["duration"]) . '&image=' . urlencode('admin/' . $row["pic"]) . '" class="book-now-btn">Book Now</a>
            </div>
        </div>
        ';
                    }
                } else {
                    echo "<p>No services found</p>";
                }
                ?>

            </div>
        </div>
        <div id="serviceModal" class="service-modal">
            <div class="modal-container">
                <div class="modal-content">
                    <button class="modal-close" onclick="closeServiceModal()">
                        <i class="ri-close-line"></i>
                    </button>
                    <div class="modal-body" id="modalContent">
                        <!-- Modal content will be rendered here by JavaScript -->
                    </div>
                </div>
            </div>
        </div>
    </main>
    <footer>
        <div class="footer-container">
            <div class="footer-grid">
                <div class="footer-section">
                    <h3>About Us</h3>
                    <p>Professional nail care services with a focus on quality and customer satisfaction.</p>
                </div>
                <div class="footer-section">
                    <h3>Contact</h3>
                    <ul>
                        <li>Phone: 9876543210</li>
                        <li>Email: glossify662@gmail.com</li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h3>Follow Us</h3>
                    <div class="footer-social">
                        <a href="#"><i class="ri-facebook-fill"></i></a>
                        <a href="#"><i class="ri-instagram-fill"></i></a>
                        <a href="#"><i class="ri-twitter-fill"></i></a>
                        <a href="#"><i class="ri-pinterest-fill"></i></a>
                    </div>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2025 Nail Salon. All rights reserved.</p>
            </div>
        </div>
    </footer>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // DOM elements
            const servicesGrid = document.getElementById('servicesGrid');
            const serviceCards = document.querySelectorAll('.service-card');
            const serviceModal = document.getElementById('serviceModal');
            const modalContent = document.getElementById('modalContent');
            const filterBtns = document.querySelectorAll('.filter-btn');
            const priceFilter = document.getElementById('priceFilter');
            const durationFilter = document.getElementById('durationFilter');
            const sortFilter = document.getElementById('sortFilter');

            // Current filter state
            let currentCategory = 'all';
            let currentPriceRange = '';
            let currentDuration = '';
            let currentSort = 'popular';

            // Filter services based on current filters
            function filterServices() {
                serviceCards.forEach(card => {
                    const category = card.dataset.category;
                    const price = parseInt(card.dataset.price);
                    const duration = parseInt(card.dataset.duration);

                    // Category filter
                    const categoryMatch = currentCategory === 'all' || category === currentCategory;

                    // Price filter
                    let priceMatch = true;
                    if (currentPriceRange) {
                        if (currentPriceRange === '0-300') {
                            priceMatch = price >= 0 && price <= 300;
                        } else if (currentPriceRange === '301-500') {
                            priceMatch = price >= 301 && price <= 500;
                        } else if (currentPriceRange === '501+') {
                            priceMatch = price >= 501;
                        }
                    }

                    // Duration filter
                    let durationMatch = true;
                    if (currentDuration) {
                        durationMatch = duration === parseInt(currentDuration);
                    }

                    // Show/hide based on filters
                    if (categoryMatch && priceMatch && durationMatch) {
                        card.style.display = 'block';
                    } else {
                        card.style.display = 'none';
                    }
                });

                // Sort services
                sortServices();
            }

            // Sort services based on current sort option
            function sortServices() {
                const visibleCards = Array.from(serviceCards).filter(card => card.style.display !== 'none');

                visibleCards.sort((a, b) => {
                    const priceA = parseInt(a.dataset.price);
                    const priceB = parseInt(b.dataset.price);

                    if (currentSort === 'priceAsc') {
                        return priceA - priceB;
                    } else if (currentSort === 'priceDesc') {
                        return priceB - priceA;
                    }
                    // Default: popular (keep original order)
                    return 0;
                });

                // Re-append cards in sorted order
                visibleCards.forEach(card => {
                    servicesGrid.appendChild(card);
                });
            }

            // Open modal with service details
            function openServiceModal(serviceId) {
                const serviceCard = document.querySelector(`.service-card[data-id="${serviceId}"]`);
                if (serviceCard) {
                    const name = serviceCard.querySelector('.service-name').textContent;
                    const description = serviceCard.querySelector('.service-description').textContent;
                    const price = serviceCard.querySelector('.service-price').textContent;
                    const duration = serviceCard.querySelector('.service-duration').textContent;
                    const image = serviceCard.querySelector('.service-image img').src;

                    // Encode parameters for URL
                    const encodedName = encodeURIComponent(name);
                    const encodedDesc = encodeURIComponent(description);
                    const encodedImage = encodeURIComponent(image);
                    const encodedPrice = encodeURIComponent(price);
                    const encodedDuration = encodeURIComponent(duration);

                    modalContent.innerHTML = `
                        <div class="modal-grid">
                            <div class="modal-image">
                                <img src="${image}" alt="${name}">
                            </div>
                            <div>
                                <h2 class="modal-title">${name}</h2>
                                <p class="modal-description">${description}</p>
                                <div class="modal-price-container">
                                    <div class="modal-price-row">
                                        <span class="modal-price">${price}</span>
                                        <span class="modal-duration">${duration}</span>
                                    </div>
                                </div>
                                <a href="bookapp.php?service_id=${serviceId}&name=${encodedName}&description=${encodedDesc}&price=${encodedPrice}&duration=${encodedDuration}&image=${encodedImage}" 
                                   class="modal-book-btn">Book Now</a>
                            </div>
                        </div>
                    `;
                    serviceModal.classList.add('active');
                    document.body.style.overflow = 'hidden'; // Prevent scrolling when modal is open
                }
            }

            // Close modal
            function closeServiceModal() {
                serviceModal.classList.remove('active');
                document.body.style.overflow = ''; // Re-enable scrolling
            }

            // Event listeners
            filterBtns.forEach(btn => {
                btn.addEventListener('click', () => {
                    filterBtns.forEach(b => b.classList.remove('active'));
                    btn.classList.add('active');
                    currentCategory = btn.dataset.category;
                    filterServices();
                });
            });

            priceFilter.addEventListener('change', function() {
                currentPriceRange = this.value;
                filterServices();
            });

            durationFilter.addEventListener('change', function() {
                currentDuration = this.value;
                filterServices();
            });

            sortFilter.addEventListener('change', function() {
                currentSort = this.value;
                filterServices();
            });

            // Close modal when clicking outside content
            serviceModal.addEventListener('click', function(e) {
                if (e.target === serviceModal) {
                    closeServiceModal();
                }
            });

            // Close modal with Escape key
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape' && serviceModal.classList.contains('active')) {
                    closeServiceModal();
                }
            });

            // Initialize filters
            filterServices();
        });
    </script>
    <script src="dropdwon.js"></script>
</body>

</html>