<?php
session_save_path(sys_get_temp_dir());
session_start();
header('Cache-Control: no-store');
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $correct = isset($_SESSION['code']) && $_SESSION['code'] === ($_POST['answer'] ?? '');
    $message = $correct ? 'Правильно' : 'Неправильно';
}

$letters = '23456789abcdefghkmnpqrstuvwxyz';
$code = '';
$image = imagecreatetruecolor(105, 24);
$background = imagecolorallocate($image, 248, 243, 193);
$ink = imagecolorallocate($image, 48, 47, 42);
imagefill($image, 0, 0, $background);

for ($i = 0; $i < 450; $i++) {
    $color = imagecolorallocate($image, rand(90, 215), rand(120, 210), rand(60, 170));
    imagesetpixel($image, rand(0, 104), rand(0, 23), $color);
}

for ($i = 0; $i < 5; $i++) {
    $letter = $letters[random_int(0, strlen($letters) - 1)];
    $code .= $letter;
    imagestring($image, 5, 6 + 20 * $i, rand(2, 6), $letter, $ink);
}

$_SESSION['code'] = $code;
ob_start();
imagepng($image);
$picture = base64_encode(ob_get_clean());
?>
<!doctype html>
<html lang="ru">
<meta charset="utf-8">
<title>Регистрация</title>
<h1>Регистрация</h1>
<form method="post">
    <img src="data:image/png;base64,<?= $picture ?>" width="210" height="48" alt="Код проверки"><br>
    <label>Введите строку <input name="answer" required autocomplete="off"></label><br>
    <button>OK</button>
</form>
<p><?= $message ?></p>
</html>
