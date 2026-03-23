<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    // Redirect to login if user is not logged in
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = $_SESSION['user_id'];
    $product_id = $_POST['product_id'];
    $product_name = $_POST['product_name'];
    $product_price = $_POST['product_price'];

    // Insert into tbl_cart
    $sql = "INSERT INTO tbl_wishlist  VALUES (null,'$user_id', '$product_id', '$product_name', '$product_price', CURDATE())";
    if (mysqli_query($mysql, $sql)) {
        header("Location: wishlist.php");
        exit();
    } else {
        echo "Error: " . mysqli_error($mysql);
    }
}

?>