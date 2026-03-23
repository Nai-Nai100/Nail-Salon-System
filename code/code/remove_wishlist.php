<?php
session_start();
require 'db.php';
if (!isset($_SESSION['user_id'])) {
    echo "error";
    exit();
}

$user_id = $_SESSION['user_id'];
$product_id = $_POST['product_id'];


$sql = "DELETE FROM tbl_wishlist WHERE user_id = '$user_id' AND product_id = '$product_id'";
    if (mysqli_query($mysql, $sql)) {
        echo "success";
    } else {
        echo "error";
    }
?>