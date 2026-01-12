<?php
// Simple logo generator
// Membuat gambar logo RAMEN 1 dengan PHP

$width = 200;
$height = 60;

// Create image
$image = imagecreatetruecolor($width, $height);

// Define colors
$red = imagecolorallocate($image, 220, 53, 69);       // Red background
$white = imagecolorallocate($image, 255, 255, 255);   // White text
$darkred = imagecolorallocate($image, 139, 0, 0);     // Dark red border

// Fill background
imagefilledrectangle($image, 0, 0, $width, $height, $red);

// Draw border
imagerectangle($image, 2, 2, $width-2, $height-2, $darkred);

// Add text
$fontfile = __DIR__ . '/assets/fonts/arial.ttf';

// Check if font file exists, if not use default font
if (!file_exists($fontfile)) {
    // Use built-in font
    imagestring($image, 5, 50, 20, "RAMEN 1", $white);
} else {
    // Use TrueType font
    imagettftext($image, 20, 0, 40, 45, $white, $fontfile, "RAMEN 1");
}

// Draw simple bowl icon
// Circle for bowl
imagefilledarc($image, 30, 30, 25, 25, 0, 180, $white, IMG_ARC_PIE);
imagearc($image, 30, 30, 25, 25, 0, 360, $darkred);

// Save image
header('Content-Type: image/png');
imagepng($image);
imagedestroy($image);
?>
