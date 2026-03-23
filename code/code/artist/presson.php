<?php
ob_start();
session_start();
require 'db.php';

// Authentication check
if (!isset($_SESSION['aid'])) {
    header("Location: home.php");
    exit();
}

$aid = $_SESSION['aid'];

$limit = 5;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$start = ($page - 1) * $limit;

$query = "SELECT * FROM tbl_prod LIMIT $start, $limit";
$result = mysqli_query($mysql, $query) or die("Error in query");

$totalQuery = "SELECT COUNT(*) FROM tbl_prod";
$totalResult = mysqli_query($mysql, $totalQuery);
$totalRecords = mysqli_fetch_array($totalResult)[0];
$totalPages = ceil($totalRecords / $limit);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Artist Product List</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Pacifico&family=Roboto&family=Lato&display=swap" rel="stylesheet">

    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        body {
            font-family: 'Roboto', sans-serif;
            background-color: #f8f9fa;
            color: #333;
            margin: 0;
            padding: 0;
        }

        h1 {
            font-family: 'Pacifico', cursive;
            color: #d63384;
            text-align: center;
            margin: 40px 0 20px;
            font-size: 2rem;
        }

        .container-main {
            margin-top: 120px;
            padding: 20px;
            max-width: 90%;
            margin-left: auto;
            margin-right: auto;
            border-radius: 10px;
        }

        .add-product-btn {
            display: inline-block;
            padding: 12px 25px;
            text-decoration: none;
            border-radius: 50px;
            font-size: 1rem;
            font-weight: bold;
            color: #fff;
            background-color: #d63384;
            transition: all 0.3s ease-in-out;
        }

        .add-product-btn:hover {
            background-color: #b82a6e;
            transform: translateY(-2px);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 30px;
            background: #fff;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
            border-radius: 10px;
            overflow: hidden;
        }

        th, td {
            padding: 15px;
            text-align: center;
            font-size: 14px;
        }

        th {
            background-color: #f7d8e3;
            color: #333;
            font-weight: bold;
            text-transform: uppercase;
        }

        td {
            border-bottom: 1px solid #eee;
        }

        tr:hover {
            background-color: #fdf2f8;
            transition: 0.2s;
        }

        .icon-btn a {
            margin: 0 5px;
            font-size: 16px;
            transition: transform 0.2s;
        }

        .icon-btn a:hover {
            transform: scale(1.2);
        }

        .pagination {
            margin-top: 20px;
            text-align: center;
        }

        .pagination a {
            padding: 10px 15px;
            text-decoration: none;
            border: 1px solid #d63384;
            color: #d63384;
            margin: 5px;
            border-radius: 5px;
        }

        .pagination a.active {
            background-color: #d63384;
            color: #fff;
        }

        .no-record {
            text-align: center;
            padding: 60px 0;
            color: #777;
            font-size: 18px;
        }
    </style>
</head>

<body>
    <header>
        <?php require 'navbar.php'; ?>
    </header>

    <div class="container-main">
        <a href="products.php" class="add-product-btn">My Products</a>
        
        <?php if (mysqli_num_rows($result) > 0) : ?>
            <table>
                <tr>
                    <th>Product Name</th>
                    <th>Product Price</th>
                    <th>Product Picture</th>
                    <th>Product Qty</th>
                    <th>Product Status</th>
                </tr>
                
                <?php while ($r = mysqli_fetch_array($result)) : 
                    $status = $r[5];
                    $color = ($status == "Approved") ? "#28a745" : (($status == "Disapproved") ? "#dc3545" : "#FAD5A5");
                ?>
                    <tr>
                        <td><?= $r[1]; ?></td>
                        <td>₹<?= $r[4]; ?></td>
                        <td><img src='../artist/productimage/<?= $r[2]; ?>' alt='Product Image' width='60px' height='60px' style='border-radius: 50%; object-fit: cover;'></td>
                        <td><?= $r[3]; ?></td>
                        <td style="color: <?= $color; ?>; font-weight: bold;"><?= $status; ?></td>
                    </tr>
                <?php endwhile; ?>
            </table>

            <div class="pagination">
                <?php if ($page > 1) : ?>
                    <a href="?page=<?= $page - 1; ?>">&laquo; Previous</a>
                <?php endif; ?>
                
                <?php for ($i = 1; $i <= $totalPages; $i++) : ?>
                    <a href="?page=<?= $i; ?>" <?= ($i == $page) ? 'class="active"' : ''; ?>><?= $i; ?></a>
                <?php endfor; ?>
                
                <?php if ($page < $totalPages) : ?>
                    <a href="?page=<?= $page + 1; ?>">Next &raquo;</a>
                <?php endif; ?>
            </div>

        <?php else : ?>
            <div class="no-record">No products found.</div>
        <?php endif; ?>
    </div>

</body>

</html>
<?php ob_end_flush(); ?>
