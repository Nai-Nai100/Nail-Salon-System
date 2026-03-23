<?php
session_start();
require 'db.php'; // Include your database connection

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $passkey = $_POST['passkey'];

    // Check if the passkey exists in the database
    $stmt = $mysql->prepare("SELECT user_id FROM tbl_user WHERE passkey = ?");
    $stmt->bind_param("s", $passkey);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        echo json_encode(["success" => true, "message" => "Passkey verified!"]);
    } else {
        echo json_encode(["success" => false, "message" => "Incorrect passkey."]);
    }

    $stmt->close();
    $mysql->close();
}
