<?php
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $app_id = intval($_POST['app_id']);
    $artist_id = intval($_POST['artist_id']);

    // Optional: Validate artist and appointment IDs here!

    $update_q = "UPDATE tbl_appointment SET artist_id = $artist_id WHERE app_id = $app_id";

    if (mysqli_query($mysql, $update_q)) {
        echo "Artist successfully assigned!";
    } else {
        echo "Failed to assign artist.";
    }
} else {
    echo "Invalid request!";
}
