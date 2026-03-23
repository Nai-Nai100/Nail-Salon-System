<?php
session_start(); // Start the session
$isLoggedIn = isset($_SESSION['user_id']); // Check if the user is logged in
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nail Salon Management System - Aftercare</title>
    <link rel="stylesheet" href="https://cdn.tailwindcss.com/3.4.16">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Pacifico&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.5.0/fonts/remixicon.css" rel="stylesheet">
    <link rel="stylesheet" href="comman.css">
    <link rel="stylesheet" href="dropdown.css">
    <link rel="stylesheet" href="aftercare.css">
<script src="dropdwon.js"></script>
</head>

<body>
    <!-- Header/Navigation -->
    <nav class="nav">
        <div class="nav-container">
            <div class="nav-content">
                <div class="nav-logo">
                    <span class="logo-text">Glossify</span>
                </div>
                <div class="nav-links">
                    <a href="home.php" class="nav-link">Home</a>
                    <a href="service.php" class="nav-link">Services</a>
                    <a href="aftercare.php" class="nav-link active">After care</a>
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

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="hero-content">
                <div class="breadcrumb">
                    <a href="home.php" class="breadcrumb-link">Home</a>
                    <span class="breadcrumb-divider">/</span>
                    <span class="breadcrumb-active">Aftercare</span>
                </div>
                <h1 class="hero-title">Professional Nail Aftercare Guide</h1>
                <p class="hero-description">Extend the life of your beautiful nails with our comprehensive aftercare routines, expert tips, and professional product recommendations.</p>
            </div>
        </div>
    </section>

    <!-- Treatment Specific Aftercare Guides -->
    <section class="treatment-section">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Treatment-Specific Aftercare Guides</h2>
                <p class="section-description">Different nail treatments require specific aftercare routines. Select your treatment type below to learn how to maintain your nails properly.</p>
            </div>

            <div class="treatment-tabs">
                <div class="tab-buttons">
                    <button class="tab-button active" data-tab="gel">Gel Nails</button>
                    <button class="tab-button" data-tab="acrylic">Acrylic Nails</button>
                    <button class="tab-button" data-tab="natural">Natural Nails</button>
                </div>

                <div id="gel" class="tab-content active">
                    <div class="tab-content-wrapper">

                        <div class="tab-details">
                            <h3>Gel Nail Aftercare</h3>
                            <p>Gel nails require specific care to maintain their shine and durability. Follow these expert recommendations to keep your gel manicure looking fresh for weeks.</p>
                        </div>
                        <div class="tab-tips">
                            <div class="tip-card">
                                <div class="tip-icon">
                                    <i class="ri-sun-line"></i>
                                </div>
                                <div class="tip-content">
                                    <h4>Avoid Direct Sunlight</h4>
                                    <p>Prolonged exposure to UV rays can cause gel polish to fade and yellow. Apply SPF to your hands when going outdoors.</p>
                                </div>
                            </div>
                            <div class="tip-card">
                                <div class="tip-icon">
                                    <i class="ri-oil-line"></i>
                                </div>
                                <div class="tip-content">
                                    <h4>Apply Cuticle Oil Daily</h4>
                                    <p>Keep your cuticles and the skin around your nails hydrated to prevent the gel from lifting at the edges.</p>
                                </div>
                            </div>
                            <div class="tip-card">
                                <div class="tip-icon">
                                    <i class="ri-hand-heart-line"></i>
                                </div>
                                <div class="tip-content">
                                    <h4>Wear Gloves for Chores</h4>
                                    <p>Protect your gel nails from harsh chemicals and excessive water exposure by wearing gloves when cleaning or washing dishes.</p>
                                </div>
                            </div>
                            <div class="tip-card">
                                <div class="tip-icon">
                                    <i class="ri-file-damage-line"></i>
                                </div>
                                <div class="tip-content">
                                    <h4>Avoid Picking or Peeling</h4>
                                    <p>Never peel off gel polish as this damages your natural nail. Visit a professional for proper removal.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div id="acrylic" class="tab-content">
                    <div class="tab-content-wrapper">

                        <div class="tab-details">
                            <h3>Acrylic Nail Aftercare</h3>
                            <p>Acrylic nails are durable but require proper maintenance to prevent lifting and breakage. Follow these guidelines to maintain your acrylic extensions.</p>
                        </div>
                        <div class="tab-tips">
                            <div class="tip-card">
                                <div class="tip-icon">
                                    <i class="ri-calendar-check-line"></i>
                                </div>
                                <div class="tip-content">
                                    <h4>Schedule Regular Fills</h4>
                                    <p>Book fill appointments every 2-3 weeks to maintain the appearance and structural integrity of your acrylic nails.</p>
                                </div>
                            </div>
                            <div class="tip-card">
                                <div class="tip-icon">
                                    <i class="ri-water-flash-line"></i>
                                </div>
                                <div class="tip-content">
                                    <h4>Keep Nails Dry</h4>
                                    <p>Minimize prolonged water exposure as it can cause acrylic to lift. Dry thoroughly after washing hands or showering.</p>
                                </div>
                            </div>
                            <div class="tip-card">
                                <div class="tip-icon">
                                    <i class="ri-hammer-line"></i>
                                </div>
                                <div class="tip-content">
                                    <h4>Avoid Using as Tools</h4>
                                    <p>Don't use your acrylic nails to open cans, scratch labels, or perform other tasks that could cause breakage.</p>
                                </div>
                            </div>
                            <div class="tip-card">
                                <div class="tip-icon">
                                    <i class="ri-paint-brush-line"></i>
                                </div>
                                <div class="tip-content">
                                    <h4>Apply Top Coat Weekly</h4>
                                    <p>Refresh your acrylic nails with a clear top coat weekly to maintain shine and protect the color.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div id="natural" class="tab-content">
                    <div class="tab-content-wrapper">
                        <div class="tab-details">
                            <h3>Natural Nail Aftercare</h3>
                            <p>Natural nails need regular care to stay strong and healthy. These tips will help you maintain beautiful natural nails without extensions.</p>
                        </div>
                        <div class="tab-tips">
                            <div class="tip-card">
                                <div class="tip-icon">
                                    <i class="ri-scissors-line"></i>
                                </div>
                                <div class="tip-content">
                                    <h4>Regular Trimming</h4>
                                    <p>Keep your nails at a manageable length to prevent breakage and splitting. File in one direction to avoid weakening.</p>
                                </div>
                            </div>
                            <div class="tip-card">
                                <div class="tip-icon">
                                    <i class="ri-nutrition-line"></i>
                                </div>
                                <div class="tip-content">
                                    <h4>Balanced Diet</h4>
                                    <p>Consume foods rich in biotin, protein, and vitamins to promote nail strength and healthy growth from within.</p>
                                </div>
                            </div>
                            <div class="tip-card">
                                <div class="tip-icon">
                                    <i class="ri-shield-check-line"></i>
                                </div>
                                <div class="tip-content">
                                    <h4>Use Strengthening Base Coat</h4>
                                    <p>Apply a nail strengthener or fortifying base coat even when not wearing color polish to protect natural nails.</p>
                                </div>
                            </div>
                            <div class="tip-card">
                                <div class="tip-icon">
                                    <i class="ri-hand-sanitizer-line"></i>
                                </div>
                                <div class="tip-content">
                                    <h4>Gentle Polish Removal</h4>
                                    <p>Use acetone-free remover and avoid scrubbing or scraping to prevent nail damage during polish removal.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Step-by-Step Care Routines Section -->
    <section class="steps-section">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Step-by-Step Care Routines</h2>
                <p class="section-description">Follow these detailed routines to maintain your nails between salon visits and extend the life of your manicure.</p>
            </div>

            <div class="routine-container">
                <div class="routine-grid">
                    <!-- Daily Routine Card -->
                    <div class="routine-card">
                        <h3>Daily Nail Care Routine</h3>

                        <!-- Step 1 -->
                        <div class="step">

                            <div class="step-content">
                                <div class="step-number">1</div>
                                <div>
                                    <h4>Morning: Apply Cuticle Oil</h4>
                                    <p>Start your day by applying cuticle oil to your nail beds and gently massaging it in. This hydrates the cuticles and surrounding skin, preventing dryness and cracking.</p>
                                    <div class="step-checkbox">
                                        <input type="checkbox" id="step1">
                                        <label for="step1">Mark as completed</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Step 2 -->
                        <div class="step">
                            <div class="step-content">
                                <div class="step-number">2</div>
                                <div>
                                    <h4>Throughout Day: Protect Your Nails</h4>
                                    <p>Wear gloves when cleaning, washing dishes, or gardening. Limit contact with harsh chemicals and prolonged water exposure which can weaken nails and cause polish to chip.</p>
                                    <div class="step-checkbox">
                                        <input type="checkbox" id="step2">
                                        <label for="step2">Mark as completed</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Step 3 -->
                        <div class="step">

                            <div class="step-content">
                                <div class="step-number">3</div>
                                <div>
                                    <h4>Evening: Deep Moisturizing</h4>
                                    <p>Before bed, apply a rich hand cream and another layer of cuticle oil. For intensive treatment, wear cotton gloves overnight to lock in moisture and allow products to fully absorb.</p>
                                    <div class="step-checkbox">
                                        <input type="checkbox" id="step3">
                                        <label for="step3">Mark as completed</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Weekly Routine Card -->
                    <div class="routine-card">
                        <h3>Weekly Maintenance Routine</h3>

                        <!-- Step 1 -->
                        <div class="step">

                            <div class="step-content">
                                <div class="step-number">1</div>
                                <div>
                                    <h4>Gentle Shaping & Maintenance</h4>
                                    <p>File any rough edges using a fine-grit file. Always file in one direction to prevent nail splitting and keep the shape consistent with your original manicure.</p>
                                    <div class="tip-box">
                                        <p><strong>Tip:</strong> Never use metal files on gel or acrylic nails as they can cause separation of the enhancement from your natural nail.</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Step 2 -->
                        <div class="step">

                            <div class="step-content">
                                <div class="step-number">2</div>
                                <div>
                                    <h4>Refresh Your Top Coat</h4>
                                    <p>Apply a thin layer of clear top coat to seal your manicure and restore shine. Focus on the free edge (tip) of the nail to prevent chipping and extend the life of your polish.</p>
                                    <div class="tip-box">
                                        <p><strong>Warning:</strong> Allow each layer to dry completely before applying the next to prevent bubbling and peeling.</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Step 3 -->
                        <div class="step">

                            <div class="step-content">
                                <div class="step-number">3</div>
                                <div>
                                    <h4>Exfoliate & Deep Condition</h4>
                                    <p>Use a gentle hand scrub to exfoliate dead skin cells, followed by a rich hand mask or intensive moisturizing treatment. This keeps the skin around your nails healthy and prevents hangnails.</p>
                                    <div class="step-checkbox">
                                        <input type="checkbox" id="step6">
                                        <label for="step6">Mark as completed</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Troubleshooting Section -->
    <section class="troubleshooting-section">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Nail Troubleshooting Guide</h2>
                <p class="section-description">Identify common nail issues and learn how to address them properly to maintain healthy nails.</p>
            </div>

            <div class="issue-grid">
                <div class="issue-card">
                    <div class="issue-header">
                        <div class="issue-icon">
                            <i class="ri-error-warning-line"></i>
                        </div>
                        <div>
                            <h3>Lifting Gel or Acrylic</h3>
                            <p>When your enhancement begins separating from the natural nail</p>
                        </div>
                    </div>
                    <div class="issue-image">
                        <img src="../photo/lifting.png" alt="Lifting Nail">
                    </div>
                    <div class="do-dont-list">
                        <div class="do-item">
                            <div class="do-icon">
                                <i class="ri-checkbox-circle-line"></i>
                            </div>
                            <p><strong>Do:</strong> Keep the area clean and dry to prevent moisture and bacteria from getting trapped.</p>
                        </div>
                        <div class="do-item">
                            <div class="do-icon">
                                <i class="ri-checkbox-circle-line"></i>
                            </div>
                            <p><strong>Do:</strong> Schedule an appointment with your nail technician as soon as possible for a proper repair.</p>
                        </div>
                        <div class="dont-item">
                            <div class="dont-icon">
                                <i class="ri-close-circle-line"></i>
                            </div>
                            <p><strong>Don't:</strong> Pick at or try to fix the lifting yourself, as this can cause further damage.</p>
                        </div>
                        <div class="dont-item">
                            <div class="dont-icon">
                                <i class="ri-close-circle-line"></i>
                            </div>
                            <p><strong>Don't:</strong> Apply nail glue or other adhesives as a DIY fix, which can trap bacteria.</p>
                        </div>
                    </div>
                    <div class="warning-box">
                        <p><strong>Warning:</strong> If lifting is accompanied by pain, redness, or swelling, consult a healthcare professional as this may indicate an infection.</p>
                    </div>
                </div>

                <div class="issue-card">
                    <div class="issue-header">
                        <div class="issue-icon">
                            <i class="ri-file-damage-line"></i>
                        </div>
                        <div>
                            <h3>Chipping or Cracking</h3>
                            <p>When your polish or enhancement develops chips or cracks</p>
                        </div>
                    </div>
                    <div class="issue-image">
                        <img src="../photo/creaked.jpeg" alt="Chipped Nail" style="width: 250px; height: 250px;">
                    </div>
                    <div class="do-dont-list">
                        <div class="do-item">
                            <div class="do-icon">
                                <i class="ri-checkbox-circle-line"></i>
                            </div>
                            <p><strong>Do:</strong> For minor chips in regular polish, apply a small amount of matching polish to fill in the chip, then seal with top coat.</p>
                        </div>
                        <div class="do-item">
                            <div class="do-icon">
                                <i class="ri-checkbox-circle-line"></i>
                            </div>
                            <p><strong>Do:</strong> File any sharp edges gently to prevent further cracking or snagging.</p>
                        </div>
                        <div class="dont-item">
                            <div class="dont-icon">
                                <i class="ri-close-circle-line"></i>
                            </div>
                            <p><strong>Don't:</strong> Use your teeth or tools to break off the chipped portion, which can damage your natural nail.</p>
                        </div>
                        <div class="dont-item">
                            <div class="dont-icon">
                                <i class="ri-close-circle-line"></i>
                            </div>
                            <p><strong>Don't:</strong> Apply thick layers of polish to fix chips, as this will create an uneven surface prone to more chipping.</p>
                        </div>
                    </div>
                    <div class="tip-box">
                        <p><strong>Tip:</strong> For gel or acrylic cracks, professional repair is recommended to prevent water and bacteria from getting trapped under the enhancement.</p>
                    </div>
                </div>

                <div class="issue-card">
                    <div class="issue-header">
                        <div class="issue-icon">
                            <i class="ri-contrast-drop-line"></i>
                        </div>
                        <div>
                            <h3>Yellowing or Discoloration</h3>
                            <p>When your clear or light-colored enhancements turn yellow</p>
                        </div>
                    </div>
                    <div class="issue-image">
                        <img src="../photo/YELLOW.jpg" alt="Yellowed Nails">
                    </div>
                    <div class="do-dont-list">
                        <div class="do-item">
                            <div class="do-icon">
                                <i class="ri-checkbox-circle-line"></i>
                            </div>
                            <p><strong>Do:</strong> Apply a UV-protective top coat to prevent yellowing from sun exposure.</p>
                        </div>
                        <div class="do-item">
                            <div class="do-icon">
                                <i class="ri-checkbox-circle-line"></i>
                            </div>
                            <p><strong>Do:</strong> Avoid products containing harsh chemicals like hair dye or cleaning products without gloves.</p>
                        </div>
                        <div class="dont-item">
                            <div class="dont-icon">
                                <i class="ri-close-circle-line"></i>
                            </div>
                            <p><strong>Don't:</strong> Use whitening toothpaste or bleach to remove yellowing, as these can damage the enhancement.</p>
                        </div>
                        <div class="dont-item">
                            <div class="dont-icon">
                                <i class="ri-close-circle-line"></i>
                            </div>
                            <p><strong>Don't:</strong> Smoke while wearing clear or light-colored enhancements, as nicotine causes yellowing.</p>
                        </div>
                    </div>
                    <div class="solution-box">
                        <p><strong>Solution:</strong> For severe yellowing, a professional can buff the surface and apply a fresh top coat, or you may need to have the enhancement removed and reapplied.</p>
                    </div>
                </div>

                <div class="issue-card">
                    <div class="issue-header">
                        <div class="issue-icon">
                            <i class="ri-surgical-mask-line"></i>
                        </div>
                        <div>
                            <h3>Brittle or Thin Natural Nails</h3>
                            <p>When your natural nails become weak after enhancement removal</p>
                        </div>
                    </div>
                    <div class="issue-image">
                        <img src="../photo/thin.jpeg" alt="Brittle Nails">
                    </div>
                    <div class="do-dont-list">
                        <div class="do-item">
                            <div class="do-icon">
                                <i class="ri-checkbox-circle-line"></i>
                            </div>
                            <p><strong>Do:</strong> Apply a nail strengthener or hardener specifically formulated for damaged nails.</p>
                        </div>
                        <div class="do-item">
                            <div class="do-icon">
                                <i class="ri-checkbox-circle-line"></i>
                            </div>
                            <p><strong>Do:</strong> Keep nails short while they recover and moisturize with cuticle oil several times daily.</p>
                        </div>
                        <div class="dont-item">
                            <div class="dont-icon">
                                <i class="ri-close-circle-line"></i>
                            </div>
                            <p><strong>Don't:</strong> Apply new enhancements immediately; give your natural nails time to recover.</p>
                        </div>
                        <div class="dont-item">
                            <div class="dont-icon">
                                <i class="ri-close-circle-line"></i>
                            </div>
                            <p><strong>Don't:</strong> Use your nails as tools for opening cans, scratching labels, etc., especially when they're weak.</p>
                        </div>
                    </div>
                    <div class="recovery-box">
                        <p><strong>Recovery:</strong> It typically takes 3-6 months for nails to fully recover after long-term enhancement use. Be patient and consistent with your strengthening routine.</p>
                    </div>
                </div>
            </div>

            <div class="professional-help">
                <h3>When to Seek Professional Help</h3>
                <div class="help-grid">
                    <div class="help-card">
                        <div class="help-icon">
                            <i class="ri-medicine-bottle-line"></i>
                        </div>
                        <div>
                            <h4>Signs of Infection</h4>
                            <ul>
                                <li>Redness, swelling, or warmth around the nail</li>
                                <li>Pain or tenderness when touching the area</li>
                                <li>Pus or discharge from under the nail</li>
                                <li>Fever or chills (in severe cases)</li>
                            </ul>
                        </div>
                    </div>
                    <div class="help-card">
                        <div class="help-icon">
                            <i class="ri-scissors-cut-line"></i>
                        </div>
                        <div>
                            <h4>Severe Damage</h4>
                            <ul>
                                <li>Deep cracks in the natural nail</li>
                                <li>Nail separation from the nail bed</li>
                                <li>Bleeding under or around the nail</li>
                                <li>Persistent discoloration that doesn't grow out</li>
                            </ul>
                        </div>
                    </div>
                    <div class="help-card">
                        <div class="help-icon">
                            <i class="ri-psychotherapy-line"></i>
                        </div>
                        <div>
                            <h4>Allergic Reactions</h4>
                            <ul>
                                <li>Itching or burning sensation</li>
                                <li>Rash or small bumps around the nail area</li>
                                <li>Nail lifting due to reaction under the enhancement</li>
                                <li>Persistent redness that doesn't improve</li>
                            </ul>
                        </div>
                    </div>
                    <div class="help-card">
                        <div class="help-icon">
                            <i class="ri-calendar-check-line"></i>
                        </div>
                        <div>
                            <h4>Routine Maintenance</h4>
                            <ul>
                                <li>Gel/Acrylic fills every 2-3 weeks</li>
                                <li>Complete removal and reapplication every 3 months</li>
                                <li>Professional assessment of nail health</li>
                                <li>Proper removal of enhancements</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Q&A Section -->
    <section class="faq-section">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Ask Our Nail Technicians</h2>
                <p class="section-description">Have questions about nail aftercare? Our expert technicians are here to help with personalized advice.</p>
            </div>

            <div class="faq-container">
                <div class="faq-content">
                    <h3>Frequently Asked Questions</h3>
                    <div class="faq-accordion">
                        <!-- FAQ Item 1 -->
                        <div class="faq-item">
                            <button class="faq-question">
                                <span>How often should I apply cuticle oil?</span>
                                <i class="ri-add-line"></i>
                            </button>
                            <div class="faq-answer">
                                <p>For optimal results, apply cuticle oil at least twice daily - once in the morning and once before bed. If your hands are frequently exposed to water or harsh chemicals, consider applying more often.</p>
                            </div>
                        </div>

                        <!-- FAQ Item 2 -->
                        <div class="faq-item">
                            <button class="faq-question">
                                <span>Can I swim with gel or acrylic nails?</span>
                                <i class="ri-add-line"></i>
                            </button>
                            <div class="faq-answer">
                                <p>Yes, you can swim with gel or acrylic nails, but prolonged exposure to chlorine or salt water can affect their appearance and durability. Always dry your hands completely after swimming.</p>
                            </div>
                        </div>

                        <!-- FAQ Item 3 -->
                        <div class="faq-item">
                            <button class="faq-question">
                                <span>What should I do if my gel polish chips?</span>
                                <i class="ri-add-line"></i>
                            </button>
                            <div class="faq-answer">
                                <p>If your gel polish chips, resist the urge to pick or peel it off. For a small chip, you can temporarily seal the edge with a clear top coat. For larger chips, visit your nail technician for professional repair.</p>
                            </div>
                        </div>

                        <!-- FAQ Item 4 -->
                        <div class="faq-item">
                            <button class="faq-question">
                                <span>How can I make my manicure last longer?</span>
                                <i class="ri-add-line"></i>
                            </button>
                            <div class="faq-answer">
                                <p>Apply cuticle oil daily, wear gloves when cleaning, avoid using nails as tools, and apply fresh top coat every 2-3 days to maintain shine and seal the edges.</p>
                            </div>
                        </div>

                        <!-- FAQ Item 5 -->
                        <div class="faq-item">
                            <button class="faq-question">
                                <span>Is it normal for my nails to feel sensitive after a gel application?</span>
                                <i class="ri-add-line"></i>
                            </button>
                            <div class="faq-answer">
                                <p>Mild sensitivity for a few hours is normal. Persistent pain, redness, or warmth may indicate an allergic reaction - contact your nail technician if this occurs.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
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
            // Tab functionality for treatment types
            const tabButtons = document.querySelectorAll('.tab-button');
            const tabContents = document.querySelectorAll('.tab-content');

            tabButtons.forEach(button => {
                button.addEventListener('click', () => {
                    // Remove active class from all buttons and contents
                    tabButtons.forEach(btn => {
                        btn.classList.remove('active');
                    });
                    tabContents.forEach(content => {
                        content.classList.remove('active');
                    });

                    // Add active class to clicked button and corresponding content
                    button.classList.add('active');
                    const tabId = button.getAttribute('data-tab');
                    document.getElementById(tabId).classList.add('active');
                });
            });

            // FAQ Accordion
            const faqItems = document.querySelectorAll('.faq-item');

            faqItems.forEach(item => {
                const question = item.querySelector('.faq-question');
                const answer = item.querySelector('.faq-answer');
                const icon = question.querySelector('i');

                question.addEventListener('click', () => {
                    // Toggle current item
                    const isActive = item.classList.contains('active');

                    // Close all items first
                    faqItems.forEach(el => {
                        el.classList.remove('active');
                        el.querySelector('.faq-answer').classList.remove('active');
                        el.querySelector('i').classList.remove('ri-subtract-line');
                        el.querySelector('i').classList.add('ri-add-line');
                    });

                    // Open current if it was closed
                    if (!isActive) {
                        item.classList.add('active');
                        answer.classList.add('active');
                        icon.classList.remove('ri-add-line');
                        icon.classList.add('ri-subtract-line');
                    }
                });
            });

            // Dropdown functionality
            const userButton = document.querySelector('.dropdown .icon-button');
            const dropdownContent = document.getElementById('dropdownContent');

            if (userButton) {
                userButton.addEventListener('click', function(e) {
                    e.stopPropagation();
                    dropdownContent.classList.toggle('show');
                });
            }

            // Close dropdown when clicking outside
            window.addEventListener('click', function() {
                if (dropdownContent) {
                    dropdownContent.classList.remove('show');
                }
            });

            // Prevent dropdown from closing when clicking inside it
            if (dropdownContent) {
                dropdownContent.addEventListener('click', function(e) {
                    e.stopPropagation();
                });
            }
        });

        // Toggle dropdown
        function toggleDropdown() {
            const dropdown = document.getElementById('dropdownContent');
            dropdown.classList.toggle('show');
        }
    </script>
    <script src="dropdwon.js"></script>

</body>

</html>