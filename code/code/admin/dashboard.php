<?php
require 'db.php'; // Include database connection

// Fetch total products
$result = mysqli_query($mysql, "SELECT COUNT(*) AS total FROM tbl_prod");
$total_products = mysqli_fetch_assoc($result)['total'];

// Fetch total users
$result = mysqli_query($mysql, "SELECT COUNT(*) AS total FROM tbl_user");
$total_users = mysqli_fetch_assoc($result)['total'];

// Fetch daily orders (assuming an 'orders' table with a 'created_at' field)
$result = mysqli_query($mysql, "SELECT COUNT(*) AS total FROM tbl_order WHERE DATE(order_date) = CURDATE()");
$daily_orders = mysqli_fetch_assoc($result)['total'];

// Fetch new customers from yesterday
$result = mysqli_query($mysql, "SELECT COUNT(*) AS total FROM tbl_user WHERE DATE(date) = CURDATE() - INTERVAL 1 DAY");
$new_customers = mysqli_fetch_assoc($result)['total'];

?>
<?php
session_start();

// Database connection
$host = 'localhost';
$user = 'root';
$password = '';
$database = 'nail';

$conn = new mysqli($host, $user, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get selected date or default to today
$selectedDate = isset($_GET['date']) ? $_GET['date'] : date('Y-m-d');

// Fetch orders for selected date
$query = "SELECT o.*, u.uname, u.email 
          FROM tbl_order o
          JOIN tbl_user u ON o.user_id = u.user_id
          WHERE DATE(o.order_date) = ?
          ORDER BY o.order_date DESC LIMIT 50";
$stmt = $conn->prepare($query);
$stmt->bind_param('s', $selectedDate);
$stmt->execute();
$result = $stmt->get_result();

$orders = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $orders[] = $row;
    }
}

// Get daily summary
$summaryQuery = "SELECT 
                    COUNT(*) as total_orders,
                    SUM(amount) as total_amount,
                    AVG(amount) as average_order
                 FROM tbl_order
                 WHERE DATE(order_date) = ?";
