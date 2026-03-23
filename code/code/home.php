<?php
session_start(); // Start the session
$isLoggedIn = isset($_SESSION['user_id']); // Check if the user is logged in

// Database connection
require_once 'db.php';

// Fetch first three services from the database
$services = [];
try {
    $q = "SELECT * FROM tbl_service LIMIT 3";
    $services = mysqli_query($mysql, $q);
} catch (Exception $e) {
    $services = []; // Empty array if there's an error
}

// Fetch reviews from the database with user names
$reviews = [];
try {
    $reviewQuery = "SELECT f.*, u.uname 
                   FROM tbl_feedback f 
                   JOIN tbl_user u ON f.user_id = u.user_id 
                   ORDER BY f.date DESC 
                   LIMIT 3";
    $reviews = mysqli_query($mysql, $reviewQuery);
} catch (Exception $e) {
    $reviews = []; // Empty array if there's an error
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nail Salon Management System</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Pacifico&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/4.6.0/remixicon.min.css" rel="stylesheet">
    <link rel="stylesheet" href="home.css">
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
            border-radius: 5px;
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
    <nav class="nav">
        <div class="nav-container">
            <div class="nav-content">
                <div class="nav-logo">
                    <span class="logo-text">Glossify</span>
                </div>
                <div class="nav-links">
                    <a href="home.php" class="nav-link active">Home</a>
                    <a href="service.php" class="nav-link">Services</a>
                    <a href="aftercare.php" class="nav-link">After care</a>
                    <a href="artitswork.php" class="nav-link">Artist work</a>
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
                            <button class="icon-button" onclick="toggleDropdown()">
                                <i class="ri-user-line"></i>
                            </button>
                            <div class="dropdown-content" id="dropdownContent">
                                <a href="profile.php">Profile</a>
                                <a href="listapp.php">Appointments</a>
                                <a href="orderhistory.php">Order</a>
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
        <section class="hero">
            <div class="hero-overlay"></div>
            <div class="hero-content">
                <div class="hero-text">
                    <h1 class="hero-title">Discover Your Perfect Style</h1>
                    <p class="hero-description">Experience luxury nail care with our professional artists and premium services.</p>
                    <a href="bookapp.php" class="button">Book Appointment</a>
                </div>
            </div>
        </section>

        <section class="section section-white">
            <div class="section-container">
                <h2 class="section-title">Our Popular Services</h2>
                <div class="services-grid">
                    <?php foreach ($services as $service): ?>
                        <div class="service-card">
                            <img src="./admin/<?php echo htmlspecialchars($service['pic']); ?>" class="service-image" alt="<?php echo htmlspecialchars($service['name']); ?>">
                            <div class="service-content">
                                <h3 class="service-title"><?php echo htmlspecialchars($service['name']); ?></h3>
                                <p class="service-description"><?php echo htmlspecialchars($service['des']); ?></p>
                                <div class="service-footer">
                                    <span class="service-price">₹<?php echo htmlspecialchars($service['price']); ?></span>
                                    <a href="service.php?id=<?php echo $service['service_id']; ?>" class="service-link">Learn More →</a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
        

        <section class="section section-gray">
            <div class="section-container">
                <h2 class="section-title">Why Choose Us</h2>
                <div class="stats-grid">
                    <div class="stats-card">
                        <div class="stats-icon">
                            <i class="ri-user-star-line"></i>
                        </div>
                        <h3 class="stats-title">Expert Artists</h3>
                        <p class="stats-description">Professional and certified nail technicians</p>
                    </div>
                    <div class="stats-card">
                        <div class="stats-icon">
                            <i class="ri-shield-check-line"></i>
                        </div>
                        <h3 class="stats-title">Hygiene First</h3>
                        <p class="stats-description">Sterilized equipment and clean environment</p>
                    </div>
                    <div class="stats-card">
                        <div class="stats-icon">
                            <i class="ri-paint-brush-line"></i>
                        </div>
                        <h3 class="stats-title">Premium Products</h3>
                        <p class="stats-description">Using only high-quality nail care products</p>
                    </div>
                    <div class="stats-card">
                        <div class="stats-icon">
                            <i class="ri-calendar-check-line"></i>
                        </div>
                        <h3 class="stats-title">Easy Booking</h3>
                        <p class="stats-description">Online appointment system available 24/7</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="section section-white">
            <div class="section-container">
                <h2 class="section-title">Latest Trends</h2>
                <div class="trends-grid">
                    <div class="trend-card">
                        <img src="https://public.readdy.ai/ai/img_res/dccddfc4d444eb8f54ca7ac04169b26c.jpg" class="trend-image" alt="Trend 1">
                        <div class="trend-content">
                            <h3 class="trend-title">Minimalist Designs</h3>
                            <p class="trend-description">Simple yet sophisticated patterns</p>
                        </div>
                    </div>
                    <div class="trend-card">
                        <img src="https://public.readdy.ai/ai/img_res/c5975f64c2cd0857e4275167efd7e29b.jpg" class="trend-image" alt="Trend 2">
                        <div class="trend-content">
                            <h3 class="trend-title">Chrome Effects</h3>
                            <p class="trend-description">Stunning metallic finishes</p>
                        </div>
                    </div>
                    <div class="trend-card">
                        <img src="https://public.readdy.ai/ai/img_res/6def12603c45a0d98dce8c8c608d8a88.jpg" class="trend-image" alt="Trend 3">
                        <div class="trend-content">
                            <h3 class="trend-title">Abstract Art</h3>
                            <p class="trend-description">Creative and unique patterns</p>
                        </div>
                    </div>
                    <div class="trend-card">
                        <img src="https://public.readdy.ai/ai/img_res/d2e194a1cf5227418b1471904a71b038.jpg" class="trend-image" alt="Trend 4">
                        <div class="trend-content">
                            <h3 class="trend-title">Natural Glam</h3>
                            <p class="trend-description">Subtle sparkle and shine</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        
        <section class="section section-gray">
            <div class="section-container">
                <h2 class="section-title">Client Reviews</h2>
                <div class="reviews-grid">
                    <?php if (mysqli_num_rows($reviews) > 0): ?>
                        <?php while ($review = mysqli_fetch_assoc($reviews)): ?>
                            <div class="review-card">
                                <div class="review-header">
                                    <div class="review-avatar">
                                        <i class="ri-user-smile-line"></i>
                                    </div>
                                    <div class="review-info">
                                        <h4><?php echo htmlspecialchars($review['uname']); ?></h4>
                                    </div>
                                </div>
                                <p class="review-text">"<?php echo htmlspecialchars($review['content']); ?>"</p>
                                <small class="review-date"><?php echo date('F j, Y', strtotime($review['date'])); ?></small>
                            </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <div class="review-card">
                            <p class="review-text">No reviews yet. Be the first to leave feedback!</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </section>
    </main>

    <footer class="footer">
        <div class="footer-container">
            <div class="footer-grid">
                <div>
                    <h3 class="footer-title">About Us</h3>
                    <p class="footer-description">Professional nail care services with a focus on quality and customer satisfaction.</p>
                </div>
                <div>
                    <h3 class="footer-title">Contact Info</h3>
                    <ul class="footer-contact">
                        <li>Phone: 9876543210</li>
                        <li>Email:glossify662@gmail.com</li>
                    </ul>
                </div>
                <div>
                    <h3 class="footer-title">Follow Us</h3>
                    <div class="social-links">
                        <a href="#" class="social-link">
                            <i class="ri-facebook-fill"></i>
                        </a>
                        <a href="#" class="social-link">
                            <i class="ri-instagram-line"></i>
                        </a>
                        <a href="#" class="social-link">
                            <i class="ri-twitter-fill"></i>
                        </a>
                        <a href="#" class="social-link">
                            <i class="ri-pinterest-fill"></i>
                        </a>
                    </div>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2025 Nail Salon. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script >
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
    </script>
</body>

</html>