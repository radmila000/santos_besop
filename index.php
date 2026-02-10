<?php
require_once 'config.php';

$pdo = getDBConnection();
$sql = "SELECT * FROM products ORDER BY created_at DESC LIMIT 6";
$stmt = $pdo->prepare($sql);
$stmt->execute();
$popularProducts = $stmt->fetchAll();

$reviewsSql = "SELECT * FROM reviews WHERE status = 'approved' ORDER BY created_at DESC LIMIT 3";
$reviewsStmt = $pdo->prepare($reviewsSql);
$reviewsStmt->execute();
$approvedReviews = $reviewsStmt->fetchAll();
?>


<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Сантос</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="shortcut icon" href="assets/img/icon/favicon.png" type="image/x-icon">
    <script src="main.js"></script>
</head>

<body>
    <!-- slider -->
    <div class="slider-background">
        <div class="slides">
            <div class="slide active" style="background-image: url(./assets/img/banner1/b1.png)"></div>
            <div class="slide" style="background-image: url('./assets/img/banner1/b2.png')"></div>
            <div class="slide" style="background-image: url('./assets/img/banner1/b3.png')"></div>
        </div>

        <div class="content">
            <div class="container">
                <header>
                    <div class="nav_menu">
                        <div class="logo">
                            <div class="logo_img">
                                <img src="assets/img/icon/logo.png" alt="">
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
            </div>

            <!-- banner -->
            <div class="banner container">
                <h1>Сантос</h1>
                <h2>Бразильская страсть в каждой чашке</h2>
                <div class="btn_banner">
                    <div class="btn_banner1">
                        <a href="catalog.php"><button>Меню</button></a>
                    </div>
                    <div class="btn_banner2">
                        <button>Забрать промокод</button>
                    </div>
                </div>
            </div>

            <!-- Модальное окно -->
            <div class="modal-overlay" id="promoModal">
                <div class="modal">
                    <div class="modal-header">
                        <h3>Ваш промокод</h3>
                        <span class="modal-close" id="closeModal">&times;</span>
                    </div>
                    <div class="modal-body">
                        <div class="promo-code">SANTOS15</div>
                        <p>Используйте этот промокод при заказе для скидки 15%</p>
                    </div>
                    <div class="modal-footer">
                        <button class="copy-btn" id="copyPromo">Скопировать код</button>
                    </div>
                </div>
            </div>
            <div class="dots"></div>
        </div>
    </div>

    <!-- ПОПУЛЯРНЫЕ ТОВАРЫ -->
    <div class="container">
        <div class="zag my-120">
            <h2>ПОПУЛЯРНЫЕ ТОВАРЫ</h2>
        </div>
        <div class="cards">
            <?php if (empty($popularProducts)): ?>
                <div style="text-align: center; padding: 40px; color: #666; width: 100%;">
                    <h3>Товары скоро появятся</h3>
                    <p>Администратор еще не добавил товары</p>
                </div>
            <?php else: ?>
                <?php foreach ($popularProducts as $product): ?>
                    <a href="productPage.php?id=<?php echo $product['id']; ?>">
                        <div class="card">
                            <?php if ($product['image']): ?>
                                <img src="<?php echo htmlspecialchars($product['image']); ?>"
                                    alt="<?php echo htmlspecialchars($product['name']); ?>">
                            <?php else: ?>
                                <img src="assets/img/cards/card1.png"
                                    alt="<?php echo htmlspecialchars($product['name']); ?>">
                            <?php endif; ?>
                            <h3><?php echo htmlspecialchars($product['name']); ?></h3>
                            <?php if ($product['description']): ?>
                                <p><?php echo htmlspecialchars(mb_substr($product['description'], 0, 80)); ?><?php echo mb_strlen($product['description']) > 80 ? '...' : ''; ?></p>
                            <?php endif; ?>
                            <div class="price">
                                <p><?php echo number_format($product['price'], 2, '.', ' '); ?> ₽</p>
                            </div>
                        </div>
                    </a>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <div class="btn_cards">
            <a href="catalog.php"><button>Смотреть ещё</button></a>
        </div>


        <!-- НАША ИСТОРИЯ -->
        <div class="zag my-120">
            <h2>НАША ИСТОРИЯ</h2>
            <p>от бразильских плантаций до вашей чашки</p>
        </div>

        <div class="block_hist1">
            <img src="assets/img/history/hist1.png" alt="">
            <div class="text">
                <p><span>КОФЕЙНЯ «САНТОС» — </span></p><br><br>

                <p>это не просто место, где готовят кофе. Это кусочек Бразилии в сердце города. Название навеяно
                    портовым
                    городом <span>Сантус,</span> откуда лучшие сорта арабики начинают свой путь по всему миру.</p>
            </div>
        </div>

        <div class="block_hist2">

            <div class="text">
                <p><span>МЫ СОЗДАЛИ «САНТОС», ЧТОБЫ ДЕЛИТЬСЯ ЭТОЙ ЛЮБОВЬЮ С ВАМИ. </span></p><br><br>
                <p>Наш основатель, побывав на солнечных плантациях Минас-Жерайс, </p>
                <p> Он влюбился в <span>бразильский кофе</span> и его особую атмосферу — гостеприимства,
                    жизнерадостности.</p>

            </div> <img src="assets/img/history/hist2.png" alt="">
        </div>
    </div>
    <!-- ПОЧЕМУ МЫ ? -->
    <div class="zag my-120">
        <h2>ПОЧЕМУ МЫ <span>?</span></h2>
    </div>
    <div class="pochemu">
        <div class="pochemu-container">
            <div class="pochemu-column">
                <div class="feature-item">
                    <div class="feature-icon">
                        <img src="assets/img/pochemu/first.png" alt="">
                    </div>
                    <div class="feature-content">
                        <div class="feature-card">
                            <span class="accordion-header">
                                <h4>Высокое качество зерен</h4>
                                <img src="assets/img/icon/strelka_preim.png" alt="">
                            </span>
                            <div class="accordion-content">
                                <p>Мы тщательно отбираем арабику с высокогорных плантаций Эфиопии, Бразилии и Колумбии.
                                    Каждая партия проходит строгий контроль обжарки для раскрытия идеального баланса
                                    кислотности,
                                    сладости и тела.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="feature-item">
                    <div class="feature-icon">
                        <img src="assets/img/pochemu/second.png" alt="">
                    </div>
                    <div class="feature-content">
                        <div class="feature-card">
                            <span class="accordion-header">
                                <h4>Атмосфера уюта и вдохновения</h4>
                                <img src="assets/img/icon/strelka_preim.png" alt="">
                            </span>
                            <div class="accordion-content">
                                <p>Мы создали пространство, где хочется остаться надолго. Теплый свет, удобные кресла,
                                    приглушенная музыка и аромат свежесмолотого кофе — здесь вы можете поработать,
                                    пообщаться с друзьями или погрузиться в чтение любимой книги.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="pochemu-center">
                <img src="assets/img/pochemu/coffee.png" alt="Кофе" class="center-image">
            </div>

            <div class="pochemu-column">
                <div class="feature-item">
                    <div class="feature-icon">
                        <img src="assets/img/pochemu/third.png" alt="">
                    </div>
                    <div class="feature-content">
                        <div class="feature-card">
                            <span class="accordion-header">
                                <h4>Индивидуальный подход к каждому гостю</h4>
                                <img src="assets/img/icon/strelka_preim.png" alt="">
                            </span>
                            <div class="accordion-content">
                                <p>Для нас вы — не просто гость, а часть нашей кофейной семьи. Мы запомним, как вы
                                    любите
                                    свой капучино, и предложим новый сорт кофе, исходя из ваших предпочтений.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="feature-item">
                    <div class="feature-icon">
                        <img src="assets/img/pochemu/four.png" alt="">
                    </div>
                    <div class="feature-content">
                        <div class="feature-card">
                            <span class="accordion-header">
                                <h4>Профессиональная команда баристы</h4>
                                <img src="assets/img/icon/strelka_preim.png" alt="">
                            </span>
                            <div class="accordion-content">
                                <p>Наши баристы — не просто сотрудники, а настоящие энтузиасты своего дела. Они
                                    регулярно
                                    участвуют в конкурсах и знают всё о альтернативных способах заваривания.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ОТЗЫВЫ -->
    <div class="container">
        <div class="zag my-120">
            <h2>ОТЗЫВЫ</h2>
        </div>
        <div class="otzyvs">
            <?php if (empty($approvedReviews)): ?>
                <div class="otz">
                    <div class="kto">
                        
                        <h5>Эмилия Кларк</h5>
                    </div>
                    <p>Очень приятное место. Вкусно, аппетитно, уютно. Кабачковые вафли с Красной рыбой, авокадо и зеленью
                        просто огонь. Рекомендую!</p>
                </div>

                <div class="otz">
                    <div class="kto">
                        
                        <h5>Софи Тёрнер</h5>
                    </div>
                    <p>Отличное место для завтрака 🤗 кофе вкусный, вафли "сырные" бомбы , сырники очень нежные ))) порции
                        большие</p>
                </div>

                <div class="otz">
                    <div class="kto">
                       
                        <h5>Питер Динклэйдж</h5>
                    </div>
                    <p>Хорошая кофейня, был уже не раз, все в целом нравится. Атмосфера очень спокойная, никакой музыки, на
                        фоне стоит пение птиц. Еду обычно приносят оперативно, с эти м проблем не было.</p>
                </div>
            <?php else: ?>
                <?php foreach ($approvedReviews as $review): ?>
                    <div class="otz">
                        <div class="kto">
                           
                            <h5><?php echo htmlspecialchars($review['user_name']); ?></h5>
                        </div>
                        <p><?php echo htmlspecialchars($review['message']); ?></p>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
        <div class="btn_cards">
            <a href="otzyv.php"><button>Оставить отзыв</button></a>
        </div>



        <div class="scroll-to-top" id="scrollToTop">
            <img src="assets/img/icon/Arrow.png" alt="">
        </div>

        <!-- /* футер */ -->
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
    </div>
</body>

</html>