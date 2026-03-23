<?php
require 'db.php';
session_start();

// Pagination setup
$records_per_page = 5;
$current_page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = max(0, ($current_page - 1) * $records_per_page);

// Fetch total records count
$total_query = "SELECT COUNT(*) FROM tbl_order";
$total_res = mysqli_query($mysql, $total_query);
$total_row = mysqli_fetch_array($total_res);
$total_records = $total_row[0];
$total_pages = ceil($total_records / $records_per_page);

// Fetch orders with pagination
$q = "SELECT * FROM tbl_order ORDER BY order_is ASC LIMIT $records_per_page OFFSET $offset";
$res = mysqli_query($mysql, $q) or die("Error in query");
$nor = mysqli_num_rows($res);

// Handle delete order
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
    $id = mysqli_real_escape_string($mysql, $_GET['id']);
    $query = "DELETE FROM tbl_order WHERE order_id = $id";
    mysqli_query($mysql, $query) or die("Error deleting order: " . mysqli_error($mysql));
    
    // Redirect to refresh the page
    header("Location: order.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Orders</title>
    <link href="https://fonts.googleapis.com/css2?family=Pacifico&family=Roboto&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <link rel="stylesheet" href="order.css">
    <style>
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
            flex: 1;
            padding: 30px 40px;
            background-color: #ffffff;
            border-top-left-radius: 30px;
            border-bottom-left-radius: 30px;
            box-shadow: -5px 0 20px rgba(0, 0, 0, 0.05);
            overflow-y: auto;
            width: 1660px;
        }

        .main-content h1 {
            font-family: 'Pacifico', cursive;
            color: #ff69b4;
            font-size: 36px;
            margin-bottom: 20px;
        }

        /* Table styles */
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 15px 0;
        }

        th, td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }

        th {
            background-color: #fff5f9;
            color: #ff69b4;
            font-weight: 500;
        }

        tr:hover {
            background-color: #fafafa;
        }

        /* Action buttons */
        .action-btn {
            padding: 8px 12px;
            border-radius: 6px;
            border: none;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 14px;
        }

        .delete-btn {
            background-color: #f44336;
            color: white;
        }

        .delete-btn:hover {
            background-color: #d32f2f;
        }

        /* Status badges */
        .status-pending {
            background-color: #FFC107;
            color: #333;
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 500;
        }

        .status-completed {
            background-color: #4CAF50;
            color: white;
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 500;
        }

        /* Pagination styles */
        .pagination {
            display: flex;
            justify-content: center;
            align-items: center;
            margin-top: 20px;
            gap: 5px;
        }

        .pagination a {
            padding: 8px 12px;
            background: #ff69b4;
            color: white;
            border-radius: 6px;
            text-decoration: none;
            font-size: 14px;
            transition: background 0.3s;
        }

        .pagination a.active {
            background: #e05d9c;
        }

        .pagination a:hover:not(.active) {
            background: #ff85b3;
        }

        /* Mobile menu button */
        .menu-toggle {
            display: none;
            position: fixed;
            top: 20px;
            left: 20px;
            z-index: 1001;
            background: #ff69b4;
            color: white;
            border: none;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            font-size: 20px;
            cursor: pointer;
        }

        /* Responsive styles */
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
                display: block;
            }

            .main-content {
                padding: 20px;
            }

            .main-content h1 {
                font-size: 28px;
                margin-top: 10px;
                margin-bottom: 15px;
            }

            table {
                font-size: 14px;
            }

            th, td {
                padding: 10px 12px;
            }
        }
    </style>
</head>
<body>
    <!-- Mobile menu button -->
    <button class="menu-toggle" id="menuToggle">
        <i class="fas fa-bars"></i>
    </button>

    <?php
        require 'sidebar.php';
    ?>

    <!-- Main Content -->
    <div class="main-content">
        <h1>Orders Management</h1>

        <?php if($nor > 0): ?>
            <table>
                <tr>
                    <th>Order ID</th>
                    <th>Product Name</th>
                    <th>Amount</th>
                    <th>Status</th>
                    <th>Order Date</th>
                    <th>User ID</th>
                </tr>
                <?php while($r = mysqli_fetch_array($res)): ?>
                    <tr>
                        <td><?= htmlspecialchars($r['order_is']) ?></td>
                        <td><?= htmlspecialchars($r['name_of_product']) ?></td>
                        <td>₹<?= htmlspecialchars($r['amount']) ?></td>
                        <td>
                            <span class="status-<?= strtolower($r['order_status']) ?>">
                                <?= htmlspecialchars($r['order_status']) ?>
                            </span>
                        </td>
                        <td><?= htmlspecialchars($r['order_date']) ?></td>
                        <td><?= htmlspecialchars($r['user_id']) ?></td>
                    </tr>
                <?php endwhile; ?>
            </table>

            <div class="pagination">
                <?php if ($current_page > 1): ?>
                    <a href="?page=<?= $current_page - 1 ?>" class="prev">&laquo; Prev</a>
                <?php endif; ?>
                
                <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                    <a href="?page=<?= $i ?>" class="<?= ($i == $current_page) ? 'active' : '' ?>"><?= $i ?></a>
                <?php endfor; ?>
                
                <?php if ($current_page < $total_pages): ?>
                    <a href="?page=<?= $current_page + 1 ?>" class="next">Next &raquo;</a>
                <?php endif; ?>
            </div>
        <?php else: ?>
            <p>No orders found.</p>
        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        // Toggle sidebar on mobile
        document.getElementById('menuToggle').addEventListener('click', function() {
            document.getElementById('sidebar').classList.toggle('active');
        });

        function confirmDelete(orderId) {
            Swal.fire({
                title: 'Are you sure?',
                text: "You won't be able to revert this!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ff69b4',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = 'order.php?action=delete&id=' + orderId;
                }
            });
        }

        // Close sidebar when clicking outside on mobile
        document.addEventListener('click', function(event) {
            const sidebar = document.getElementById('sidebar');
            const menuToggle = document.getElementById('menuToggle');
            
            if (window.innerWidth <= 768 && 
                !sidebar.contains(event.target) && 
                event.target !== menuToggle) {
                sidebar.classList.remove('active');
            }
        });
    </script>
</body>
</html>