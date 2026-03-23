<?php
require 'db.php';

if (isset($_GET['no'])) {
    $id = $_GET['no'];

    // Update product status to Disapproved
    $q = "UPDATE tbl_prod SET status='Disapproved' WHERE prod_id='$id'";

    if (mysqli_query($mysql, $q)) {
        header("Location: products.php?msg=Disapproved"); // Adjust redirect if needed
        exit();
    } else {
        echo "Error disapproving product: " . mysqli_error($mysql);
    }
} else {
    echo "Invalid request!";
}
