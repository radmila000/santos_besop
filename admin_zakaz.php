<?php
require_once 'config.php';

if (!isLoggedIn() || !isAdmin()) {
    header("Location: avtoriz.php");
    exit;
}

$pdo = getDBConnection();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update_status'])) {
        $orderId = (int)$_POST['order_id'];
        $newStatus = $_POST['status'];

        try {
            $stmt = $pdo->prepare("UPDATE orders SET status = ?, updated_at = NOW() WHERE id = ?");
            $stmt->execute([$newStatus, $orderId]);

            $_SESSION['success_message'] = "Статус заказа #$orderId успешно обновлен";
            header("Location: admin_zakaz.php");
            exit;
        } catch (Exception $e) {
            $_SESSION['error_message'] = "Ошибка при обновлении статуса: " . $e->getMessage();
        }
    }
}

$statusFilter = $_GET['status'] ?? 'all';

$sql = "SELECT o.*, 
               COUNT(oi.id) as items_count,
               GROUP_CONCAT(oi.product_name SEPARATOR ', ') as product_names
        FROM orders o 
        LEFT JOIN order_items oi ON o.id = oi.order_id 
        WHERE 1=1";

$params = [];

if ($statusFilter !== 'all') {
    $sql .= " AND o.status = ?";
    $params[] = $statusFilter;
}

$sql .= " GROUP BY o.id ORDER BY o.created_at DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$orders = $stmt->fetchAll();

