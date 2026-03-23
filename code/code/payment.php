<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user_id'];
$price = isset($_GET['product_price']) ? floatval($_GET['product_price']) : 0.00;
$product_name = isset($_GET['product_name']) ? htmlspecialchars($_GET['product_name']) : 'Nail Service';
$status= 'Pending';

// Check if form was submitted to save card details
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_payment'])) {
    $card_number = $_POST['card_number'] ?? '';
    $cvv = $_POST['cvv'] ?? '';
    $exp_date = $_POST['exp_date'] ?? '';
    
    // Validate required fields
    if (empty($card_number) || empty($cvv) || empty($exp_date)) {
        echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>";
        echo "<script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    title: 'Missing Information',
                    text: 'Please fill in all card details',
                    icon: 'error',
                    confirmButtonText: 'OK',
                    confirmButtonColor: '#ff69b4'
                });
            });
        </script>";
    } else {
        // Start transaction
        mysqli_begin_transaction($mysql);
        
        try {
            // Update card details in database
            $card_number = mysqli_real_escape_string($mysql, $card_number);
            $cvv = mysqli_real_escape_string($mysql, $cvv);
            $exp_date = mysqli_real_escape_string($mysql, $exp_date);
            
            $update_query = "UPDATE tbl_user SET 
                            card_no = '$card_number', 
                            cvv = '$cvv', 
                            exp_date = '$exp_date' 
                            WHERE user_id = $user_id";
            mysqli_query($mysql, $update_query);
            
            // Create order record
            $order_date = date('Y-m-d H:i:s');
            $order_status = 'Completed';
            $insert_query = "INSERT INTO tbl_order 
                            (user_id, name_of_product, amount, order_status, order_date) 
                            VALUES 
                            ($user_id, '$product_name', $price, '$status', '$order_date')";
            mysqli_query($mysql, $insert_query);
            
            // Get the new order ID
            $order_id = mysqli_insert_id($mysql);
            
            // Commit transaction
            mysqli_commit($mysql);
            
            // Redirect to thank you page with order ID
            header("Location: thankyou.php?order_id=$order_id");
            exit();
            
        } catch (Exception $e) {
            // Rollback transaction on error
            mysqli_rollback($mysql);
            echo "<script>alert('Error processing payment: " . addslashes($e->getMessage()) . "');</script>";
        }
    }
}

// Get existing card details
$q = "SELECT card_no, cvv, exp_date FROM tbl_user WHERE user_id = $user_id";
$res = mysqli_query($mysql, $q);
$card = mysqli_fetch_assoc($res);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment - Nail Salon</title>
    <link rel="stylesheet" href="comman.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <style>
        /* Your existing CSS styles remain unchanged */
        .payment-form {
            font-family: 'Playfair Display';
            max-width: 400px;
            margin: 100px auto;
            padding: 20px;
            border: 1px solid #ccc;
            border-radius: 8px;
            background-color: #fff;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
        .payment-form h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        .payment-form label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
        }

        .payment-form input {
            width: 95%;
            padding: 10px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        /* Pink border on hover */
        .payment-form input:hover {
            border: 1px solid #ff69b4;
        }

        .payment-form button, .payment-form .btn {
            width: 100%;
            padding: 10px;
            background-color: #ff69b4;
            color: #fff;
            border: none;
            border-radius: 4px;
            font-size: 16px;
            cursor: pointer;
            text-align: center;
            text-decoration: none;
            display: inline-block;
            margin-bottom: 10px;
        }

        .payment-form a {
            width: 50%;
            padding: 10px;
            background-color: #ff69b4;
            color: #fff;
            border: none;
            border-radius: 4px;
            font-size: 16px;
            cursor: pointer;
            text-align: center;
            text-decoration: none;
            display: inline-block;
            margin-bottom: 10px;
        }

        .payment-form button:hover, .payment-form .btn:hover {
            background-color: #e05d9c;
        }
    </style>
</head>
<body>
<main class="main-content">
    <div class="container">
        <div class="payment-form">
            <h2>Payment Details</h2>
            <form method="post" action="">
                <input type="hidden" name="name_of_product" value="<?php echo $product_name; ?>">
                <input type="hidden" name="amount" value="<?php echo $price; ?>">
                
                <label for="card_number">Card Number</label>
                <input type="text" id="card_number" name="card_number" 
                       value="<?php echo htmlspecialchars($card['card_no'] ?? ''); ?>" 
                       placeholder="1234 5678 9012 3456" maxlength="16" required>

                <label for="cvv">CVV</label>
                <input type="text" id="cvv" name="cvv" 
                       value="<?php echo htmlspecialchars($card['cvv'] ?? ''); ?>" 
                       placeholder="123" maxlength="3" required>

                <label for="exp_date">Expiration Date</label>
                <input type="text" id="exp_date" name="exp_date" 
                       value="<?php echo htmlspecialchars($card['exp_date'] ?? ''); ?>" 
                       placeholder="MM/YY" required>

                <label for="amount">Amount</label>
                <input type="text" value="₹ <?php echo number_format($price, 2); ?>" readonly>
                
                <a href="shop.php">Keep Shopping</a>
                <button type="submit" name="submit_payment">Pay Now</button>
            </form>
        </div>
    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    // Input formatting
    document.getElementById('card_number').addEventListener('input', function(e) {
        e.target.value = e.target.value.replace(/\D/g, '');
    });

    document.getElementById('cvv').addEventListener('input', function(e) {
        e.target.value = e.target.value.replace(/\D/g, '');
    });

    document.getElementById('exp_date').addEventListener('input', function(e) {
        let value = e.target.value.replace(/\D/g, '');
        if (value.length > 2) {
            value = value.substring(0, 2) + '/' + value.substring(2, 4);
        }
        e.target.value = value;
    });

    // Form validation
    document.querySelector('form').addEventListener('submit', function(e) {
        const cardNumber = document.getElementById('card_number').value;
        const cvv = document.getElementById('cvv').value;
        const expDate = document.getElementById('exp_date').value;
        
        if (!cardNumber || !cvv || !expDate) {
            e.preventDefault();
            Swal.fire({
                title: 'Missing Information',
                text: 'Please fill in all card details',
                icon: 'error',
                confirmButtonText: 'OK',
                confirmButtonColor: '#ff69b4'
            });
        }
    });
</script>
</body>
</html>