<?php
require_once 'config.php';
require_once 'cart_functions.php';
session_start();

if (!isset($_GET['orderId'])) {
    if (!isset($_SESSION['pending_order'])) {
        header("Location: cart.php");
        exit;
    }
}

$pdo = getDBConnection();
$orderId = $_GET['orderId'] ?? $_SESSION['pending_order']['order_id'] ?? null;

if (!$orderId) {
    header("Location: cart.php");
    exit;
}

try {
    $stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ?");
    $stmt->execute([$orderId]);
    $order = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$order) {
        throw new Exception('Заказ не найден');
    }

    $itemsStmt = $pdo->prepare("SELECT * FROM order_items WHERE order_id = ?");
    $itemsStmt->execute([$orderId]);
    $orderItems = $itemsStmt->fetchAll(PDO::FETCH_ASSOC);

    if ($order['status'] === 'paid' || $order['status'] === 'preparing') {
        clearCart();
        unset($_SESSION['pending_order']);
        unset($_SESSION['applied_promo']);
        unset($_SESSION['delivery_type']);
        unset($_SESSION['delivery_address']);
        unset($_SESSION['delivery_time']);
        unset($_SESSION['leave_at_door']);
        unset($_SESSION['hand_over']);
    }
} catch (Exception $e) {
    $error = $e->getMessage();
}

function calculateCourierArrival($deliveryTime)
{
    if (empty($deliveryTime) || !strtotime($deliveryTime)) {
        $arrivalTime = new DateTime('now', new DateTimeZone('Europe/Moscow'));
        $arrivalTime->modify('+45 minutes');
        return [
            'time' => $arrivalTime->format('H:i'),
            'message' => 'Курьер прибудет примерно в ' . $arrivalTime->format('H:i'),
            'is_estimated' => true
        ];
    }

    $deliveryDateTime = DateTime::createFromFormat('H:i', $deliveryTime, new DateTimeZone('Europe/Moscow'));

    if (!$deliveryDateTime) {
        $deliveryDateTime = DateTime::createFromFormat('H:i:s', $deliveryTime, new DateTimeZone('Europe/Moscow'));
    }

    if (!$deliveryDateTime) {
        $arrivalTime = new DateTime('now', new DateTimeZone('Europe/Moscow'));
        $arrivalTime->modify('+45 minutes');
        return [
            'time' => $arrivalTime->format('H:i'),
            'message' => 'Курьер прибудет примерно в ' . $arrivalTime->format('H:i'),
            'is_estimated' => true
        ];
    }

    $now = new DateTime('now', new DateTimeZone('Europe/Moscow'));

    if ($deliveryDateTime < $now) {
        $deliveryDateTime->modify('+1 day');
    }

    $interval = $now->diff($deliveryDateTime);
    $hours = $interval->h;
    $minutes = $interval->i;

    if ($hours > 0) {
        $message = "Курьер прибудет через {$hours} ч. {$minutes} мин. (в {$deliveryTime})";
    } else {
        $message = "Курьер прибудет через {$minutes} мин. (в {$deliveryTime})";
    }

    return [
        'time' => $deliveryTime,
        'message' => $message,
        'hours' => $hours,
        'minutes' => $minutes,
        'is_estimated' => false
    ];
}

$courierInfo = null;
if (isset($order['delivery_type']) && $order['delivery_type'] === 'delivery') {
    $deliveryTime = $order['delivery_time'] ?? null;
    $courierInfo = calculateCourierArrival($deliveryTime);
}
?>

