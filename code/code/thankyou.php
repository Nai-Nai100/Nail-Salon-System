<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id']) || !isset($_GET['order_id'])) {
    header('Location: login.php');
    exit();
}

$order_id = intval($_GET['order_id']);
$user_id = $_SESSION['user_id'];

// Get order details
$stmt = mysqli_prepare($mysql, 
    "SELECT o.order_is, o.name_of_product, o.amount, o.order_status, o.order_date 
     FROM tbl_order o 
     WHERE o.order_is = ? AND o.user_id = ?");
mysqli_stmt_bind_param($stmt, "ii", $order_id, $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$order = mysqli_fetch_assoc($result);

if (!$order) {
    die("Order not found or access denied");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thank You - Nail Salon</title>
    <link rel="stylesheet" href="comman.css">
    <style>
        .thankyou-container {
            max-width: 600px;
            margin: 50px auto;
            padding: 30px;
            text-align: center;
            border: 1px solid #ddd;
            border-radius: 8px;
            background-color: #fff;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        h1 {
            color: #ff69b4;
        }
        .order-details {
            text-align: left;
            margin: 20px 0;
            padding: 20px;
            background-color: #f9f9f9;
            border-radius: 5px;
        }
        .btn-continue {
            display: inline-block;
            padding: 10px 20px;
            background-color: #ff69b4;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <main class="main-content">
        <div class="container">
            <div class="thankyou-container">
                <h1>Thank You for Your Order!</h1>
                <p>Your order has been placed successfully.</p>
                
                <div class="order-details">
                    <p><strong>Order ID:</strong> #<?php echo $order['order_is']; ?></p>
                    <p><strong>Service:</strong> <?php echo htmlspecialchars($order['name_of_product']); ?></p>
                    <p><strong>Amount:</strong> ₹<?php echo number_format($order['amount'], 2); ?></p>
                    <p><strong>Status:</strong> <?php echo htmlspecialchars($order['order_status']); ?></p>
                    <p><strong>Date:</strong> <?php echo $order['order_date']; ?></p>
                </div>
                
                <a href="shop.php" class="btn-continue">Continue Shopping</a>
            </div>
        </div>
    </main>
</body>
</html>
<?php
mysqli_stmt_close($stmt);
mysqli_close($mysql);
?>