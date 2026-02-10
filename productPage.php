<?php
require_once 'config.php';

$id = $_GET['id'] ?? 0;

if (!$id) {
    header('Location: admin_tovars.php');
    exit;
}

$pdo = getDBConnection();

$sql = "SELECT * FROM products WHERE id = :id";
$stmt = $pdo->prepare($sql);
$stmt->bindParam(':id', $id, PDO::PARAM_INT);
$stmt->execute();
$product = $stmt->fetch();

if (!$product) {
    header('Location: admin_tovars.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($product['name']); ?> - Сантос</title>
    <link rel="stylesheet" href="assets/css/productPage.css">
    <link rel="shortcut icon" href="assets/img/icon/favicon.png" type="image/x-icon">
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

            <div class="card my-120">
                <div class="left">
                    <?php if ($product['image']): ?>
                        <img src="<?php echo htmlspecialchars($product['image']); ?>" 
                             alt="<?php echo htmlspecialchars($product['name']); ?>">
                    <?php else: ?>
                        <img src="assets/img/cards/card1.png" 
                             alt="<?php echo htmlspecialchars($product['name']); ?>">
                    <?php endif; ?>
                </div>
                <div class="right">
                    <h3><?php echo htmlspecialchars($product['name']); ?></h3>
                    <p><strong>Категория:</strong> <?php echo htmlspecialchars($product['category']); ?></p>
                    <?php if ($product['description']): ?>
                        <div style="white-space: pre-line;">
                            <?php echo nl2br(htmlspecialchars($product['description'])); ?>
                        </div>
                    <?php endif; ?>
                    <div class="price">
                        <p><?php echo number_format($product['price'], 2, '.', ' '); ?> ₽</p>
                    </div>
                    <div class="btn">
                        <input type="submit" value="В корзину">
                    </div>
                    <?php if (isset($_GET['admin'])): ?>
                        <div class="btn" style="margin-top: 10px;">
                            <a href="update.php?id=<?php echo $product['id']; ?>" style="text-decoration: none;">
                                <input type="submit" value="Редактировать" style="background-color: #63584F;">
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- /* футер */ -->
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

