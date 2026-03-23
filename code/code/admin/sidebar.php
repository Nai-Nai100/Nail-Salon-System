<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        /* ... (keep all your existing sidebar styles) ... */
        .sidebar {
    width: 300px;
    background: linear-gradient(180deg, #ff69b4, #ff85b3);
    color: #fff;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    padding: 30px 20px;
    border-top-right-radius: 30px;
    border-bottom-right-radius: 30px;
    box-shadow: 5px 0 20px rgba(0, 0, 0, 0.1);
    
    /* Add these properties for fixed positioning */
    position: fixed;
    height: 100vh;
    top: 0;
    left: 0;
    z-index: 1000;
}

/* Add this to create space for the main content */
.main-content {
    margin-left: 300px; /* Should be slightly more than sidebar width */
    padding: 20px;
}

        .sidebar h2 {
            font-family: 'Pacifico', cursive;
            font-size: 32px;
            margin-bottom: 40px;
            text-align: center;
            color: #fff;
        }
        
        .sidebar nav {
            display: flex;
            flex-direction: column;
            gap: 0.1px;
        }

        .sidebar nav a {
            display: block;
            text-decoration: none;
            color: #fff;
            font-size: 16px;
            padding: 15px 20px;
            border-radius: 12px;
            margin-bottom: 15px;
            transition: all 0.3s ease;
        }

        .sidebar nav a:hover {
            background-color: rgba(255, 255, 255, 0.2);
        }

        .sidebar .logout {
            margin-top: auto;
            padding: 12px 20px;
            text-align: center;
            background-color: #ffffff;
            color: #ff69b4;
            border-radius: 12px;
            font-weight: 500;
            cursor: pointer;
            transition: background-color 0.3s ease;
            text-decoration: none;
        }

        .sidebar .logout:hover {
            background-color: #f2f2f2;
        }
        /* Unique Sidebar Dropdown Styles */
        .sidebar-dropdown-container {
            position: relative;
            margin-bottom: 15px;
        }

        .sidebar-dropdown-btn {
            width: 100%;
            text-align: left;
            background: transparent;
            border: none;
            color: #fff;
            font-size: 16px;
            padding: 15px 20px;
            border-radius: 12px;
            cursor: pointer;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: all 0.3s ease;
        }

        .sidebar-dropdown-btn:hover {
            background-color: rgba(255, 255, 255, 0.2);
        }

        .sidebar-dropdown-content {
            display: none;
            position: absolute;
            left: 100%;
            bottom: 0;
            min-width: 200px;
            background: linear-gradient(180deg, #ff85b3, #ff69b4);
            border-radius: 12px 12px 12px 0;
            box-shadow: 5px -5px 15px rgba(0, 0, 0, 0.1);
            padding: 10px;
            z-index: 100;
            animation: sidebarDropdownFadeIn 0.3s ease;
        }

        .sidebar-dropdown-content a {
            display: block;
            padding: 12px 15px;
            margin-bottom: 5px;
            font-size: 14px;
            background-color: rgba(255, 255, 255, 0.1);
            border-radius: 8px;
            text-decoration: none;
            color: #fff;
            transition: all 0.3s ease;
        }

        .sidebar-dropdown-content a:hover {
            background-color: rgba(255, 255, 255, 0.2);
        }

        .sidebar-dropdown-btn.active + .sidebar-dropdown-content {
            display: block;
        }

        .sidebar-dropdown-btn .sidebar-arrow {
            transition: transform 0.3s ease;
        }

        .sidebar-dropdown-btn.active .sidebar-arrow {
            transform: rotate(90deg);
        }

        @keyframes sidebarDropdownFadeIn {
            from { opacity: 0; transform: translate(-10px, 10px); }
            to { opacity: 1; transform: translate(0, 0); }
        }
    </style>
</head>

<body>
    <div class="sidebar" id="sidebar">
        <h2>Glossify</h2>
        <nav>
            <a href="dashboard.php">Home</a>
            <a href="manage.php">User</a>
            <a href="artists.php">Artists</a>
            <a href="products.php">Products</a>
            <a href="appoinments.php">Appointments</a>
            <a href="order.php">Orders</a>
            <a href="feedback.php">Feedback</a>
            
            <!-- Custom Dropdown with unique classes -->
            <div class="sidebar-dropdown-container">
                <button class="sidebar-dropdown-btn">
                    Custom
                    <span class="sidebar-arrow">›</span>
                </button>
                <div class="sidebar-dropdown-content">
                    <a href="nailart.php">Nail Art</a>
                    <a href="service.php">Service</a>
                    <a href="size.php">Size</a>
                    <a href="shape.php">Shape</a>
                    <a href="category.php">Category</a>
                </div>
            </div>
        </nav>
        <a href="logout.php" class="logout">Logout</a>
    </div>

    <script>
        // Unique dropdown functionality for sidebar
        document.querySelectorAll('.sidebar-dropdown-btn').forEach(button => {
            button.addEventListener('click', () => {
                button.classList.toggle('active');
            });
        });
    </script>
</body>

</html>