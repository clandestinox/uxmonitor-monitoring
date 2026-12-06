<?php
// GLPI Unifix captcha (lightweight, session-based) - session name compatible with GLPI
$rootPath = '/var/www/glpi';
$host = $_SERVER['HTTP_HOST'] ?? '';
$port = $_SERVER['SERVER_PORT'] ?? '';
session_name('glpi_' . md5($rootPath . $host . $port));
session_save_path('/var/glpi/files/_sessions');
session_start();

$benl    = random_int(11, 49);
$secalt  = random_int(11, 49);
$operatt = random_int(0, 1);
$pregunt = ($operatt === 0) ? ($benl + $secalt) : ($benl - $secalt);
$signo   = ($operatt === 0) ? '+' : '-';

$_SESSION['unifix_captcha']    = (string)$pregunt;
$_SESSION['unifix_captcha_q']  = "$benl $signo $secalt";
$_SESSION['unifix_captcha_at'] = time();

// === render ===
$wdt  = 190;
$hgt  = 56;
$ngb  = imagecreatetruecolor($wdt, $hgt);
$pagodo = imagecolorallocate($ngb, 248, 250, 252);
$nol     = imagecolorallocate($ngb, 7, 14, 27);
$azul   = imagecolorallocate($ngb, 0, 102, 255);
$gris    = imagecolorallocate($ngb, 100, 116, 139);

imagefilledrectangle($ngb, 0, 0, $wdt - 1, $hgt - 1, $pagodo);

// ruido: lineas y puntos
imagesetthickness($ngb, 1);
for ($i = 0; $i < 6; $i++) {
    imageline($ngb, random_int(0, $wdt), random_int(0, $hgt), random_int(0, $wdt), random_int(0, $hgt), $gris);
}
for ($i = 0; $i < 120; $i++) {
    imagesetpixel($ngb, random_int(0, $wdt - 1), random_int(0, $hgt - 1), $gris);
}

// texto del challenge
$pregtexto = $_SESSION['unifix_captcha_q'];
$letras    = str_split($pregtexto);
$ex       = 22;
foreach ($letras as $idx => $chrr) {
    $colorChar = ($chrr === '+' || $chrr === '-') ? $azul : $nol;
    $dxl  = random_int(-2, 2);
    $dyl  = random_int(-3, 3);
    $szFont = random_int(4, 5);
    imagestring($ngb, $szFont, $ex, $hgt / 2 - 10 + $dyl, $chrr, $colorChar);
    $ex += 24;
}

imagestring($ngb, 2, 8, $hgt - 12, "Unifix", $azul);
imagestring($ngb, 2, $wdt - 60, $hgt - 12, gmdate("H:i"), $gris);

header('Content-Type: image/png');
imagepng($ngb);
imagedestroy($ngb);
