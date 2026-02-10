<?php
require_once 'config.php';
require_once 'cart_functions.php';


$input = file_get_contents('php://input');
$event = json_decode($input, true);

if ($event && $event['event'] === 'payment.succeeded') {
    $payment = $event['object'];
    $orderId = $payment['metadata']['order_id'] ?? null;
    
    if ($orderId) {
        $pdo = getDBConnection();
        
       
        $stmt = $pdo->prepare("UPDATE orders SET status = 'paid' WHERE id = ?");
        $stmt->execute([$orderId]);
    }
}


http_response_code(200);
?>