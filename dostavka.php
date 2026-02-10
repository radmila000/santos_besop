<?php require_once 'config.php'; ?>
<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Сантос</title>
    <link rel="stylesheet" href="assets/css/dostavka.css">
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

            <div class="dostavka ">
                <div class="zag">
                    <h2>ДОСТАВКА</h2>
                </div>
                <div class="first">
                    <img src="assets/img/icon/dostavka.png" alt="">
                    <div class="sprava">
                        <p>доставка в течении </p>
                        <span>40-60 минут</span>
                        <div class="heart">
                            <div class="text">
                                <p>каждый заказ собираем</p>
                                <p>и доставляем с любовью ;3</p>
                            </div>
                            <img src="assets/img/icon/heart.png" alt="">

                        </div>
                    </div>

                </div>
                <div class="zag my-120">
                    <h2>САМОВЫВОЗ</h2>
                    <p>Мы находимся:</p>
                </div>
                <div class="second my-120">
                    <div class="adress">
                        <h5>г. Казань ул. Космонавтов 44</h5>
                        <p>График работы:
                            Пн-пт: 9:00-21:00
                            Сб-вск: 10:00-20:00</p>
                    </div>
                    <img src="assets/img/icon/map.png" alt="">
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