$stmt = $conn->prepare($summaryQuery);
$stmt->bind_param('s', $selectedDate);
$stmt->execute();
$summaryResult = $stmt->get_result();
$dailySummary = $summaryResult->fetch_assoc();

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Pacifico&family=Roboto&display=swap" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Pacifico&family=Roboto&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;0,800;0,900;1,400;1,500;1,600;1,700;1,800;1,900&display=swap');
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Roboto', sans-serif;
            background-color: #fdf6f9;
            color: #333333;
            display: flex;
            height: 100vh;
        }

        /* Main content styles */
        .main-content {
            flex-grow: 1;
            padding: 40px;
            background-color: #ffffff;
            border-top-left-radius: 30px;
            border-bottom-left-radius: 30px;
            box-shadow: -5px 0 20px rgba(0, 0, 0, 0.05);
            overflow-y: auto;
        }

        .main-content h1 {
            font-family: 'Pacifico', cursive;
            color: #ff69b4;
            font-size: 36px;
            margin-bottom: 30px;
        }

        .card-container {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 30px;
        }

        .dashboard-container {
            display: flex;
            justify-content: flex-end;
            /* Aligns items to the left */
            align-items: flex-start;
            /* Aligns cards to the top */
            gap: 30px;
            /* Space between cards */
            padding: 20px;
            margin-left: 14%;
            flex-wrap: wrap;
            /* Ensures responsiveness */
            width: 100%;
        }

        /* Card Styles */
        .card {
            background: #fff;
            border-radius: 15px;
            padding: 25px;
            text-align: center;
            width: 250px;
            min-height: 150px;
            box-shadow: 0px 4px 12px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease-in-out;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            font-family: 'Playfair Display', sans-serif;
            margin-top: 0;
            margin-bottom: 10px;
            /* Ensures cards are at the top */
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0px 8px 16px rgba(0, 0, 0, 0.2);
        }

        /* Card Titles */
        .card h2 {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 10px;
            color: #d63384;
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .sidebar {
                position: fixed;
                height: 100%;
                left: -260px;
                top: 0;
                transition: left 0.3s ease;
                z-index: 1000;
            }

            .sidebar.active {
                left: 0;
            }

            .menu-toggle {
                position: absolute;
                top: 20px;
                left: 20px;
                background-color: #ff69b4;
                color: #fff;
                padding: 12px 18px;
                border-radius: 10px;
                cursor: pointer;
                z-index: 1100;
                transition: background-color 0.3s;
            }

            .menu-toggle:hover {
                background-color: #e05d9c;
            }

            .main-content {
                padding: 20px;
            }

            .main-content h1 {
                font-size: 28px;
            }
        }

        body {
            background-color: #f8f9fa;
            padding-top: 20px;
        }

        .dashboard-card {
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
        }

        .chart-container {
            position: relative;
            height: 400px;
            width: 100%;
            padding: 15px;
        }

        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .orders-container {
            padding: 25px;
            margin-top: 30px;
            margin-left: 5%;
        }

        .orders-header {
            border-bottom: 2px solid #f1f1f1;
            padding-bottom: 15px;
            margin-bottom: 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .order-row {
            border-bottom: 1px solid #f1f1f1;
            transition: background-color 0.2s;
        }

        .order-row:hover {
            background-color: #f9f9f9;
        }

        .order-detail-row {
            background-color: #fafafa;
        }

        .status-badge {
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 500;
        }

        .status-Pending {
            background-color: rgb(241, 229, 96);
            color: #383d41;
        }

        .status-Processing {
            background-color: #fff3cd;
            color: #856404;
        }

        .status-Shipping {
            background-color: #cce5ff;
            color: #004085;
        }

        .status-Delivered {
            background-color: #d4edda;
            color: #155724;
        }

        .view-all-btn {
            margin-top: 20px;
        }

        .date-filter {
            max-width: 200px;
        }

        .stat-card {
            background: #fff;
            border-radius: 8px;
            padding: 15px;
            text-align: center;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
        }

        .stat-value {
            font-size: 1.5rem;
            font-weight: bold;
            color: #ff69b4;
            margin-top: 5px;
        }
    </style>
</head>

<body>

    <!-- Sidebar -->

    <?php
    require 'sidebar.php';
    ?>

    <!-- Main Content -->
    <div class="dashboard-container" style="justify-content:   center;">
        <div class="card total-products">
            <i class="fas fa-box icon" style="color: blue;"></i>
            <h2>Total Products</h2>
            <p><?php echo number_format($total_products); ?></p>
        </div>
        <div class="card total-users">
            <i class="fas fa-user icon" style="color: green;"></i>
            <h2>Total Users</h2>
            <p><?php echo number_format($total_users); ?></p>
        </div>
        <div class="card daily-orders">
            <i class="fas fa-shopping-cart icon" style="color: orange;"></i>
            <h2>Daily Orders</h2>
            <p><?php echo number_format($daily_orders); ?></p>
        </div>
        <div class="card new-customers">
            <i class="fas fa-user-plus icon" style="color: purple;"></i>
            <h2>New Customers</h2>
            <p><?php echo number_format($new_customers); ?></p>
        </div>
        <div class="chart-dashboard-container" style="justify-content:center;">
            <div class="chart-header">
                <h1>Monthly Appointment Overview</h1>
                <h2>Monthly Appointments by Service Type</h2>
                <div class="chart-wrapper">
                    <canvas id="appointmentChart"></canvas>

                    <div class="chart-legend">
                        <div class="legend-item">
                            <span class="legend-color legend-extensions"></span>
                            <span>extensions</span>
                        </div>
                        <div class="legend-item">
                            <span class="legend-color legend-manicure"></span>
                            <span>manicure</span>
                        </div>
                        <div class="legend-item">
                            <span class="legend-color legend-pedicure"></span>
                            <span>pedicure</span>
                        </div>
                        <div class="legend-item">
                            <span class="legend-color legend-other"></span>
                            <span>Other Services</span>
                        </div>
                    </div>
                </div>


                <div class="y-axis-label">Number of Appointments</div>
            </div>
        </div>
        <div class="container py-4">
            <div class="orders-container">
                <div class="orders-header">
                    <h2 class="mb-0">Daily Orders</h2>
                    <input type="date" id="order-date" class="form-control date-filter" value="<?= $selectedDate ?>">
                </div>

                <!-- Daily Summary 
            <div class="row mb-4" id="daily-summary">
                <div class="col-md-4">
                    <div class="stat-card">
                        <h6>Total Orders</h6>
                        <p class="stat-value"><?= $dailySummary['total_orders'] ?? 0 ?></p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stat-card">
                        <h6>Total Amount</h6>
                        <p class="stat-value">$<?= number_format(($dailySummary['total_amount'] ?? 0) / 100, 2) ?></p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stat-card">
                        <h6>Average Order</h6>
                        <p class="stat-value">$<?= number_format(($dailySummary['average_order'] ?? 0) / 100, 2) ?></p>
                    </div>
                </div>
            </div>-->

                <!-- Orders Table -->
                <div class="table-responsive" id="orders-container">
                    <?php if (!empty($orders)): ?>
                        <table class="table table-hover align-middle">
                            <thead>
                                <tr>
                                    <th>ORDER ID</th>
                                    <th>CUSTOMER</th>
                                    <th>PRODUCT</th>
                                    <th>Date</th>
                                    <th>STATUS</th>
                                    <th>AMOUNT</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($orders as $order): ?>
                                    <tr class="order-row">
                                        <td><strong>ORD-<?= str_pad($order['order_is'], 4, '0', STR_PAD_LEFT) ?></strong></td>
                                        <td><?= htmlspecialchars($order['uname']) ?></td>
                                        <td><?= htmlspecialchars($order['name_of_product']) ?></td>
                                        <td><?= date(($order['order_date'])) ?></td>
                                        <td>
                                            <span class="status-badge status-<?= $order['order_status'] ?>">
                                                <?= htmlspecialchars($order['order_status']) ?>
                                            </span>
                                        </td>
                                        <td>₹<?= number_format($order['amount'], 2, '.', '') ?></td>
                                    </tr>
                                    <tr class="order-detail-row">
                                        <td colspan="7" class="text-muted">
                                            <?= htmlspecialchars($order['email']) ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php else: ?>
                        <div class="alert alert-info">No orders found for <?= date('F j, Y', strtotime($selectedDate)) ?></div>
                    <?php endif; ?>
                </div>

                <div class="text-center view-all-btn">
                    <a href="order.php" class="btn" style="background-color:#ff69b4; color: white;">View All Orders</a>
                </div>
            </div>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                // Date change handler
                document.getElementById('order-date').addEventListener('change', function() {
                    const selectedDate = this.value;
                    window.location.href = `?date=${selectedDate}`;
                });

                // View order details handler
                document.querySelectorAll('.view-order').forEach(button => {
                    button.addEventListener('click', function() {
                        const orderId = this.getAttribute('data-id');
                        // In a real app, this would show a modal with order details
                        alert(`Viewing order ID: ORD-${String(orderId).padStart(4, '0')}`);
                    });
                });
            });
        </script>


        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
        <script src="script.js"></script>



</body>

</html>