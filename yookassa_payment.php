<?php
require_once 'config.php';
session_start();

// Проверяем, есть ли ожидающий заказ в сессии
if (!isset($_SESSION['pending_order'])) {
    header("Location: cart.php");
    exit;
}

$pendingOrder = $_SESSION['pending_order'];
$orderId = $pendingOrder['order_id'];
$finalAmount = $pendingOrder['final_amount'];

// Получаем базовый URL автоматически
$protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'];
// Убираем порт если он есть (для локального тестирования)
$host = str_replace(':80', '', $host);
$host = str_replace(':443', '', $host);
$baseUrl = $protocol . '://' . $host;

// Определяем путь к success.php относительно корня сайта
$path = dirname($_SERVER['SCRIPT_NAME']);
if ($path === '/') {
    $path = '';
}

// Создаем ключ идемпотентности
$idempotentKey = uniqid('', true);

// Формируем массив с данными о платеже для ЮКассы
$paymentData = [
    'amount' => [
        'value' => number_format($finalAmount, 2, '.', ''),
        'currency' => 'RUB',
    ],
    'capture' => true,
    'confirmation' => [
        'type' => 'redirect',
        'return_url' => $baseUrl . $path . '/success.php?orderId=' . $orderId,
    ],
    'description' => 'Заказ №' . $orderId,
    'metadata' => [
        'order_id' => $orderId
    ]
];

// Для отладки - можно посмотреть какой URL формируется
error_log("Return URL: " . $paymentData['confirmation']['return_url']);

// URL API ЮКасса для создания платежа
$url = 'https://api.yookassa.ru/v3/payments';

// Настройки HTTP-запроса
$option = [
    'http' => [
        'header' => "Content-Type: application/json\r\n" .
                   "Idempotence-Key: " . $idempotentKey . "\r\n" .
                   "Authorization: Basic " . base64_encode("1178497:test_KRP-CbJQKnnfEq2Eueb58MhSf6KAsyu8GDH3mD1V2Vk"),
        'method' => 'POST',
        'content' => json_encode($paymentData, JSON_UNESCAPED_UNICODE)
    ]
];

// Создаем контекст и выполняем запрос
$context = stream_context_create($option);
$result = file_get_contents($url, false, $context);

if ($result === false) {
    // Обработка ошибки
    $_SESSION['error'] = "Ошибка при создании платежа";
    header("Location: cart.php");
    exit;
} else {
    $response = json_decode($result, true);
    
    // Сохраняем ID платежа в сессии для проверки статуса позже
    $_SESSION['payment_id'] = $response['id'];
    
    // Перенаправляем на страницу оплаты ЮКассы
    header('Location: ' . $response['confirmation']['confirmation_url']);
    exit;
}
?>