$statusStatsStmt = $pdo->query("
    SELECT status, COUNT(*) as count 
    FROM orders 
    GROUP BY status
");
$statusStats = $statusStatsStmt->fetchAll(PDO::FETCH_KEY_PAIR);
?>

<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Управление заказами - Сантос</title>
    <link rel="stylesheet" href="assets/css/admin_zakaz.css">
    <link rel="shortcut icon" href="assets/img/icon/favicon.png" type="image/x-icon">
</head>

<body>
    <!-- menu -->
    <div class="block_admin">
        <div class="menu">
            <div class="name">
                <a href="index.php"><img src="assets/img/admin/me.png" alt=""></a>
                <div class="fio">
                    <?php
                    $currentUser = getCurrentUser();
                    if ($currentUser):
                    ?>
                        <p><?php echo htmlspecialchars($currentUser['name']); ?></p>
                        <p style="font-size: 12px; color: #999; margin-top: 5px;">
                            <?php echo htmlspecialchars($currentUser['email']); ?>
                        </p>
                    <?php else: ?>
                        <p>Гость</p>
                    <?php endif; ?>
                </div>
                <div class="info">
                    <a href="logout.php" title="Выйти" style="text-decoration: none; color: white;">
                        <span style="font-size: 14px;">Выйти</span>
                    </a>
                </div>
            </div>
            <div class="tovars">
                <a href="admin_tovars.php">
                    <p>Товары</p>
                </a>
            </div>
            <div class="zakaz_menu">
                <a href="admin_zakaz.php">
                    <p>Заказы</p>
                </a>
            </div>
            <div class="otz">
                <a href="admin_otzyv.php">
                    <p>Отзывы</p>
                </a>
            </div>
        </div>

        <div class="container">
            <div class="zag">
                <h1>Управление заказами</h1>
            </div>

            <!-- Сообщения об успехе/ошибке -->
            <?php if (isset($_SESSION['success_message'])): ?>
                <div class="success-message">
                    <?php echo $_SESSION['success_message'];
                    unset($_SESSION['success_message']); ?>
                </div>
            <?php endif; ?>

            <?php if (isset($_SESSION['error_message'])): ?>
                <div class="error-message">
                    <?php echo $_SESSION['error_message'];
                    unset($_SESSION['error_message']); ?>
                </div>
            <?php endif; ?>



            <div class="zakaz_pravo">
                <div class="status-filters">
                    <a href="?status=all" class="<?php echo $statusFilter === 'all' ? 'active' : ''; ?>">
                        Все (<?php echo array_sum($statusStats); ?>)
                    </a>

                    <a href="?status=ready" class="<?php echo $statusFilter === 'ready' ? 'active' : ''; ?>">
                        Принятые (<?php echo $statusStats['ready'] ?? 0; ?>)
                    </a>

                    <a href="?status=cancelled" class="<?php echo $statusFilter === 'cancelled' ? 'active' : ''; ?>">
                        Отменены (<?php echo $statusStats['cancelled'] ?? 0; ?>)
                    </a>
                </div>

                <?php if (empty($orders)): ?>
                    <div class="no-orders">
                        <h3>Заказы не найдены</h3>
                        <p>Нет заказов по выбранному фильтру</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($orders as $order): ?>
                        <div class="order-card">
                            <div class="order-header">
                                <div class="order-info-main">
                                    <h2>Заказ #<?php echo $order['id']; ?></h2>
                                    <div class="order-meta">
                                        <span class="order-date"><?php echo date('d.m.Y H:i', strtotime($order['created_at'])); ?></span>

                                        <?php
                                        $statusLabels = [

                                            'ready' => 'Готов',

                                            'cancelled' => 'Отменен'
                                        ];
                                        echo $statusLabels[$order['status']] ?? $order['status'];
                                        ?>
                                        </span>
                                    </div>
                                </div>
                                <div class="order-actions">
                                    <form method="POST" class="status-form">
                                        <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                                        <select name="status" onchange="this.form.submit()">

                                            <option value="ready" <?php echo $order['status'] === 'ready' ? 'selected' : ''; ?>>Готов</option>

                                            <option value="cancelled" <?php echo $order['status'] === 'cancelled' ? 'selected' : ''; ?>>Отменить</option>
                                            <style>
                                                .order-actions option {
                                                    color: #000;
                                                }
                                            </style>
                                        </select>
                                        <input type="hidden" name="update_status" value="1">
                                    </form>
                                </div>
                            </div>

                            <div class="order-content">
                                <div class="order-details">
                                    <div class="user-info">
                                        <h4>Информация о клиенте:</h4>
                                        <p><strong>Имя:</strong> <?php echo htmlspecialchars($order['customer_name']); ?></p>
                                        <p><strong>Телефон:</strong> <?php echo htmlspecialchars($order['customer_phone']); ?></p>
                                        <?php if (!empty($order['customer_email'])): ?>
                                            <p><strong>Email:</strong> <?php echo htmlspecialchars($order['customer_email']); ?></p>
                                        <?php endif; ?>
                                    </div>

                                    <div class="delivery-info">
                                        <h4>Доставка:</h4>
                                        <p><strong>Способ:</strong>
                                            <?php echo $order['delivery_type'] === 'delivery' ? 'Доставка' : 'Самовывоз'; ?>
                                        </p>
                                        <?php if ($order['delivery_type'] === 'delivery'): ?>
                                            <p><strong>Адрес:</strong> <?php echo htmlspecialchars($order['delivery_address']); ?></p>
                                            <?php if (!empty($order['delivery_time'])): ?>
                                                <p><strong>Время доставки:</strong> <?php echo date('H:i', strtotime($order['delivery_time'])); ?></p>
                                            <?php endif; ?>
                                            <?php if ($order['leave_at_door']): ?>
                                                <p><strong>Оставить у двери</strong></p>
                                            <?php endif; ?>
                                            <?php if ($order['hand_over']): ?>
                                                <p><strong>Отдать в руки</strong></p>
                                            <?php endif; ?>
                                        <?php endif; ?>
                                    </div>

                                    <div class="order-summary">
                                        <h4>Сумма заказа:</h4>
                                        <p><strong>Товары:</strong> <?php echo number_format($order['total_amount'], 2, '.', ' '); ?> ₽</p>
                                        <?php if ($order['discount_amount'] > 0): ?>
                                            <p><strong>Скидка:</strong> -<?php echo number_format($order['discount_amount'], 2, '.', ' '); ?> ₽</p>
                                        <?php endif; ?>
                                        <p><strong>Доставка:</strong> <?php echo number_format($order['delivery_cost'], 2, '.', ' '); ?> ₽</p>
                                        <p class="final-amount"><strong>Итого:</strong> <?php echo number_format($order['final_amount'], 2, '.', ' '); ?> ₽</p>
                                    </div>
                                </div>

                                <div class="order-items">
                                    <h4>Состав заказа (<?php echo $order['items_count']; ?> товаров):</h4>
                                    <?php
                                    $itemsStmt = $pdo->prepare("
                                        SELECT oi.*, p.image 
                                        FROM order_items oi 
                                        LEFT JOIN products p ON oi.product_id = p.id 
                                        WHERE oi.order_id = ?
                                    ");
                                    $itemsStmt->execute([$order['id']]);
                                    $orderItems = $itemsStmt->fetchAll();
                                    ?>

                                    <?php foreach ($orderItems as $item): ?>
                                        <div class="order-item">
                                            <?php if (!empty($item['image'])): ?>
                                                <img src="<?php echo htmlspecialchars($item['image']); ?>"
                                                    alt="<?php echo htmlspecialchars($item['product_name']); ?>"
                                                    class="item-image">
                                            <?php else: ?>
                                                <img src="assets/img/cards/card1.png"
                                                    alt="<?php echo htmlspecialchars($item['product_name']); ?>"
                                                    class="item-image">
                                            <?php endif; ?>
                                            <div class="item-details">
                                                <h5><?php echo htmlspecialchars($item['product_name']); ?></h5>
                                                <p>Количество: <?php echo $item['quantity']; ?> шт.</p>
                                                <p>Цена: <?php echo number_format($item['product_price'], 2, '.', ' '); ?> ₽</p>
                                                <p class="item-total">Сумма: <?php echo number_format($item['total_price'], 2, '.', ' '); ?> ₽</p>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
   
</body>

</html>