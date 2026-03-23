<?php
session_start();
require 'db.php';

// Check if user is logged in and form was submitted
if (!isset($_SESSION['user_id']) || !isset($_POST['card_number'])) {
    header('Location: payment.php');
    exit();
}

$user_id = $_SESSION['user_id'];

// Get form data
$card_number = preg_replace('/[^0-9]/', '', $_POST['card_number']);
$cvv = preg_replace('/[^0-9]/', '', $_POST['cvv']);
$exp_date = trim($_POST['exp_date']);
$amount = floatval($_POST['amount']);
$name_of_product = trim($_POST['name_of_product']);

// Process the order without validation (as requested)
$order_status = 'Pending';
$order_date = date('Y-m-d');

// Insert order into database
$insert_stmt = mysqli_prepare($mysql, 
    "INSERT INTO tbl_order (name_of_product, amount, order_status, order_date, user_id) 
     VALUES (?, ?, ?, ?, ?)");
mysqli_stmt_bind_param($insert_stmt, "sdssi", $name_of_product, $amount, $order_status, $order_date, $user_id);

if (mysqli_stmt_execute($insert_stmt)) {
    $order_id = mysqli_insert_id($mysql);
    // Redirect to thank you page
    header("Location: thankyou.php?order_id=$order_id");
    exit();
} else {
    // If insertion fails, redirect back with generic error
    header('Location: payment.php?error=1');
    exit();
}

// Close connections
mysqli_stmt_close($insert_stmt);
mysqli_close($mysql);
?>