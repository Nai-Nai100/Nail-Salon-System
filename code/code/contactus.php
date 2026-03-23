<?php
session_start();

// Check if user is logged in
$isLoggedIn = isset($_SESSION['user_id']);
$userId = $_SESSION['user_id'] ?? null;

if (isset($_POST['send'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $subject = $_POST['subject'];
    $message = $_POST['message'];

    require 'db.php';
    $q = "INSERT INTO tbl_contact (message, name, subject, email) VALUES ('$message', '$name', '$subject', '$email')";
    $res = mysqli_query($mysql, $q);
    if ($res) {
       header("location:contactafter.html");
    } else {
        echo "<script>alert('Error: " . mysqli_error($mysql) . "');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - Nail Salon</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Pacifico&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.5.0/fonts/remixicon.css" rel="stylesheet">
    <link rel="stylesheet" href="contactus.css">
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
            font-weight:bold;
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
        .footer {
    background-color: #111827;
    color: white;
    padding: 40px 0;
}

.footer-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
}

.footer-section h3 {
    font-size: 20px;
    font-weight: 600;
    margin-bottom: 16px;
}

.footer-section p, .footer-section ul {
    color: #9ca3af;
}

.footer-section ul {
    list-style: none;
    padding: 0;
}

.footer-section ul li {
    margin: 8px 0;
}

.social-icons {
    display: flex;
    gap: 16px;
}

.social-icons a {
    color: white;
    font-size: 20px;
}

.footer-bottom {
    border-top: 1px solid #374151;
    padding-top: 20px;
    text-align: center;
    color: #9ca3af;
}
    </style>
</head>

<body class="body">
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
                    <a href="artitswork.php" class="nav-link">Artist work</a>
                    <a href="shop.php" class="nav-link">Shop</a>
                    <a href="bookapp.php" class="nav-link ">Book Now</a>
                    <a href="contactus.php" class="nav-link active">Contact</a>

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
            <div class="contact-section">
                <div class="contact-card">
                    <h1 class="contact-title">Get in Touch</h1>
                    <div class="contact-info-grid">
                        <!-- Contact Information -->
                        <div class="contact-info">
                            <h2 class="info-title">Contact Information</h2>
                            <div class="info-item">
                                <div class="info-icon">
                                    <i class="ri-phone-line"></i>
                                </div>
                                <div>
                                    <p class="info-label">Phone</p>
                                    <a href=""class="info-link"> 9876543210</a>
                                </div>
                            </div>
                            <div class="info-item">
                                <div class="info-icon">
                                    <i class="ri-mail-line"></i>
                                </div>
                                <div>
                                    <p class="info-label">Email</p>
                                    <a href="mailto:info@nailsalon.com" class="info-link">glossify662@gmail.com</a>
                                </div>
                            </div>
                        </div>

                        <!-- Business Hours -->
                        <div class="business-hours">
                            <h2 class="info-title">Business Hours</h2>
                            <div class="hours-grid">
                                <div class="hours-item">
                                    <span class="hours-day">Monday - Friday</span>
                                    <span class="hours-time">9:00 AM - 8:00 PM</span>
                                </div>
                                <div class="hours-item">
                                    <span class="hours-day">Saturday</span>
                                    <span class="hours-time">9:00 AM - 7:00 PM</span>
                                </div>
                                <div class="hours-item">
                                    <span class="hours-day">Sunday</span>
                                    <span class="hours-time">10:00 AM - 6:00 PM</span>
                                </div>
                            </div>
                            <div class="social-links">
                                <h3 class="social-title">Follow Us</h3>
                                <div class="social-icons">
                                    <a href="#" class="social-icon">
                                        <i class="ri-instagram-line"></i>
                                    </a>
                                    <a href="#" class="social-icon">
                                        <i class="ri-facebook-line"></i>
                                    </a>
                                    <a href="#" class="social-icon">
                                        <i class="ri-twitter-x-line"></i>
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Send Us a Message -->
                        <div class="message-section">
                            <h2 class="message-title">Send Us a Message</h2>
                            <form id="contactForm" class="contact-form" method="post">
                                <div class="form-grid">
                                    <div class="form-group">
                                        <label class="form-label">Full Name</label>
                                        <input type="text" name="name" class="form-input" required>
                                    </div>
                                    <div class="form-group">
                                        <label class="form-label">Email Address</label>
                                        <input type="email" name="email" class="form-input" required>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Subject</label>
                                    <select name="subject" class="form-select">
                                        <option>General Inquiry</option>
                                        <option>Appointment Question</option>
                                        <option>Service Information</option>
                                        <!-- <option>Feedback</option> -->
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Message</label>
                                    <textarea rows="4" name="message" class="form-textarea" required></textarea>
                                </div>
                                <button type="submit" name="send" class="form-button">Send Message</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    
    <footer class="footer">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-section">
                    <h3>About Us</h3>
                    <p>Professional nail care services with a focus on quality and customer satisfaction.</p>
                </div>
                <div class="footer-section">
                    <h3>Contact Info</h3>
                    <ul>
                        <li>Phone: 9876543210</li>
                        <li>Email: glossify662@gmail.com</li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h3>Follow Us</h3>
                    <div class="social-icons">
                        <a href="#"><i class="ri-facebook-fill"></i></a>
                        <a href="#"><i class="ri-instagram-line"></i></a>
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
</body>
<script src="dropdwon.js"></script>
</html>

