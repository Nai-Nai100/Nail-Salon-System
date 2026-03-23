<?php
session_start();

// Generate random 5-character string
$captcha_text = substr(str_shuffle("ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789"), 0, 5);

// Store it in session
$_SESSION["captcha_code"] = $captcha_text;

// Create an image
$img = imagecreate(120, 40);
$bg_color = imagecolorallocate($img, 255, 192, 203); // Light Pink Background
$text_color = imagecolorallocate($img, 0, 0, 0); // Black Text

// Add text to image
imagestring($img, 5, 25, 10, $captcha_text, $text_color);

// Output image
header("Content-type: image/png");
imagepng($img);
imagedestroy($img);
?>