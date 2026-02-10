<?php
require_once 'config.php';
require_once 'cart_functions.php';

$pdo = getDBConnection();

$deliveryCost = 300;
$discount = 0;
$discountPercent = 0;
$appliedPromo = '';
$orderSuccess = false;
$orderError = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update_quantity'])) {
        $productId = $_POST['product_id'];
        $quantity = (int)$_POST['quantity'];
        updateCartQuantity($productId, $quantity);
        header("Location: cart.php");
        exit;
    } elseif (isset($_POST['remove_item'])) {
        $productId = $_POST['product_id'];
        removeFromCart($productId);
        header("Location: cart.php");
        exit;
    } elseif (isset($_POST['clear_cart'])) {
        clearCart();
        header("Location: cart.php");
        exit;
    } elseif (isset($_POST['apply_promo'])) {
        $promoCode = trim($_POST['promo_code']);
        if ($promoCode === 'SANTOS15') {
            $discountPercent = 15;
            $appliedPromo = $promoCode;
            $_SESSION['applied_promo'] = $promoCode;
        } else {
            $appliedPromo = 'invalid';
        }
        header("Location: cart.php");
        exit;
    } elseif (isset($_POST['update_delivery'])) {
        $deliveryType = $_POST['delivery_type'] ?? 'delivery';
        $_SESSION['delivery_type'] = $deliveryType;

        if (isset($_POST['address'])) {
            $_SESSION['delivery_address'] = trim($_POST['address']);
        }

        $_SESSION['leave_at_door'] = isset($_POST['leave_at_door']);
        $_SESSION['hand_over'] = isset($_POST['hand_over']);

        if (isset($_POST['delivery_time'])) {
            $_SESSION['delivery_time'] = $_POST['delivery_time'];
        }
        header("Location: cart.php");
        exit;
    } elseif (isset($_POST['create_order'])) {
        try {
            $pdo->beginTransaction();

            $customerName = trim($_POST['customer_name'] ?? '');
            $customerPhone = trim($_POST['customer_phone'] ?? '');
            $customerEmail = trim($_POST['customer_email'] ?? '');

            if (empty($customerName) || empty($customerPhone)) {
                throw new Exception('Пожалуйста, заполните имя и телефон');
            }

            $cartItems = getCartItems($pdo);
            $cartTotal = getCartTotal($cartItems);

            if (empty($cartItems)) {
                throw new Exception('Корзина пуста');
            }

            if (isset($_SESSION['applied_promo']) && $_SESSION['applied_promo'] === 'SANTOS15') {
                $discountPercent = 15;
                $discount = ($cartTotal * $discountPercent) / 100;
            }

            $deliveryType = $_SESSION['delivery_type'] ?? 'delivery';
            $deliveryCost = $deliveryType === 'pickup' ? 0 : 300;
            $finalTotal = $cartTotal - $discount + $deliveryCost;

            $stmt = $pdo->prepare("
                INSERT INTO orders (
                    user_id, customer_name, customer_phone, customer_email,
                    delivery_address, delivery_type, delivery_time,
                    leave_at_door, hand_over, total_amount, discount_amount,
                    delivery_cost, final_amount, status
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'preparing')
            ");

            $userId = isLoggedIn() ? $_SESSION['user_id'] : null;
            $deliveryAddress = $_SESSION['delivery_address'] ?? '';
            $deliveryTime = $_SESSION['delivery_time'] ?? null;
            $leaveAtDoor = $_SESSION['leave_at_door'] ?? false;
            $handOver = $_SESSION['hand_over'] ?? false;

            $stmt->execute([
                $userId,
                $customerName,
                $customerPhone,
                $customerEmail,
                $deliveryAddress,
                $deliveryType,
                $deliveryTime,
                $leaveAtDoor ? 1 : 0,
                $handOver ? 1 : 0,
                $cartTotal,
                $discount,
                $deliveryCost,
                $finalTotal
            ]);

            $orderId = $pdo->lastInsertId();

            $itemStmt = $pdo->prepare("
                INSERT INTO order_items (order_id, product_id, product_name, product_price, quantity, total_price)
                VALUES (?, ?, ?, ?, ?, ?)
            ");

            foreach ($cartItems as $item) {
                $itemStmt->execute([
                    $orderId,
                    $item['id'],
                    $item['name'],
                    $item['price'],
                    $item['quantity'],
                    $item['price'] * $item['quantity']
                ]);
            }

            $pdo->commit();

            $_SESSION['pending_order'] = [
                'order_id' => $orderId,
                'final_amount' => $finalTotal,
                'delivery_type' => $deliveryType,
                'delivery_time' => $deliveryTime
            ];

            header("Location: yookassa_payment.php");
            exit;
        } catch (Exception $e) {
            $pdo->rollBack();
            $orderError = $e->getMessage();
        }
    } elseif (isset($_POST['remove_promo'])) {
        unset($_SESSION['applied_promo']);
        $appliedPromo = '';
        $discountPercent = 0;
        header("Location: cart.php");
        exit;
    }
}

if (isset($_SESSION['applied_promo']) && $_SESSION['applied_promo'] === 'SANTOS15') {
    $discountPercent = 15;
    $appliedPromo = 'SANTOS15';
}

$deliveryType = $_SESSION['delivery_type'] ?? 'delivery';
$deliveryTime = $_SESSION['delivery_time'] ?? '13:00';

if ($deliveryType === 'pickup') {
    $deliveryCost = 0;
} else {
    $deliveryCost = 300;
}

$cartItems = getCartItems($pdo);
$cartTotal = getCartTotal($cartItems);


if ($discountPercent > 0) {
    $discount = ($cartTotal * $discountPercent) / 100;
}

$finalTotal = $cartTotal - $discount + $deliveryCost;
?>


<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Корзина - Сантос</title>
    <link rel="stylesheet" href="assets/css/cart.css">
    <link rel="shortcut icon" href="assets/img/icon/favicon.png" type="image/x-icon">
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

                    <!-- Десктопное меню -->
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

                    <!-- Бургер меню -->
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

            <div class="zag container">
                <h2>КОРЗИНА</h2>
            </div>
        </div>

        <div class="cart container">
            <?php if (empty($cartItems)): ?>
                <div style="text-align: center; padding: 40px">
                    <h3>Корзина пуста</h3>
                    <p>Перейдите в <a href="catalog.php">каталог</a> чтобы добавить товары</p>
                </div>
            <?php else: ?>
                <div class="left">
                    <div class="name">
                        <p>Товар</p>
                        <div class="name_sprava">
                            <p>Количество</p>
                            <p>Цена</p>
                            <p>Удалить</p>
                        </div>
                    </div>
                    <hr>

                    <?php foreach ($cartItems as $item): ?>
                        <div class="stroka">
                            <div class="name_foto">
                                <?php if ($item['image']): ?>
                                    <img src="<?php echo htmlspecialchars($item['image']); ?>"
                                        alt="<?php echo htmlspecialchars($item['name']); ?>">
                                <?php else: ?>
                                    <img src="assets/img/cards/card1.png"
                                        alt="<?php echo htmlspecialchars($item['name']); ?>">
                                <?php endif; ?>
                                <p><?php echo htmlspecialchars($item['name']); ?></p>
                            </div>

                            <form method="POST" class="quantity-form">
                                <input type="hidden" name="product_id" value="<?php echo $item['id']; ?>">
                                <div class="count">
                                    <button type="submit" name="update_quantity"
                                        onclick="this.form.quantity.value = <?php echo $item['quantity'] + 1; ?>">+</button>
                                    <input type="hidden" name="quantity" value="<?php echo $item['quantity']; ?>">
                                    <span><?php echo $item['quantity']; ?></span>
                                    <button type="submit" name="update_quantity"
                                        onclick="this.form.quantity.value = <?php echo $item['quantity'] - 1; ?>">-</button>
                                </div>
                            </form>

                            <h4><?php echo number_format($item['price'] * $item['quantity'], 2, '.', ' '); ?> ₽</h4>

                            <form method="POST" class="delete-form">
                                <input type="hidden" name="product_id" value="<?php echo $item['id']; ?>">
                                <div class="del">
                                    <button type="submit" name="remove_item" style="background: none; border: none; cursor: pointer;">
                                        <img src="assets/img/icon/del.png" alt="Удалить">
                                    </button>
                                </div>
                            </form>
                        </div>
                        <hr>
                    <?php endforeach; ?>


                </div>

                <div class="right">
                    <div class="verh">
                        <div class="zag2">
                            <h2>Доставка</h2>
                        </div>

                        <form method="POST" id="delivery-form">
                            <h3>Адрес доставки:</h3>
                            <input type="text" placeholder="Город, улица, подъезд, квартира..." name="address"
                                value="<?php echo isset($_SESSION['delivery_address']) ? htmlspecialchars($_SESSION['delivery_address']) : ''; ?>">
                            <?php if ($deliveryType === 'delivery'): ?>
                                <div class="delivery-time" style="margin: 15px 0;">
                                    <h3 style="color: #000; margin-bottom: 8px;">Время доставки:</h3>
                                    <input type="time" name="delivery_time"
                                        value="<?php echo htmlspecialchars($deliveryTime); ?>"
                                        min="09:00" max="22:00"
                                        style="width: 200px; padding: 8px; border: 1px solid #ddd; border-radius: 5px; color: #000;">
                                    <small style="color: #666; display: block; margin-top: 5px;">
                                        Доставка с 9:00 до 22:00
                                    </small>
                                </div>
                            <?php endif; ?>


                            <div class="delivery-options">
                                <div class="checkbox">
                                    <input type="radio" name="delivery_type" value="delivery" id="delivery_radio"
                                        <?php echo ($deliveryType === 'delivery') ? 'checked' : ''; ?>>
                                    <label for="delivery_radio">Доставка курьером (300 ₽)</label>
                                </div>

                                <div class="delivery-methods" id="delivery_methods" style="<?php echo ($deliveryType === 'delivery') ? '' : 'display: none;'; ?>">
                                    <div class="checkbox">
                                        <input type="checkbox" name="leave_at_door" id="leave_at_door"
                                            <?php echo isset($_SESSION['leave_at_door']) && $_SESSION['leave_at_door'] ? 'checked' : ''; ?>>
                                        <label for="leave_at_door">Оставить у двери</label>
                                    </div>
                                    <div class="checkbox">
                                        <input type="checkbox" name="hand_over" id="hand_over"
                                            <?php echo isset($_SESSION['hand_over']) && $_SESSION['hand_over'] ? 'checked' : ''; ?>>
                                        <label for="hand_over">Отдать в руки</label>
                                    </div>
                                </div>

                                <div class="checkbox">
                                    <input type="radio" name="delivery_type" value="pickup" id="pickup_radio"
                                        <?php echo ($deliveryType === 'pickup') ? 'checked' : ''; ?>>
                                    <label for="pickup_radio">Самовывоз (0 ₽)</label>
                                </div>
                            </div>

                            <button type="submit" name="update_delivery" class="update-delivery-btn">Обновить доставку</button>
                        </form>
                    </div>

                    <div class="niz">
                        <div class="zag3">
                            <h3>Оплата заказа</h3>
                        </div>

                        <div class="promocod-section">
                            <?php if ($appliedPromo === 'SANTOS15'): ?>
                                <div class="promo-applied">
                                    <p>✅ Промокод применен! Скидка 15%</p>
                                    <form method="POST" style="display: inline; ">
                                        <button type="submit" name="remove_promo" class="remove-promo-btn">✕</button>
                                    </form>
                                </div>
                            <?php else: ?>
                                <form method="POST" class="promocod-form">
                                    <div class="promocod">
                                        <input type="text" placeholder="Промокод..." name="promo_code"
                                            value="<?php echo ($appliedPromo === 'invalid') ? htmlspecialchars($_POST['promo_code'] ?? '') : ''; ?>"
                                            class="<?php echo ($appliedPromo === 'invalid') ? 'invalid' : ''; ?>">
                                        <button type="submit" name="apply_promo" id="apply_promo">Применить</button>
                                    </div>
                                    <?php if ($appliedPromo === 'invalid'): ?>
                                        <p class="promo-error">Неверный промокод</p>
                                    <?php endif; ?>
                                </form>

                            <?php endif; ?>
                        </div>

                        <div class="cost">
                            <div class="scidka">
                                <p>Товары:</p>
                                <p id="subtotal"><?php echo number_format($cartTotal, 2, '.', ' '); ?> ₽</p>
                            </div>

                            <?php if ($discount > 0): ?>
                                <div class="scidka discount-line">
                                    <p>Скидка (<?php echo $discountPercent; ?>%):</p>
                                    <p style="color: #4CAF50;">-<?php echo number_format($discount, 2, '.', ' '); ?> ₽</p>
                                </div>
                            <?php endif; ?>

                            <div class="scidka">
                                <p>Доставка:</p>
                                <p id="delivery"><?php echo number_format($deliveryCost, 2, '.', ' '); ?> ₽</p>
                            </div>

                            <div class="scidka">
                                <p>Способы оплаты:</p>
                            </div>
                            <div class="banks">
                                <img src="assets/img/icon/bank1.png" alt="Карта">
                                <img src="assets/img/icon/bank2.png" alt="Наличные">
                            </div>
                        </div>

                        <hr>
                        <div class="final_price">
                            <h3>Всего к оплате:</h3>
                            <h3 id="final-total"><?php echo number_format($finalTotal, 2, '.', ' '); ?> ₽</h3>
                        </div>


                        <form method="POST" class="order-form">
                            <div class="customer-info" style="margin: 20px 0;">
                                <h3 style="color: #000; margin-bottom: 15px;">Ваши данные:</h3>

                                <div style="display: flex; flex-direction: column; gap: 12px;">
                                    <input type="text" name="customer_name" placeholder="Ваше имя *" required
                                        style="padding: 12px; border: 1px solid #ddd; border-radius: 5px; color: #000;"
                                        value="<?php echo isLoggedIn() ? htmlspecialchars($_SESSION['user_name'] ?? '') : ''; ?>">

                                    <input type="tel" name="customer_phone" placeholder="Телефон *" required
                                        style="padding: 12px; border: 1px solid #ddd; border-radius: 5px; color: #000;"
                                        value="<?php echo isLoggedIn() ? htmlspecialchars($_SESSION['user_phone'] ?? '') : ''; ?>">

                                    <input type="email" name="customer_email" placeholder="Email (необязательно)"
                                        style="padding: 12px; border: 1px solid #ddd; border-radius: 5px; color: #000;"
                                        value="<?php echo isLoggedIn() ? htmlspecialchars($_SESSION['user_email'] ?? '') : ''; ?>">
                                </div>
                            </div>

                            <div class="btn_banner1">
                                <button type="submit" name="create_order" class="order-btn">Оформить заказ</button>
                            </div>
                        </form>
                    </div>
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

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const deliveryRadio = document.getElementById('delivery_radio');
            const pickupRadio = document.getElementById('pickup_radio');
            const deliveryMethods = document.getElementById('delivery_methods');
            const deliveryForm = document.getElementById('delivery-form');

            function updateDeliveryVisibility() {
                const deliveryTimeSection = document.querySelector('.delivery-time');

                if (deliveryRadio.checked) {
                    deliveryMethods.style.display = 'block';
                    if (deliveryTimeSection) {
                        deliveryTimeSection.style.display = 'block';
                    }
                } else {
                    deliveryMethods.style.display = 'none';
                    if (deliveryTimeSection) {
                        deliveryTimeSection.style.display = 'none';
                    }
                }
            }

            updateDeliveryVisibility();

            deliveryRadio.addEventListener('change', updateDeliveryVisibility);
            pickupRadio.addEventListener('change', updateDeliveryVisibility);

            const orderForm = document.querySelector('.order-form');
            if (orderForm) {
                orderForm.addEventListener('submit', function(e) {
                    const nameInput = document.querySelector('input[name="customer_name"]');
                    const phoneInput = document.querySelector('input[name="customer_phone"]');

                    if (!nameInput.value.trim()) {
                        e.preventDefault();
                        alert('Пожалуйста, введите ваше имя');
                        nameInput.focus();
                        return;
                    }

                    if (!phoneInput.value.trim()) {
                        e.preventDefault();
                        alert('Пожалуйста, введите ваш телефон');
                        phoneInput.focus();
                        return;
                    }

                    const phoneRegex = /^[\d\s\-\+\(\)]+$/;
                    if (!phoneRegex.test(phoneInput.value)) {
                        e.preventDefault();
                        alert('Пожалуйста, введите корректный номер телефона');
                        phoneInput.focus();
                        return;
                    }
                });
            }


            const timeInput = document.querySelector('input[type="time"]');
            if (timeInput) {
                const now = new Date();
                now.setHours(now.getHours() + 1);
                const minTime = now.toTimeString().slice(0, 5);
                timeInput.min = minTime > '09:00' ? minTime : '09:00';
            }
        });
    </script>
</body>

</html>