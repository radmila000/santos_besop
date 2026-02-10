<?php
require_once 'config.php';
$errorCode = $_GET['code'] ?? '404';
$errorMessages = [
    '403' => 'Доступ запрещен',
    '404' => 'Страница не найдена',
    '500' => 'Внутренняя ошибка сервера'
];
$errorTitle = $errorMessages[$errorCode] ?? 'Ошибка';
$errorText = [
    '403' => 'У вас нет доступа к этой странице. Пожалуйста, войдите как администратор.',
    '404' => 'Запрашиваемая страница не существует.',
    '500' => 'Произошла внутренняя ошибка сервера. Попробуйте позже.'
];
$errorDescription = $errorText[$errorCode] ?? 'Произошла ошибка.';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($errorTitle); ?> - Сантос</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="shortcut icon" href="assets/img/icon/favicon.png" type="image/x-icon">
    <style>
        .error-container {
            min-height: 70vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 50px 20px;
        }
        .error-content {
            text-align: center;
            max-width: 600px;
            background-color: rgba(255, 255, 255, 0.05);
            padding: 60px 40px;
            border-radius: 20px;
            border: 2px solid rgba(255, 255, 255, 0.1);
        }
        .error-code {
            font-size: 120px;
            font-weight: bold;
            color: #FFC59E;
            margin-bottom: 20px;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
        }
        .error-title {
            font-size: 36px;
            color: white;
            margin-bottom: 20px;
        }
        .error-description {
            font-size: 18px;
            color: #ccc;
            margin-bottom: 40px;
            line-height: 1.6;
        }
        .error-buttons {
            display: flex;
            gap: 20px;
            justify-content: center;
            flex-wrap: wrap;
        }
        .error-btn {
            padding: 15px 40px;
            background-image: linear-gradient(to right, #452C1C, #723A15);
            color: #FFC59E;
            text-decoration: none;
            border-radius: 10px;
            font-size: 18px;
            transition: all 0.3s;
            border: none;
            cursor: pointer;
        }
        .error-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
        }
        .error-btn-secondary {
            background: rgba(255, 255, 255, 0.1);
            color: white;
            border: 1px solid rgba(255, 255, 255, 0.3);
        }
        .error-btn-secondary:hover {
            background: rgba(255, 255, 255, 0.2);
        }
    </style>
</head>
<body>
    <div class="content">
        <div class="container">
            <header>
                <div class="nav_menu">
                    <div class="logo">
                        <div class="logo_img">
                            <a href="index.php"><img src="assets/img/icon/logo.png" alt=""></a>
                        </div>
                        <div class="prof_korz">
                            <?php if (isLoggedIn()): ?>
                                <a href="profile.php"><img src="assets/img/icon/profile.png" alt=""></a>
                            <?php else: ?>
                                <a href="avtoriz.php"><img src="assets/img/icon/profile.png" alt=""></a>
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
                </div>
            </header>
        </div>
    </div>

    <div class="error-container">
        <div class="error-content">
            <div class="error-code"><?php echo htmlspecialchars($errorCode); ?></div>
            <h1 class="error-title"><?php echo htmlspecialchars($errorTitle); ?></h1>
            <p class="error-description"><?php echo htmlspecialchars($errorDescription); ?></p>
            <div class="error-buttons">
                <a href="index.php" class="error-btn">На главную</a>
                <a href="catalog.php" class="error-btn error-btn-secondary">В каталог</a>
                <?php if (!isLoggedIn()): ?>
                    <a href="avtoriz.php" class="error-btn error-btn-secondary">Войти</a>
                <?php endif; ?>
            </div>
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
                            <a href="profile.php"><img src="assets/img/icon/profile.png" alt=""></a>
                        <?php else: ?>
                            <a href="avtoriz.php"><img src="assets/img/icon/profile.png" alt=""></a>
                        <?php endif; ?>
                        <a href="cart.php"><img src="assets/img/icon/korzina.png" alt=""></a>
                    </div>
                </div>
                <nav>
                    <a href="index.php">Главная</a>
                    <a href="catalog.php">Меню</a>
                    <a href="dostavka.php">Доставка</a>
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







