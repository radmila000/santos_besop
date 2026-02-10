<?php
require_once 'config.php';

$pdo = getDBConnection();
$success_message = '';
$error_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_review'])) {
    $user_name = trim($_POST['user_name'] ?? '');
    $user_email = trim($_POST['user_email'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if (empty($user_name)) {
        $error_message = 'Пожалуйста, введите ваше имя';
    } elseif (empty($message)) {
        $error_message = 'Пожалуйста, введите сообщение';
    } else {
        try {
            $pdo->exec("
                CREATE TABLE IF NOT EXISTS reviews (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    user_name VARCHAR(255) NOT NULL,
                    user_email VARCHAR(255),
                    message TEXT NOT NULL,
                    status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
                )
            ");
            
            $stmt = $pdo->prepare("
                INSERT INTO reviews (user_name, user_email, message) 
                VALUES (?, ?, ?)
            ");
            
            $stmt->execute([$user_name, $user_email, $message]);
            
            $success_message = 'Спасибо! Ваш отзыв отправлен.';
            
        } catch (Exception $e) {
            $error_message = 'Произошла ошибка при отправке отзыва. Попробуйте позже.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Оставить отзыв - Сантос</title>
    <link rel="stylesheet" href="assets/css/otzyv.css">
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
                                <a href="admin_zakaz.php">Админ-панель</a>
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
                                <a href="admin_zakaz.php">Админ-панель</a>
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

    <!-- ОТЗЫВ -->
    <div class="otz container">
        <div class="zag">
            <h2>ОСТАВИТЬ ОТЗЫВ</h2>
        </div>

        <!-- Сообщения об успехе/ошибке -->
        <?php if ($success_message): ?>
            <div style="color: green; text-align: center; margin-bottom: 20px; font-size: 18px;">
                <?php echo $success_message; ?>
            </div>
        <?php endif; ?>

        <?php if ($error_message): ?>
            <div style="color: red; text-align: center; margin-bottom: 20px; font-size: 18px;">
                <?php echo $error_message; ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <label>Имя:</label>
            <input type="text" name="user_name" placeholder="Введите имя" 
                   value="<?php echo htmlspecialchars($_POST['user_name'] ?? ''); ?>" required>
            
            <label>Email:</label>
            <input type="email" name="user_email" placeholder="Введите Email"
                   value="<?php echo htmlspecialchars($_POST['user_email'] ?? ''); ?>">
            
            <div class="soob">
                <label>Сообщение:</label>
                <input type="text" name="message" placeholder="Введите ваше сообщение..." 
                       value="<?php echo htmlspecialchars($_POST['message'] ?? ''); ?>" required>
            </div>

            <div class="btn_banner1">
                <button type="submit" name="submit_review">Отправить</button>
            </div>
        </form>
    </div>

    <!-- футер -->
    <div class="container">
        <footer>
            <div class="foot_nav_menu">
                <div class="foot_logo">
                    <div class="foot_logo_img">
                        <a href="index.php"><img src="assets/img/icon/logo.png" alt=""></a>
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
                        <a href="admin_zakaz.php">Админ-панель</a>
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