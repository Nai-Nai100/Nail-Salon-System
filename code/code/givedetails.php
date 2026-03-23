<?php
session_start();
require 'db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user_id'];
$price = $_GET['redirect_price'] ?? '0.00';

// Process form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $card_number = trim($_POST['card_number'] ?? '');
    $cvv = trim($_POST['cvv'] ?? '');
    $exp_date = trim($_POST['exp_date'] ?? '');
    
    // Validate inputs
    $errors = [];
    
    // Remove any non-digit characters from card number for validation
    $cleaned_card_number = preg_replace('/\D/', '', $card_number);
    if (empty($cleaned_card_number) || !preg_match('/^\d{16}$/', $cleaned_card_number)) {
        $errors[] = "Please enter a valid 16-digit card number";
    }
    
    if (empty($cvv) || !preg_match('/^\d{3,4}$/', $cvv)) {
        $errors[] = "Please enter a valid 3 or 4-digit CVV";
    }
    
    if (empty($exp_date) || !preg_match('/^\d{2}\/\d{2}$/', $exp_date)) {
        $errors[] = "Please enter a valid expiration date (MM/YY)";
    }
    
    // If no errors, save to database
    if (empty($errors)) {
        $sql = "UPDATE tbl_user SET card_no = ?, cvv = ?, exp_date = ? WHERE user_id = ?";
        $stmt = $mysql->prepare($sql);
        $stmt->bind_param("sssi", $cleaned_card_number, $cvv, $exp_date, $user_id);
        
        if ($stmt->execute()) {
            // Redirect back to payment page
            header("Location: payment.php?product_price=" . urlencode($price));
            exit();
        } else {
            $errors[] = "Failed to save card details. Please try again.";
        }
    }
}

// Check if we should show the alert (from payment.php redirect)
if (isset($_SESSION['show_card_alert'])) {
    $price = $_SESSION['redirect_price'] ?? '0.00';
    unset($_SESSION['show_card_alert']);
    unset($_SESSION['redirect_price']);
    
    // Show alert and focus form
    $show_alert = true;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Card Details - Nail Salon</title>
    <link rel="stylesheet" href="comman.css">
    <!-- SweetAlert CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <style>
        .card-form {
            font-family: 'Playfair Display';
            max-width: 400px;
            margin: 50px auto;
            padding: 30px;
            border: 1px solid #ccc;
            border-radius: 8px;
            background-color: #fff;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        
        .card-form h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #FF69B4;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
        }
        
        .form-group input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 16px;
        }
        
        .form-group input:focus {
            border-color: #FF69B4;
            outline: none;
        }
        
        .error-message {
            color: #ff0000;
            font-size: 14px;
            margin-top: 5px;
        }
        
        .submit-btn {
            width: 100%;
            padding: 12px;
            background-color: #FF69B4;
            color: white;
            border: none;
            border-radius: 4px;
            font-size: 16px;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        
        .submit-btn:hover {
            background-color: #E05D9C;
        }
        
        .card-icons {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-bottom: 20px;
        }
        
        .card-icons img {
            height: 30px;
            filter: grayscale(100%);
            opacity: 0.7;
            transition: all 0.3s;
        }
        
        .card-icons img:hover {
            filter: grayscale(0);
            opacity: 1;
        }
    </style>
</head>
<body>
    <nav class="nav">
        <!-- Your existing navigation -->
    </nav>

    <main class="main-content">
        <div class="container">
            <div class="card-form">
                <h2>Add Payment Card</h2>
                
                <?php if (!empty($errors)): ?>
                    <div class="error-message" style="margin-bottom: 20px; color: #ff0000;">
                        <?php foreach ($errors as $error): ?>
                            <p><?php echo htmlspecialchars($error); ?></p>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
                
                <form method="post" id="cardDetailsForm">
                    <div class="form-group">
                        <label for="card_number">Card Number</label>
                        <input type="text" id="card_number" name="card_number" 
                               placeholder="1234567890123456" maxlength="16" required>
                        <div id="card_number_error" class="error-message"></div>
                    </div>
                    
                    <div class="form-group">
                        <label for="cvv">CVV</label>
                        <input type="text" id="cvv" name="cvv" 
                               placeholder="123" maxlength="4" required>
                        <div id="cvv_error" class="error-message"></div>
                    </div>
                    
                    <div class="form-group">
                        <label for="exp_date">Expiration Date</label>
                        <input type="text" id="exp_date" name="exp_date" 
                               placeholder="MM/YY" required>
                        <div id="exp_date_error" class="error-message"></div>
                    </div>
                    
                    <input type="hidden" name="product_price" value="<?php echo htmlspecialchars($price); ?>">
                    
                    <button type="submit" class="submit-btn">Save Card Details</button>
                </form>
            </div>
        </div>
    </main>

    <!-- SweetAlert JS -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        // Show alert if redirected from payment page
        <?php if (isset($show_alert) && $show_alert): ?>
        document.addEventListener('DOMContentLoaded', function() {
            Swal.fire({
                title: 'Card Details Required',
                text: 'Please add your payment card details to continue',
                icon: 'warning',
                confirmButtonText: 'OK',
                allowOutsideClick: false
            });
        });
        <?php endif; ?>

        // Format expiration date as MM/YY
        document.getElementById('exp_date').addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            if (value.length > 2) {
                value = value.substring(0, 2) + '/' + value.substring(2, 4);
            }
            e.target.value = value;
        });

        // Validate form before submission
        document.getElementById('cardDetailsForm').addEventListener('submit', function(e) {
            let isValid = true;
            
            // Validate card number (16 digits)
            const cardNumber = document.getElementById('card_number').value.replace(/\D/g, '');
            if (cardNumber.length !== 16) {
                document.getElementById('card_number_error').textContent = 'Please enter a valid 16-digit card number';
                isValid = false;
            } else {
                document.getElementById('card_number_error').textContent = '';
            }
            
            // Validate CVV (3 or 4 digits)
            const cvv = document.getElementById('cvv').value;
            if (!/^\d{3,4}$/.test(cvv)) {
                document.getElementById('cvv_error').textContent = 'Please enter a valid CVV (3 or 4 digits)';
                isValid = false;
            } else {
                document.getElementById('cvv_error').textContent = '';
            }
            
            // Validate expiration date (MM/YY)
            const expDate = document.getElementById('exp_date').value;
            if (!/^\d{2}\/\d{2}$/.test(expDate)) {
                document.getElementById('exp_date_error').textContent = 'Please enter a valid expiration date (MM/YY)';
                isValid = false;
            } else {
                document.getElementById('exp_date_error').textContent = '';
            }
            
            if (!isValid) {
                e.preventDefault();
                Swal.fire('Error', 'Please correct the errors in the form', 'error');
            }
        });
    </script>
</body>
</html>