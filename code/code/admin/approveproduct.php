<?php
require 'db.php';

if (isset($_GET['no'])) {
    $id = $_GET['no'];

    // Update product status to Approved
    $q = "UPDATE tbl_prod SET status='Approved' WHERE prod_id='$id'";

    if (mysqli_query($mysql, $q)) {
        header("Location: products.php?msg=approved"); // Adjust redirect if needed
        exit();
    } else {
        echo "Error approving product: " . mysqli_error($mysql);
    }
} else {
    echo "Invalid request!";
}
