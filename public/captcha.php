<?php
declare(strict_types=1);

session_start();

$width = 220;
$height = 70;
$length = 5;
$characters = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';

// Generate a cryptographically strong challenge.
$captcha = '';
$maxIndex = strlen($characters) - 1;
for ($i = 0; $i < $length; $i++) {
    $captcha .= $characters[random_int(0, $maxIndex)];
}

$_SESSION['captcha_code'] = hash('sha256', strtoupper($captcha));
$_SESSION['captcha_created'] = time();
$_SESSION['captcha_attempts'] = 0;
unset($_SESSION['captcha_passed']);

if (!extension_loaded('gd')) {
    http_response_code(500);
    header('Content-Type: text/plain; charset=UTF-8');
    echo 'PHP GD extension is required for the CAPTCHA image.';
    exit;
}

$image = imagecreatetruecolor($width, $height);

$background = imagecolorallocate($image, 245, 248, 246);
$textColor   = imagecolorallocate($image, 10, 112, 50);
$noiseColor1 = imagecolorallocate($image, 130, 150, 140);
$noiseColor2 = imagecolorallocate($image, 180, 195, 185);

imagefilledrectangle($image, 0, 0, $width, $height, $background);

// Border
$borderColor = imagecolorallocate($image, 10, 112, 50);
imagerectangle($image, 0, 0, $width - 1, $height - 1, $borderColor);

// Random interference lines
for ($i = 0; $i < 9; $i++) {
    imageline(
        $image,
        random_int(0, $width),
        random_int(0, $height),
        random_int(0, $width),
        random_int(0, $height),
        ($i % 2 === 0) ? $noiseColor1 : $noiseColor2
    );
}

// Random dots
for ($i = 0; $i < 170; $i++) {
    imagesetpixel(
        $image,
        random_int(1, $width - 2),
        random_int(1, $height - 2),
        ($i % 2 === 0) ? $noiseColor1 : $noiseColor2
    );
}

// Draw characters individually with slight vertical variation.
$font = 5; // GD built-in bitmap font, no external font file required.
$x = 38;
for ($i = 0; $i < $length; $i++) {
    $y = random_int(20, 27);
    imagestring($image, $font, $x, $y, $captcha[$i], $textColor);
    $x += random_int(27, 31);
}

header('Content-Type: image/png');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');
header('Expires: 0');

imagepng($image);
imagedestroy($image);
?>
