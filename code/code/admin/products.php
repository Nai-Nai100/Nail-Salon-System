<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Products</title>
    <link href="https://fonts.googleapis.com/css2?family=Pacifico&family=Roboto&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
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
            vertical-align: middle;
        }

        th {
            background-color: #fff5f9;
            color: #ff69b4;
            font-weight: 500;
        }

        tr:hover {
            background-color: #fafafa;
        }

        .product-image {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 50%;
            border: 2px solid #ff69b4;
            display: block;
        }

        /* Action buttons */
        .action-buttons {
            display: flex;
            gap: 10px;
        }

        .action-btn {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            border: none;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            color: white;
        }

        .approve-btn {
            background-color: #28a745;
        }

        .disapprove-btn {
            background-color: #dc3545;
        }

        .delete-btn {
            background-color: #6c757d;
        }

        .action-btn:hover {
            opacity: 0.9;
            transform: translateY(-2px);
        }

        /* Status badges */
        .status-approved {
            background-color: #4CAF50;
            color: white;
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 500;
        }

        .status-disapproved {
            background-color: #f44336;
            color: white;
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 500;
        }

        .status-pending {
            background-color: #FFC107;
            color: #333;
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 500;
        }

        /* Pagination styles - Added from order.php */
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

        /* Mobile menu button - Added from order.php */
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

        /* Responsive styles - Updated from order.php */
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

            .action-buttons {
                flex-direction: row;
                gap: 5px;
            }
        }
    </style>
</head>

<body>
    <!-- Mobile menu button - Added from order.php -->
    <button class="menu-toggle" id="menuToggle">
        <i class="fas fa-bars"></i>
    </button>

    <!-- Sidebar - Updated to match order.php -->
    <?php
        require 'sidebar.php';
    ?>

    <!-- Main Content -->
    <div class="main-content">
        <h1>Products Management</h1>

        <div class="products-management">
            <?php
            require 'db.php';

            // Pagination setup - Added from order.php
            $records_per_page = 4;
            $current_page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
            $offset = max(0, ($current_page - 1) * $records_per_page);

            // Fetch total records count
            $total_query = "SELECT COUNT(*) FROM tbl_prod";
            $total_res = mysqli_query($mysql, $total_query);
            $total_row = mysqli_fetch_array($total_res);
            $total_records = $total_row[0];
            $total_pages = ceil($total_records / $records_per_page);

            // Fetch products with pagination
            $q = "SELECT * FROM tbl_prod LIMIT $records_per_page OFFSET $offset";
            $res = mysqli_query($mysql, $q) or die("Error in query");
            $nor = mysqli_num_rows($res);

            if ($nor > 0): ?>
                <table>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Image</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                    <?php while ($r = mysqli_fetch_array($res)): 
                        $status = $r[5];
                        $statusClass = 'status-' . strtolower($status);
                    ?>
                        <tr>
                            <td><?= htmlspecialchars($r[0]) ?></td>
                            <td><?= htmlspecialchars($r[1]) ?></td>
                            <td><img src="../artist/productimage/<?= htmlspecialchars($r[2]) ?>" alt="Product Image" class="product-image"></td>
                            <td>₹<?= htmlspecialchars($r[4]) ?></td>
                            <td><?= htmlspecialchars($r[3]) ?></td>
                            <td><span class="<?= $statusClass ?>"><?= htmlspecialchars($status) ?></span></td>
                            <td>
                                <div class="action-buttons">
                                    <a href="approveproduct.php?no=<?= $r[0] ?>" class="action-btn approve-btn" title="Approve">
                                        <i class="fas fa-check"></i>
                                    </a>
                                    <a href="disapprovedproduct.php?no=<?= $r[0] ?>" class="action-btn disapprove-btn" title="Disapprove">
                                        <i class="fas fa-times"></i>
                                    </a>
                                    <a href="deleteproduct.php?no=<?= $r[0] ?>" class="action-btn delete-btn" title="Delete">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </table>

                <!-- Pagination - Added from order.php -->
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
                <p>No products found.</p>
            <?php endif; ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        // Toggle sidebar on mobile - Added from order.php
        document.getElementById('menuToggle').addEventListener('click', function() {
            document.getElementById('sidebar').classList.toggle('active');
        });

        // Close sidebar when clicking outside on mobile - Added from order.php
        document.addEventListener('click', function(event) {
            const sidebar = document.getElementById('sidebar');
            const menuToggle = document.getElementById('menuToggle');
            
            if (window.innerWidth <= 768 && 
                !sidebar.contains(event.target) && 
                event.target !== menuToggle) {
                sidebar.classList.remove('active');
            }
        });

        // Confirm before deleting or changing status
        document.addEventListener('DOMContentLoaded', () => {
            // Handle delete action
            document.querySelectorAll('.action-btn.delete-btn').forEach(btn => {
                btn.addEventListener('click', function(e) {
                    e.preventDefault();
                    const url = this.getAttribute('href');
                    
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
                            window.location.href = url;
                        }
                    });
                });
            });

            // Handle approve/disapprove actions
            document.querySelectorAll('.action-btn.approve-btn, .action-btn.disapprove-btn').forEach(btn => {
                btn.addEventListener('click', function(e) {
                    e.preventDefault();
                    const url = this.getAttribute('href');
                    const action = this.classList.contains('approve-btn') ? 'approve' : 'disapprove';
                    
                    Swal.fire({
                        title: `Are you sure you want to ${action} this product?`,
                        icon: 'question',
                        showCancelButton: true,
                        confirmButtonColor: '#ff69b4',
                        cancelButtonColor: '#d33',
                        confirmButtonText: `Yes, ${action}!`
                    }).then((result) => {
                        if (result.isConfirmed) {
                            window.location.href = url;
                        }
                    });
                });
            });
        });
    </script>
</body>
</html>