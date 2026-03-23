<?php
session_start();
require 'db.php';

// Check if product ID is provided
if (!isset($_GET['no'])) {
    header("Location: products.php");
    exit();
}

$no = $_GET['no'];
$q = "delete FROM tbl_prod WHERE prod_id='$no'";
$res = mysqli_query($mysql, $q);

if($res){
    header("Location:products.php");
}

?>