<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Заказ успешно оформлен - Сантос</title>
    <link rel="stylesheet" href="assets/css/cart.css">
    <link rel="shortcut icon" href="assets/img/icon/favicon.png" type="image/x-icon">
    <style>
        .success-container {
            max-width: 600px;
            margin: 40px auto;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        .success-icon {
            font-size: 80px;
            color: #4CAF50;
            margin-bottom: 20px;
        }

        .order-details {
            text-align: left;
            margin: 30px 0;
            padding: 20px;
            background: #f9f9f9;
            border-radius: 8px;
        }

        .order-item {
            display: flex;
            justify-content: space-between;
            margin: 10px 0;
            padding: 10px 0;
            border-bottom: 1px solid #eee;
        }

        .btn-continue {
            background-image: linear-gradient(to right, #452C1C, #723A15);
            color: white;
            padding: 15px 30px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            margin-top: 20px;
        }



        .courier-info {
            background-color: black;
            color: white;
            padding: 25px;
            border-radius: 12px;
            margin: 25px 0;
            text-align: center;
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.3);
            animation: pulse 2s infinite;
        }

        .courier-icon {
            font-size: 48px;
            margin-bottom: 15px;
            display: block;
        }

        .courier-title {
            font-size: 22px;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .courier-time {
            font-size: 28px;
            font-weight: bold;
            margin: 10px 0;
            background: rgba(255, 255, 255, 0.2);
            padding: 10px 20px;
            border-radius: 8px;
            display: inline-block;
        }

        .courier-message {
            font-size: 16px;
            opacity: 0.9;
            margin-top: 10px;
        }

        .estimated-note {
            font-size: 14px;
            font-style: italic;
            margin-top: 5px;
            opacity: 0.8;
        }

        .delivery-instructions {
            background: #e8f5e8;
            border-left: 4px solid #4CAF50;
            padding: 15px;
            margin: 15px 0;
            border-radius: 0 8px 8px 0;
            text-align: left;
        }

        .instruction-item {
            display: flex;
            align-items: center;
            margin: 8px 0;
            font-size: 14px;
        }

        .instruction-icon {
            margin-right: 10px;
            font-size: 16px;
        }

        @keyframes pulse {
            0% {
                transform: scale(1);
            }

            50% {
                transform: scale(1.02);
            }

            100% {
                transform: scale(1);
            }
        }

        .pickup-info {
            color: white;
            padding: 25px;
            border-radius: 12px;
            margin: 25px 0;
            text-align: center;
        }

        .pickup-icon {
            font-size: 48px;
            margin-bottom: 15px;
            display: block;
            color: white;
        }

        .pickup-title {
            font-size: 22px;
            font-weight: bold;
            margin-bottom: 10px;
            color: white;
        }

        .store-address {
            font-size: 18px;
            margin: 15px 0;
            background: rgba(255, 255, 255, 0.2);
            padding: 12px;
            border-radius: 8px;
            color: white;
        }
    </style>
</head>

<body>
    <div class="content">
        <div class="container">
            <header>
                <div class="nav_menu container">
                    <div class="logo">
                        <div class="logo_img">
                            <a href="index.php"><img src="assets/img/icon/logo.png" alt=""></a>
                        </div>
                        <div class="prof_korz">
                            <?php if (isLoggedIn()): ?>
                                <a href="profile.php"><img src="assets/img/icon/profile.png" alt="Профиль"></a>
                            <?php else: ?>
                                <a href="avtoriz.php"><img src="assets/img/icon/profile.png" alt="Войти"></a>
                            <?php endif; ?>
                            <a href="cart.php"><img src="assets/img/icon/korzina.png" alt=""></a>
                        </div>
                    </div>

                    <div class="desktop-nav">
                        <nav>
                            <a href="index.php">Главная</a>
                            <a href="catalog.php">Меню</a>
                            <a href="dostavka.php">Доставка</a>
                            <?php if (isAdmin()): ?>
                                <a href="admin_tovars.php">Админ-панель</a>
                            <?php endif; ?>
                        </nav>
                        <div class="tel">
                            <a href="tel:+7 989 131-00-00">+7 989 131-00-00</a>
                        </div>
                    </div>

                    <input type="checkbox" id="burger">
                    <label for="burger"></label>
                    <div class="menu_nav">
                        <nav>
                            <a href="index.php">Главная</a>
                            <a href="catalog.php">Меню</a>
                            <a href="dostavka.php">Доставка</a>
                            <?php if (isAdmin()): ?>
                                <a href="admin_tovars.php">Админ-панель</a>
                            <?php endif; ?>
                        </nav>
                        <div class="tel">
                            <a href="tel:+7 989 131-00-00">+7 989 131-00-00</a>
                            <div class="sleva">
                                <p> г. Казань ул. Космонавтов 100</p>
                            </div>
                            <div class="sprava">
                                <a href="mailto:hehehe@gmail.com">hehehe@gmail.com</a>
                                <br>
                                <div class="soc_seti">
                                    <img src="assets/img/icon/vk.png" alt="">
                                    <img src="assets/img/icon/tg.png" alt="">
                                    <img src="assets/img/icon/email.png" alt="">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </header>


        </div>

        <div class="container">
            <?php if (isset($error)): ?>
                <div class="success-container">
                    <div style="color: #f44336; font-size: 80px; margin-bottom: 20px;">❌</div>
                    <h2>Произошла ошибка</h2>
                    <p><?php echo htmlspecialchars($error); ?></p>
                    <a href="cart.php" class="btn-continue">Вернуться в корзину</a>
                </div>
            <?php else: ?>
                <div class="success-container">
                    <div class="success-icon">✅</div>
                    <h2>Заказ успешно оформлен!</h2>
                    <p>Спасибо за ваш заказ. Номер вашего заказа: <strong>#<?php echo $orderId; ?></strong></p>

                    <?php if (isset($order['delivery_type']) && $order['delivery_type'] === 'delivery'): ?>
                        <div class="courier-info">
                            <div class="courier-icon">🚴‍♂️</div>
                            <div class="courier-title">Курьер в пути!</div>
                            <?php if ($courierInfo): ?>
                                <div class="courier-time"><?php echo $courierInfo['time']; ?></div>
                                <div class="courier-message"><?php echo $courierInfo['message']; ?></div>
                                <?php if ($courierInfo['is_estimated']): ?>
                                    <div class="estimated-note">*Примерное время</div>
                                <?php endif; ?>
                            <?php endif; ?>
                        </div>


                    <?php else: ?>
                        <div class="pickup-info">
                            <div class="pickup-title">Самовывоз</div>
                            <div class="store-address">
                                г. Казань, ул. Космонавтов, 100
                            </div>
                            <div class="courier-message">
                                Заказ будет готов через 20-30 минут<br>
                                Часы работы: Пн-Пт 9:00-22:00
                            </div>
                        </div>

                    <?php endif; ?>

                </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="container">
        <footer>
            <div class="foot_nav_menu">
                <div class="foot_logo">
                    <div class="foot_logo_img">
                        <img src="assets/img/icon/logo.png" alt="">
                    </div>
                    <div class="foot_prof_korz">
                        <?php if (isLoggedIn()): ?>
                            <a href="profile.php"><img src="assets/img/icon/profile.png" alt="Профиль"></a>
                        <?php else: ?>
                            <a href="avtoriz.php"><img src="assets/img/icon/profile.png" alt="Войти"></a>
                        <?php endif; ?>
                        <a href="cart.php"><img src="assets/img/icon/korzina.png" alt=""></a>
                    </div>
                </div>

                <nav>
                    <a href="index.php">Главная</a>
                    <a href="catalog.php">Меню</a>
                    <a href="dostavka.php">Доставка</a>
                    <?php if (isAdmin()): ?>
                        <a href="admin_tovars.php">Админ-панель</a>
                    <?php endif; ?>
                </nav>
                <div class="foot_tel">
                    <a href="tel:+7 989 131-00-00">+7 989 131-00-00</a>
                </div>
            </div>

            <div class="footer_second">
                <div class="sleva">
                    <p>Пн-пт: 9:00-22:00
                    <p> г. Казань ул. Космонавтов 100</p>
                    <span>
                        <p> ©2025 Сантос. Все права защищены. Политика конфиденциальности</p>
                    </span>
                </div>
                <div class="sprava">
                    <a href="mailto:hehehe@gmail.com">hehehe@gmail.com</a>
                    <br>
                    <div class="soc_seti">
                        <img src="assets/img/icon/vk.png" alt="">
                        <img src="assets/img/icon/tg.png" alt="">
                        <img src="assets/img/icon/email.png" alt="">
                    </div>
                </div>
            </div>
        </footer>
    </div>
</body>

</html>