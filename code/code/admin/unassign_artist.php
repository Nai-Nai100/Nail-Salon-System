<?php
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['app_id'])) {
    $appId = mysqli_real_escape_string($mysql, $_POST['app_id']);
    
    $query = "UPDATE tbl_appointment SET artist_id = NULL WHERE app_id = $appId";
    $result = mysqli_query($mysql, $query);
    
    if ($result) {
        echo "Artist has been unassigned successfully!";
    } else {
        echo "Error unassigning artist: " . mysqli_error($mysql);
    }
} else {
    echo "Invalid request!";
}
?>