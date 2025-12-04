<?php
declare(strict_types=1);

// Génère et affiche une image CAPTCHA sécurisée
// Pré-requis: extension GD activée

if (session_status() === PHP_SESSION_NONE) {
	session_start();
}

// Dimensions
$width  = 150;
$height = 50;

// Créer l'image
$img = imagecreatetruecolor($width, $height);
if ($img === false) {
	http_response_code(500);
	exit('GD not available');
}

// Couleurs
$bgColor     = imagecolorallocate($img, 42, 45, 62);   // #2A2D3E
$textColor   = imagecolorallocate($img, 255, 255, 255); // blanc
$noiseColor  = imagecolorallocate($img, 108, 99, 255);  // #6C63FF

// Remplir le fond
imagefilledrectangle($img, 0, 0, $width, $height, $bgColor);

// Générer le code aléatoire (sans O/0/I/1)
$alphabet = 'ABCDEFGHJKLMNPQRSTUVWXZ23456789';
$len = strlen($alphabet);
$code = '';
for ($i = 0; $i < 5; $i++) {
	$idx = random_int(0, $len - 1);
	$code .= $alphabet[$idx];
}
$_SESSION['captcha'] = $code;

// Bruit: points aléatoires
for ($i = 0; $i < 50; $i++) {
	$x = random_int(0, $width - 1);
	$y = random_int(0, $height - 1);
	imagesetpixel($img, $x, $y, $noiseColor);
}

// Bruit: lignes aléatoires
for ($i = 0; $i < 5; $i++) {
	$x1 = random_int(0, $width - 1);
	$y1 = random_int(0, $height - 1);
	$x2 = random_int(0, $width - 1);
	$y2 = random_int(0, $height - 1);
	imageline($img, $x1, $y1, $x2, $y2, $noiseColor);
}

// Texte centré
// Utiliser imagestring (simple) ou imagettftext si une police TTF est dispo
$font = 5; // taille prédéfinie (1-5)
$textBoxWidth  = imagefontwidth($font) * strlen($code);
$textBoxHeight = imagefontheight($font);
$textX = (int)(($width - $textBoxWidth) / 2);
$textY = (int)(($height - $textBoxHeight) / 2);
imagestring($img, $font, $textX, $textY, $code, $textColor);

// Sortie PNG
header('Content-Type: image/png');
imagepng($img);
imagedestroy($img);
exit;

// Helpers pour vérification côté serveur
function generateCaptcha(): string
{
	// Génère un nouveau code et le retourne (sans image)
	if (session_status() === PHP_SESSION_NONE) {
		session_start();
	}
	$alphabet = 'ABCDEFGHJKLMNPQRSTUVWXZ23456789';
	$len = strlen($alphabet);
	$code = '';
	for ($i = 0; $i < 5; $i++) {
		$code .= $alphabet[random_int(0, $len - 1)];
	}
	$_SESSION['captcha'] = $code;
	return $code;
}

function verifyCaptcha(string $value): bool
{
	if (session_status() === PHP_SESSION_NONE) {
		session_start();
	}
	$expected = (string)($_SESSION['captcha'] ?? '');
	return strtoupper(trim($value)) === $expected;
}
