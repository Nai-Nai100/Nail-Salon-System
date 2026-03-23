<?php
session_start();

// Check if user is logged in
$isLoggedIn = isset($_SESSION['user_id']);
$userId = $_SESSION['user_id'] ?? null;
require 'db.php';

// Pagination setup
$results_per_page = 5;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $results_per_page;

// Get total number of appointments
$total_query = "SELECT COUNT(*) FROM tbl_appointment";
$total_result = mysqli_query($mysql, $total_query);
$total_rows = mysqli_fetch_array($total_result)[0];
$total_pages = ceil($total_rows / $results_per_page);

// Join tbl_appointment with tbl_artist to get the artist name
$q = "SELECT a.*, ar.artist_name 
      FROM tbl_appointment a
      JOIN tbl_artist ar ON a.artist_id = ar.aid
      ORDER BY a.date DESC
      LIMIT $offset, $results_per_page";

$res = mysqli_query($mysql, $q) or die("Error in query");
$nor = mysqli_num_rows($res);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Pacifico&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.5.0/fonts/remixicon.css" rel="stylesheet">
    <title>Appointment List</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="dropdown.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;0,800;0,900;1,400;1,500;1,600;1,700;1,800;1,900&display=swap');
        :root {
        --primary: #ff69b4;
        --primary-light: rgba(255, 105, 180, 0.1);
        --primary-dark: #e05d9c;
        --text: #333333;
        --text-light: #6b7280;
        --text-lighter: #9ca3af;
        --border: #e5e7eb;
        --border-dark: #d1d5db;
        --bg: #f9fafb;
        --white: #ffffff;
        --shadow-sm: 0 1px 2px rgba(0, 0, 0, 0.05);
        --shadow-md: 0 4px 6px rgba(0, 0, 0, 0.1);
        --shadow-lg: 0 10px 15px rgba(0, 0, 0, 0.1);
        --rounded-sm: 0.25rem;
        --rounded-md: 0.5rem;
        --rounded-lg: 1rem;
        --transition: all 0.2s ease-in-out;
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
            gap: 20px;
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
            font-weight:bolder;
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
        .icon-button a{
            text-decoration: none;
        }
        body {
            font-family: 'Playfair Display', serif;
            background-color: #f9f9f9;
            margin: 0;
            padding: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            min-height: 100vh;
            padding-top: 20px; /* Reduced padding */
        }

        h1 {
            color: #ff69b4;
            font-size: 2rem;
            margin-bottom: 20px;
            margin-top: 150px; /* Reduced margin */
        }
        .container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 2rem 1.5rem;
    }

    h1 {
        color: var(--primary);
        font-size: 2.25rem;
        margin-bottom: 2rem;
        text-align: center;
        font-weight: 700;
    }

    /* Table Styles */
    .table-container {
        overflow-x: auto;
        margin-bottom: 2rem;
        border-radius: var(--rounded-md);
        box-shadow: var(--shadow-md);
        background-color: var(--white);
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    th, td {
        padding: 1rem 1.25rem;
        text-align: left;
    }

    th {
        background-color: var(--primary);
        color: var(--white);
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.85rem;
        letter-spacing: 0.5px;
    }

    tr {
        border-bottom: 1px solid var(--border);
    }

    tr:last-child {
        border-bottom: none;
    }

    tr:hover {
        background-color: var(--primary-light);
    }

    td {
        color: var(--text);
        font-size: 0.95rem;
    }

    /* Status Button */
    .status-btn {
        display: inline-block;
        padding: 0.5rem 1rem;
        background-color: var(--primary);
        color: var(--white);
        border-radius: var(--rounded-sm);
        text-decoration: none;
        font-size: 0.85rem;
        font-weight: 500;
        transition: var(--transition);
        border: none;
        cursor: pointer;
    }

    .status-btn:hover {
        background-color: var(--primary-dark);
        transform: translateY(-1px);
    }

    /* Pagination */
    .pagination {
        display: flex;
        justify-content: center;
        gap: 0.5rem;
        margin-top: 2rem;
    }

    .pagination a {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 2.5rem;
        height: 2.5rem;
        border-radius: var(--rounded-sm);
        color: var(--primary);
        text-decoration: none;
        border: 1px solid var(--border);
        transition: var(--transition);
    }

    .pagination a:hover:not(.active) {
        background-color: var(--primary-light);
        border-color: var(--primary);
    }

    .pagination a.active {
        background-color: var(--primary);
        color: var(--white);
        border-color: var(--primary);
    }

    /* Empty State */
    .empty-state {
        text-align: center;
        padding: 3rem;
        background-color: var(--white);
        border-radius: var(--rounded-md);
        box-shadow: var(--shadow-sm);
    }

    .empty-state p {
        color: var(--text-light);
        margin-bottom: 1.5rem;
    }

    .empty-state a {
        color: var(--primary);
        font-weight: 600;
        text-decoration: none;
        transition: var(--transition);
    }

    .empty-state a:hover {
        color: var(--primary-dark);
        text-decoration: underline;
    }

    /* Responsive Design */
    @media (min-width: 768px) {
        .nav-links {
            display: flex;
        }

        .table-container {
            margin-bottom: 3rem;
        }

        th, td {
            padding: 1.25rem 1.5rem;
        }
    }

    @media (max-width: 767px) {
        .nav-container {
            padding: 0 1rem;
        }

        h1 {
            font-size: 1.75rem;
            margin-bottom: 1.5rem;
        }

        th, td {
            padding: 0.75rem;
            font-size: 0.85rem;
        }

        .status-btn {
            padding: 0.4rem 0.8rem;
            font-size: 0.8rem;
        }
    }

    @media (max-width: 480px) {
        .pagination a {
            width: 2.25rem;
            height: 2.25rem;
            font-size: 0.85rem;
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
                    <a href="service.php" class="nav-link">Services</a>
                    <a href="" class="nav-link">After care</a>
                    <a href="" class="nav-link">Artist work</a>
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
    <h1>List of Appointments</h1>
    <?php if ($nor > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>Appointment Number</th>
                    <th>Artist Name</th>
                    <th>Date</th>
                    <th>Price</th>
                    <th>Time</th>
                    <th>Type of Nail Art</th>
                    <th>Size of Nail</th>
                    <th>Shape of Nail</th>
                    <th>Services</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($r = mysqli_fetch_array($res)): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($r[0]); ?></td>
                        <td><?php echo htmlspecialchars($r['artist_name']); ?></td> 
                        <td><?php echo date('Y-m-d', strtotime($r[3])); ?></td>
                        <td><?php echo htmlspecialchars($r[9]); ?></td>
                        <td><?php echo htmlspecialchars($r[6]); ?></td>
                        <td><?php echo htmlspecialchars($r[7]); ?></td>
                        <td><?php echo htmlspecialchars($r[4]); ?></td>
                        <td><?php echo htmlspecialchars($r[5]); ?></td>
                        <td><?php echo htmlspecialchars($r[8]); ?></td>
                        <td>
                            <a href="donebooking.php?id=<?php echo $r[0]; ?>" class="status-btn">Check Status</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        
        <!-- Pagination -->
        <div class="pagination">
            <?php if ($page > 1): ?>
                <a href="listapp.php?page=<?php echo $page - 1; ?>">&laquo;</a>
            <?php endif; ?>
            
            <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                <a href="listapp.php?page=<?php echo $i; ?>" <?php if ($i == $page) echo 'class="active"'; ?>>
                    <?php echo $i; ?>
                </a>
            <?php endfor; ?>
            
            <?php if ($page < $total_pages): ?>
                <a href="listapp.php?page=<?php echo $page + 1; ?>">&raquo;</a>
            <?php endif; ?>
        </div>
    <?php else: ?>
        <p></p>
    <?php endif; ?>
    <script>
    // Check if we should show the success message
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.has('from_bookapp') && urlParams.get('from_bookapp') === 'true') {
        Swal.fire({
            title: 'Appointment Submitted!',
            text: 'Your appointment has been received. An artist will be assigned to you within 24 hours. Your appointment will be visible here once assigned.',
            icon: 'success',
            confirmButtonText: 'OK',
            confirmButtonColor: '#ff69b4'
        });
        
        // Clean up the URL
        history.replaceState(null, '', window.location.pathname);
    }
</script>
    <script src="dropdwon.js"></script>
</body>

</html>