<?php
require_once 'config.php';
requireLogin(); 

$user = getCurrentUser();
$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_profile') {
    $name = trim($_POST['name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $email = trim($_POST['email'] ?? '');
    
    if (empty($name) || empty($email)) {
        $message = 'Имя и email обязательны для заполнения';
        $messageType = 'error';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = 'Неверный формат email';
        $messageType = 'error';
    } else {
        try {
            $pdo = getDBConnection();
            
            $stmt = $pdo->prepare("SELECT id FROM users WHERE email = :email AND id != :id");
            $stmt->bindParam(':email', $email, PDO::PARAM_STR);
            $stmt->bindParam(':id', $user['id'], PDO::PARAM_INT);
            $stmt->execute();
            
            if ($stmt->fetch()) {
                $message = 'Email уже используется другим пользователем';
                $messageType = 'error';
            } else {
                $stmt = $pdo->prepare("UPDATE users SET name = :name, phone = :phone, email = :email WHERE id = :id");
                $stmt->bindParam(':name', $name, PDO::PARAM_STR);
                $stmt->bindParam(':phone', $phone, PDO::PARAM_STR);
                $stmt->bindParam(':email', $email, PDO::PARAM_STR);
                $stmt->bindParam(':id', $user['id'], PDO::PARAM_INT);
                
                if ($stmt->execute()) {
                    $_SESSION['user_name'] = $name;
                    $_SESSION['user_email'] = $email;
                    $user = getCurrentUser(); 
                    $message = 'Профиль успешно обновлен!';
                    $messageType = 'success';
                } else {
                    $message = 'Ошибка при обновлении профиля';
                    $messageType = 'error';
                }
            }
        } catch (PDOException $e) {
            $message = 'Ошибка базы данных: ' . $e->getMessage();
            $messageType = 'error';
        }
    }
}


$recentOrderItems = [];
try {
    $pdo = getDBConnection();
    
    $tableExists = $pdo->query("SHOW TABLES LIKE 'orders'")->rowCount() > 0;
    
    if ($tableExists) {
        $stmt = $pdo->prepare("
            SELECT 
                p.image as product_image
            FROM order_items oi 
            JOIN orders o ON oi.order_id = o.id 
            LEFT JOIN products p ON oi.product_id = p.id
            WHERE o.user_id = :user_id 
            ORDER BY o.created_at DESC
            LIMIT 4
        ");
        $stmt->bindParam(':user_id', $user['id'], PDO::PARAM_INT);
        $stmt->execute();
        $recentOrderItems = $stmt->fetchAll();
    }
} catch (PDOException $e) {
    error_log("Ошибка при получении заказов: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Личный кабинет - Сантос</title>
    <link rel="stylesheet" href="assets/css/profile.css">
    <link rel="shortcut icon" href="assets/img/icon/favicon.png" type="image/x-icon">
    <style>
        .message {
            padding: 15px;
            margin: 20px 0;
            border-radius: 5px;
            text-align: center;
        }
        .message.success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
            margin-top: -20px;
        }
        .message.error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        .logout-btn {
            margin-top: 20px;
            padding: 10px 20px;
            background-color: transparent;
            color: black;
            text-decoration: none;
            border-radius: 5px;
            border: 1px solid black;
            display: inline-block;
        }
     
        .role-badge {
            display: inline-block;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 14px;
            margin-left: 10px;
        }
        .role-admin {
            background-color: #dc3545;
            color: white;
        }
        .role-user {
            background-color: #28a745;
            color: white;
        }
        .role-client {
            background-color: #17a2b8;
            color: white;
        }

        .orders-section {
            margin-top: 40px;
            padding-top: 30px;
            border-top: 1px solid #eee;
        }

        .orders-gallery {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            margin-top: 20px;
            justify-content: center;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
        }

        .order-image {
            width: 120px;
            height: 120px;
            object-fit: cover;
            border-radius: 12px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
            border: 3px solid #f0f0f0;
        }

        .order-image:hover {
            transform: scale(1.05);
            box-shadow: 0 5px 20px rgba(0,0,0,0.2);
            border-color: #d4a762;
        }

        .no-orders {
            text-align: center;
            color: #999;
           
            background: #f9f9f9;
            border-radius: 15px;
            border: 2px dashed #ddd;
            width: 100%;
            height: 140px;
        }

        .no-orders-icon {
            font-size: 48px;
            margin-bottom: 20px;
            opacity: 0.5;
        }

        .no-orders a {
            color: #d4a762;
            text-decoration: none;
            font-weight: bold;
        }

        .no-orders a:hover {
            text-decoration: underline;
        }

        .empty-image {
            width: 120px;
            height: 120px;
            background: #f5f5f5;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #999;
            font-size: 32px;
            border: 3px solid #f0f0f0;
        }

        @media (max-width: 768px) {
            .orders-gallery {
                gap: 12px;
                max-width: 100%;
            }
            
            .order-image {
                width: 100px;
                height: 100px;
            }
            
            .empty-image {
                width: 100px;
                height: 100px;
            }
        }

        @media (max-width: 480px) {
            .orders-gallery {
                gap: 10px;
            }
            
            .order-image {
                width: 90px;
                height: 90px;
            }
            
            .empty-image {
                width: 90px;
                height: 90px;
            }
        }

        .orders-gallery:has(.order-image:nth-child(1):last-child) {
            justify-content: center;
        }
        .orders-gallery:has(.order-image:nth-child(2):last-child) {
            justify-content: space-around;
        }
        .orders-gallery:has(.order-image:nth-child(3):last-child) {
            justify-content: space-between;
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
                            <a href="profile.php"><img src="assets/img/icon/profile.png" alt=""></a>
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
    </div>

    <div class="profile container">
        <div class="zag">
            <h2>ПРОФИЛЬ</h2>
            <?php if ($user): ?>
                <p style="margin-top: 10px;">
                    <?php 
                    $roleNames = ['admin' => 'Администратор', 'user' => 'Пользователь', 'client' => 'Клиент'];
                    $roleClass = 'role-' . $user['role'];
                    echo htmlspecialchars($roleNames[$user['role']] ?? $user['role']);
                    ?>
                </p>
            <?php endif; ?>
        </div>
        
        <?php if ($message): ?>
            <div class="message <?php echo $messageType; ?>">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>
        
        <div class="person">
            <div class="img">
                <img src="assets/img/profile/me.jpg" alt="Аватар">
            </div>
            <div class="inputs">
                <form method="POST">
                    <input type="hidden" name="action" value="update_profile">
                    
                    <input type="text" name="name" placeholder="Введите имя..." 
                           value="<?php echo htmlspecialchars($user['name'] ?? ''); ?>" required>
                    
                    <input type="tel" name="phone" placeholder="Введите телефон..." 
                           value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>">
                    
                    <input type="email" name="email" placeholder="Введите эл.почту..." 
                           value="<?php echo htmlspecialchars($user['email'] ?? ''); ?>" required>
                    
                    <input type="submit" value="Сохранить">
                </form>
            </div>
        </div>
        
        <div style="text-align: center; margin-top: 20px;">
            <a href="logout.php" class="logout-btn">Выйти</a>
        </div>
        
        <div class="orders-section">
            <h3 style=" color: #333; text-align: center;">Последние заказы</h3>
            
            <div class="orders-gallery">
                <?php if (empty($recentOrderItems)): ?>
                    <div class="no-orders">
                     
                        <p style="font-size: 20px;  color: #666;">У вас пока нет заказов</p>
                        <p style="font-size: 14px; color: #888;">
                            Сделайте свой первый заказ в <a href="catalog.php">каталоге</a>!
                        </p>
                    </div>
                <?php else: ?>
                    <?php foreach ($recentOrderItems as $item): ?>
                        <?php if (!empty($item['product_image'])): ?>
                            <img src="<?php echo htmlspecialchars($item['product_image']); ?>" 
                                 class="order-image"
                                 onerror="this.style.display='none'">
                        <?php else: ?>
                            <div class="empty-image">☕</div>
                        <?php endif; ?>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="container">
        <footer>
            <div class="foot_nav_menu">
                <div class="foot_logo">
                    <div class="foot_logo_img">
                        <a href="index.php"><img src="assets/img/icon/logo.png" alt=""></a>
                    </div>
                    <div class="foot_prof_korz">
                        <a href="profile.php"><img src="assets/img/icon/profile.png" alt=""></a>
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