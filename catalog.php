<?php
require_once 'config.php';
require_once 'cart_functions.php';

$pdo = getDBConnection(); 

if (isset($_POST['add_to_cart'])) {
    $productId = $_POST['product_id'];
    addToCart($productId);
    header("Location: " . $_SERVER['PHP_SELF'] . "?" . $_SERVER['QUERY_STRING']);
    exit;
}
?>



<?php
require_once 'config.php';

$pdo = getDBConnection();
$search = trim($_GET['search'] ?? '');
$category = trim($_GET['category'] ?? '');

$sql = "SELECT * FROM products WHERE 1=1";
$params = [];

if (!empty($search)) {
    $sql .= " AND (name LIKE :search1 OR description LIKE :search2)";
    $searchParam = "%$search%";
    $params[':search1'] = $searchParam;
    $params[':search2'] = $searchParam;
}

if (!empty($category) && $category !== 'Все') {
    $sql .= " AND category = :category";
    $params[':category'] = $category;
}

$sql .= " ORDER BY created_at DESC";

$stmt = $pdo->prepare($sql);

$stmt->execute($params);
$products = $stmt->fetchAll();

$categoriesStmt = $pdo->query("SELECT DISTINCT category FROM products ORDER BY category");
$categories = $categoriesStmt->fetchAll(PDO::FETCH_COLUMN);
?>
<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Каталог - Сантос</title>
    <link rel="stylesheet" href="assets/css/catalog.css">
    <link rel="shortcut icon" href="assets/img/icon/favicon.png" type="image/x-icon">
    <script src="main.js"></script>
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

            <!-- catalog -->
            <div class="zag my-120">
                <h2>ПОПУЛЯРНЫЕ ТОВАРЫ</h2>
            </div>
            <div class="filters">
                <div class="dropdown">
                    <button class="dropdown-btn"><?php echo htmlspecialchars($category ?: 'Все'); ?></button>
                    <div class="dropdown-content">
                        <a href="?category=Все&search=<?php echo urlencode($search); ?>">Все</a>
                        <?php foreach ($categories as $cat): ?>
                            <a href="?category=<?php echo urlencode($cat); ?>&search=<?php echo urlencode($search); ?>">
                                <?php echo htmlspecialchars($cat); ?>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>

                <form method="GET" class="search-form" style="display: flex; width: 100%;">
                    <?php if ($category): ?>
                        <input type="hidden" name="category" value="<?php echo htmlspecialchars($category); ?>">
                    <?php endif; ?>
                    <div class="search" style="flex: 1;">
                        <input type="text" name="search" placeholder="Поиск..."
                            value="<?php echo htmlspecialchars($search); ?>">
                        <div class="lupa" onclick="this.closest('form').submit();" style="cursor: pointer;">
                            <img src="assets/img/icon/lupa.png" alt="Поиск">
                        </div>
                    </div>
                </form>
            </div>

            <!-- ПОПУЛЯРНЫЕ ТОВАРЫ -->
            <div class="container">
                <?php if (empty($products)): ?>
                    <div style="text-align: center; padding: 40px; color: #666;">
                        <h3>Товары не найдены</h3>
                        <p>Попробуйте изменить параметры поиска или фильтра</p>
                    </div>
                <?php else: ?>
                    <div class="cards">
                        <?php foreach ($products as $product): ?>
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
                                        <p><?php echo htmlspecialchars(mb_substr($product['description'], 0, 100)); ?><?php echo mb_strlen($product['description']) > 100 ? '...' : ''; ?></p>
                                    <?php endif; ?>
                                    <div class="price">
                                        <p><?php echo number_format($product['price'], 2, '.', ' '); ?> ₽</p>
                                    </div>
                                    <div class="btn">
                                        <form method="POST" style="margin: 0;">
                                            <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                                            <input type="submit" name="add_to_cart" value="В корзину">
                                        </form>
                                    </div>
                                </div>
                            </a>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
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

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            
            const searchInput = document.querySelector('.search input[name="search"]');
            if (searchInput) {
                searchInput.addEventListener('keypress', function(e) {
                    if (e.key === 'Enter') {
                        e.preventDefault();
                        this.closest('form').submit();
                    }
                });
            }

            const lupaIcon = document.querySelector('.lupa');
            if (lupaIcon) {
                lupaIcon.addEventListener('click', function(e) {
                    e.preventDefault();
                    this.closest('form').submit();
                });
            }
        });
    </script>
</body>

</html>