<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Users</title>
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

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        th {
            background-color: #fff5f9;
            color: #ff69b4;
        }

        .profile-pic {
            width: 50px;
            height: 50px;
            object-fit: cover;
            border-radius: 50%;
        }

        .action-btn {
            padding: 6px 12px;
            border-radius: 6px;
            margin-right: 5px;
            border: none;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .delete-btn {
            background-color: #f44336;
            color: white;
        }

        .feedback-btn {
            background-color: #4CAF50;
            color: white;
        }

        .action-icon {
            width: 20px;
            height: 20px;
            vertical-align: middle;
        }

        @media (max-width: 768px) {
            .main-content {
                padding: 20px;
            }
            
            .main-content h1 {
                font-size: 28px;
            }
            
            th, td {
                padding: 8px 10px;
                font-size: 14px;
            }
            
            .profile-pic {
                width: 40px;
                height: 40px;
            }
        }
        .pagination {
            display: flex;
            justify-content: center;
            align-items: center;
            margin-top: 20px;
            gap: 8px;
        }

        .pagination a {
            padding: 10px 15px;
            margin: 0 5px;
            background: #ff69b4;
            color: white;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            transition: background 0.3s;
        }

        .pagination a.active {
            background: #e05d9c;
        }

        .pagination a:hover {
            background: #ff85b3;
        }

        .pagination .prev,
        .pagination .next {
            background: #ff85b3;
            font-weight: bold;
        }
    </style>
</head>

<body>
    <?php
    require 'sidebar.php';
    require 'db.php';
    
    // Pagination setup
    $records_per_page = 5;
    $current_page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
    $offset = max(0, ($current_page - 1) * $records_per_page);
    
    // Fetch total records count
    $total_query = "SELECT COUNT(*) FROM tbl_user";
    $total_res = mysqli_query($mysql, $total_query);
    $total_row = mysqli_fetch_array($total_res);
    $total_records = $total_row[0];
    $total_pages = ceil($total_records / $records_per_page);
    
    // Fetch users with pagination
    $q = "SELECT * FROM tbl_user ORDER BY user_id ASC LIMIT $records_per_page OFFSET $offset";
    $res = mysqli_query($mysql, $q) or die("Error in query");
    $nor = mysqli_num_rows($res);
    ?>
    
    <!-- Main Content -->
    <div class="main-content">
        <h1>Users Management</h1>

        <div class="users-management">
            <?php if ($nor > 0): ?>
                <table>
                    <tr>
                        
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Address</th>
                        <th>Security Question</th>
                        <th>Security Answer</th>
                        <th>Profile Picture</th>
                        
                    </tr>
                    <?php while ($r = mysqli_fetch_array($res)): ?>
                        <tr>
                        
                            <td><?= htmlspecialchars($r[0]) ?></td>
                            <td><?= htmlspecialchars($r[1]) ?></td>
                            <td><?= htmlspecialchars($r[2]) ?></td>
                            <td><?= htmlspecialchars($r[4]) ?></td>
                            <td><?= htmlspecialchars($r[6]) ?></td>
                            <td><?= htmlspecialchars($r[7]) ?></td>
                            <td><img src='../profilepic/<?= htmlspecialchars($r[8]) ?>' alt='Profile Picture' class='profile-pic'></td>
                           
                        </tr>
                    <?php endwhile; ?>
                </table>
                
                <div class="pagination">
                    <?php if ($current_page > 1): ?>
                        <a href="?page=<?= $current_page - 1 ?>" class="prev">&laquo; Prev</a>
                    <?php endif; ?>

                    <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                        <a href="?page=<?= $i ?>" class="<?= ($i == $current_page) ? 'active' : '' ?>"> <?= $i ?> </a>
                    <?php endfor; ?>

                    <?php if ($current_page < $total_pages): ?>
                        <a href="?page=<?= $current_page + 1 ?>" class="next">Next &raquo;</a>
                    <?php endif; ?>
                </div>
            <?php else: ?>
                <p>No users found.</p>
            <?php endif; ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function confirmDelete() {
            return Swal.fire({
                title: 'Are you sure?',
                text: "You won't be able to revert this!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ff69b4',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                return result.isConfirmed;
            });
        }
    </script>
</body>

</html>