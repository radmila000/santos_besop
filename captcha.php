<?php
session_start();
// Генерация простой капчи
$code = rand(1000, 9999);
$_SESSION['captcha'] = $code;

header('Content-type: image/png');
// Создание изображения с кодом...
?>