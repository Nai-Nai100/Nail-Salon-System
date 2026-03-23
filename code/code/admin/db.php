<?php
$mysql = new mysqli("localhost", "root", "", "nail");

if ($mysql->connect_error) {
    die("Connection failed: " . $mysql->connect_error);
}
?>