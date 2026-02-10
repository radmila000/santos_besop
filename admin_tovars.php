<?php
require_once 'config.php';
requireAdmin(); 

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

$successMessage = '';
$errorMessage = '';
if (isset($_GET['success']) && $_GET['success'] === 'deleted') {
    $successMessage = 'Товар успешно удален!';
}
if (isset($_GET['error'])) {
    $errorMessages = [
        'invalid_id' => 'Неверный ID товара',
        'delete_failed' => 'Ошибка при удалении товара',
        'database_error' => 'Ошибка базы данных'
    ];
    $errorMessage = $errorMessages[$_GET['error']] ?? 'Произошла ошибка';
}
?>
<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Сантос - Админ панель</title>
    <link rel="stylesheet" href="assets/css/admin_tovers.css">
    <link rel="shortcut icon" href="assets/img/icon/favicon.png" type="image/x-icon">
    <script src="main.js"></script>
    <style>
        .delete-modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
        }

        .delete-modal.active {
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .delete-modal-content {
            background-color: white;
            padding: 30px;
            border-radius: 10px;
            max-width: 400px;
            width: 90%;
            text-align: center;
        }

        .delete-modal-content h3 {
            margin-bottom: 20px;
            color: #333;
        }

        .delete-modal-content p {
            margin-bottom: 30px;
            color: #666;
        }

        .delete-modal-buttons {
            display: flex;
            gap: 10px;
            justify-content: center;
        }

        .delete-modal-buttons button {
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }

        .delete-btn-confirm {
            background-color: #dc3545;
            color: white;
        }

        .delete-btn-cancel {
            background-color: #6c757d;
            color: white;
        }

        .delete-btn-confirm:hover {
            background-color: #c82333;
        }

        .delete-btn-cancel:hover {
            background-color: #5a6268;
        }

        .card .btn {
            display: flex;
            gap: 10px;
            align-items: center;
        }

        .card .btn img {
            cursor: pointer;
        }

        .card{
            width: 360px;
        }

        .card-image {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: 5px;
        }

        .card-image img{
            width: 100%;
        }

        .no-products {
            text-align: center;
            padding: 40px;
            color: #666;
        }
    </style>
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
                    <p>Заказы </p>
                </a>
            </div>
            <div class="otz">
                <a href="admin_otzyv.php">
                    <p>Отзывы</p>
                </a>
            </div>
            <style>
                .zakaz_menu {
                    color: white;
                    margin-top: 20px;
                    margin-left: 27px;
                    width: 271px;
                    height: 52px;
                    margin-left: 0;
                }

                .otz {
                    width: 271px;
                    height: 52px;
                    padding: 18px;
                    display: flex;
                    flex-direction: column;
                    gap: 14px;
                    margin-top: 10px;

                }

                .zakaz_menu p {
                    margin-left: 27px;
                    margin-top: 15px;
                }

                .otz p {
                    color: rgb(255, 255, 255);
                }

                .menu {
                    width: 271px;
                    background-color: #212020;
                    display: flex;
                    flex-direction: column;
                }

                @media screen and (max-width:768px) {
                    .menu {
                        width: 100px;
                    }
                }

                @media screen and (max-width:375px) {
                    .menu {
                        width: 88px;
                    }
                }

                .name {
                    display: flex;
                    align-items: center;
                }

                .name img {
                    width: 79px;
                    margin-left: 25px;
                    margin-right: 24px;
                    margin-top: 48px;
                }

                @media screen and (max-width:768px) {
                    .name img {
                        width: 42px;
                        margin-top: 10px;
                        margin-left: 10px;
                    }
                }

                @media screen and (max-width:375px) {
                    .name img {
                        width: 29px;
                    }
                }

                .fio p {
                    font-size: 15px;
                    width: 79px;
                    margin-top: 58px;
                }

                @media screen and (max-width:768px) {
                    .fio p {
                        position: absolute;
                        top: 20px;
                        left: 10px;
                        font-size: 13px;
                    }
                }

                .info img {
                    width: 21px;
                    margin-top: 58px;
                }

                @media screen and (max-width:768px) {
                    .info img {
                        width: 20px;
                        margin-top: 10px;
                        margin-left: -15px;
                    }
                }

                @media screen and (max-width:375px) {
                    .info img {
                        width: 16px;
                        position: absolute;
                        left: 70px;
                        top: 10px;
                    }
                }

                .tovars {
                    margin-top: 50px;
                    background-color: #000;
                    display: flex;
                    align-items: center;
                    width: 271px;
                    height: 52px;
                    margin-bottom: -10px;
                }

                .zakaz_menu {
                    width: 271px;
                    height: 52px;

                    display: flex;
                    align-items: center;
                }

                @media screen and (max-width:768px) {
                    .tovars {
                        margin-top: 85px;
                        width: 100px;
                    }
                }

                @media screen and (max-width:375px) {
                    .tovars {
                        margin-top: 85px;
                        width: 88px;
                    }
                }

                .tovars p {
                    margin-left: 27px;
                }


                @media screen and (max-width:768px) {
                    .tovars p {
                        margin-left: 20px;
                    }
                }

                .otz p {
                    margin-left: 8px;
                }

                @media screen and (max-width:768px) {
                    .tovars p {
                        margin-left: 17px;
                    }

                    .otz p {
                        margin-left: 17px;
                    }
                }

                @media screen and (max-width:375px) {
                    .tovars p {
                        margin-left: 17px;
                    }

                    .otz p {
                        margin-left: 17px;
                    }
                }
            </style>
        </div>
        <div class="container">
            <div class="zag">
                <h1>Товары</h1>
            </div>

            <?php if ($successMessage): ?>
                <div class="message success" style="padding: 15px; margin: 20px 0; border-radius: 5px; background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; text-align: center;">
                    <?php echo htmlspecialchars($successMessage); ?>
                </div>
            <?php endif; ?>

            <?php if ($errorMessage): ?>
                <div class="message error" style="padding: 15px; margin: 20px 0; border-radius: 5px; background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; text-align: center;">
                    <?php echo htmlspecialchars($errorMessage); ?>
                </div>
            <?php endif; ?>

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

                <form method="GET" class="search-form" id="searchForm" style="display: flex; width: 100%;">
                    <?php if ($category): ?>
                        <input type="hidden" name="category" value="<?php echo htmlspecialchars($category); ?>">
                    <?php endif; ?>
                    <div class="search" style="flex: 1;">
                        <input type="text" name="search" placeholder="Поиск..."
                            value="<?php echo htmlspecialchars($search); ?>" id="searchInput">
                        <div class="lupa" id="searchButton" style="cursor: pointer;">
                            <img src="assets/img/icon/lupa.png" alt="Поиск">
                        </div>
                    </div>
                </form>
            </div>

            <div class="add">
                <a href="add.php"><input type="submit" value="Добавить товар"></a>
                <input type="button" value="Редактировать категории" onclick="openCategoriesModal()">
            </div>
            <style>
                .add input[type="button"] {
                    position: relative;
                    right: 70px;
                }

                .add input[type="submit"] {
                    position: relative;
                    right: 100px;
                }
            </style>
            <!-- ТОВАРЫ -->
            <div class="container">
                <?php if (empty($products)): ?>
                    <div class="no-products">
                        <h3>Товары не найдены</h3>
                        <p>Добавьте первый товар, используя кнопку "Добавить товар"</p>
                    </div>
                <?php else: ?>
                    <div class="cards">
                        <?php foreach ($products as $product): ?>
                            <div class="card">
                                <a href="productPage.php?id=<?php echo $product['id']; ?>">
                                    <?php if ($product['image']): ?>
                                        <img src="<?php echo htmlspecialchars($product['image']); ?>"
                                            alt="<?php echo htmlspecialchars($product['name']); ?>"
                                            class="card-image">
                                    <?php else: ?>
                                        <img src="assets/img/cards/card1.png"
                                            alt="<?php echo htmlspecialchars($product['name']); ?>"
                                            class="card-image">
                                    <?php endif; ?>
                                    <h3><?php echo htmlspecialchars($product['name']); ?></h3>
                                    <p><?php echo htmlspecialchars($product['category']); ?></p>
                                    <?php if ($product['description']): ?>
                                        <p><?php echo htmlspecialchars(mb_substr($product['description'], 0, 100)); ?><?php echo mb_strlen($product['description']) > 100 ? '...' : ''; ?></p>
                                    <?php endif; ?>
                                    <div class="price">
                                        <p><?php echo number_format($product['price'], 2, '.', ' '); ?> ₽</p>
                                    </div>
                                </a>
                                <div class="btn">
                                    <a href="update.php?id=<?php echo $product['id']; ?>">
                                        <input type="submit" value="Редактировать">
                                    </a>
                                    <img src="assets/img/icon/del_white.png" alt="Удалить"
                                        onclick="openDeleteModal(<?php echo $product['id']; ?>, '<?php echo htmlspecialchars(addslashes($product['name'])); ?>')"
                                        style="cursor: pointer;">
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Модальное окно для удаления -->
    <div class="delete-modal" id="deleteModal">
        <div class="delete-modal-content">
            <h3>Подтверждение удаления</h3>
            <p>Вы уверены, что хотите удалить товар "<span id="productName"></span>"?</p>
            <style>
                .delete-modal-content span {
                    color: #000;
                }
            </style>
            <p style="color: #dc3545; font-size: 14px;">Это действие нельзя отменить!</p>
            <div class="delete-modal-buttons">
                <form method="POST" action="delete.php" id="deleteForm" style="display: inline;">
                    <input type="hidden" name="id" id="deleteProductId">
                    <button type="submit" class="delete-btn-confirm">Удалить</button>
                </form>
                <button type="button" class="delete-btn-cancel" onclick="closeDeleteModal()">Отмена</button>
            </div>
        </div>
    </div>

    <!-- Модальное окно для редактирования категорий -->
    <div class="delete-modal" id="categoriesModal">
        <div class="delete-modal-content" style="max-width: 600px;">
            <h3>Редактирование категорий</h3>
            <div id="categoriesList" style="max-height: 400px; overflow-y: auto; margin: 20px 0;">
                <p>Загрузка...</p>
            </div>
            <div style="margin-top: 20px; padding-top: 20px; border-top: 1px solid #ddd;">
                <h4 style="margin-bottom: 10px;">Добавить новую категорию</h4>
                <div style="display: flex; gap: 10px;">
                    <input type="text" id="newCategoryInput" placeholder="Название категории"
                        style="flex: 1; padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
                    <button onclick="addCategory()" style="padding: 10px 20px;  background-image: linear-gradient(to right, #452C1C, #723A15); color: white; border: none; border-radius: 5px; cursor: pointer;">
                        Добавить
                    </button>
                </div>
            </div>
            <div style="margin-top: 20px; text-align: center;">
                <button type="button" class="delete-btn-cancel" onclick="closeCategoriesModal()">Закрыть</button>
            </div>
        </div>
    </div>

    <style>
        .delete-btn-cancel {
            width: 100%;
            max-width: 100px;
            height:46px;
            background-color: #ffffff !important;
            border: 1px solid #6c6c6c !important;
            border-radius: 10px;
            font-size: 15px;
            cursor: pointer;
            color: #000000 !important;
            box-sizing: border-box;
            margin-bottom: 20px;
        }

        .category-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px;
            margin: 8px 0;
            background-color: #f8f9fa;
            border-radius: 5px;
            border: 1px solid #dee2e6;
        }

        .category-item:hover {
            background-color: #e9ecef;
        }

        .category-name {
            font-weight: 500;
            color: #333;
        }

        .category-count {
            color: #6c757d;
            font-size: 14px;
            margin-left: 10px;
        }

        .category-delete {
            background-color: #dc3545;
            color: white;
            border: none;
            border-radius: 50%;
            width: 30px;
            height: 30px;
            cursor: pointer;
            font-size: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: background-color 0.3s;
        }

        .category-delete:hover {
            background-color: #c82333;
        }

        .message-category {
            padding: 10px;
            margin: 10px 0;
            border-radius: 5px;
            text-align: center;
        }

        .message-category.success {
            background-color: #d4edda;
            color: #155724;
        }

        .message-category.error {
            background-color: #f8d7da;
            color: #721c24;
        }
    </style>

    <script>
        function openDeleteModal(id, name) {
            document.getElementById('deleteProductId').value = id;
            document.getElementById('productName').textContent = name;
            document.getElementById('deleteModal').classList.add('active');
        }

        function closeDeleteModal() {
            document.getElementById('deleteModal').classList.remove('active');
        }

        document.getElementById('deleteModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeDeleteModal();
            }
        });

        const searchInput = document.getElementById('searchInput');
        if (searchInput) {
            searchInput.addEventListener('keypress', function(e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    document.getElementById('searchForm').submit();
                }
            });
        }

        const searchButton = document.getElementById('searchButton');
        if (searchButton) {
            searchButton.addEventListener('click', function(e) {
                e.preventDefault();
                document.getElementById('searchForm').submit();
            });
        }

        function openCategoriesModal() {
            document.getElementById('categoriesModal').classList.add('active');
            loadCategories();
        }

        function closeCategoriesModal() {
            document.getElementById('categoriesModal').classList.remove('active');
        }

        function loadCategories() {
            const categoriesList = document.getElementById('categoriesList');
            categoriesList.innerHTML = '<p>Загрузка...</p>';

            fetch('categories.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: 'action=get_categories'
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        if (data.categories.length === 0) {
                            categoriesList.innerHTML = '<p style="text-align: center; color: #666;">Категории не найдены</p>';
                        } else {
                            categoriesList.innerHTML = data.categories.map(cat => `
                            <div class="category-item">
                                <div>
                                    <span class="category-name">${escapeHtml(cat.category)}</span>
                                    <span class="category-count">(${cat.count} товар${getPlural(cat.count)})</span>
                                </div>
                                <button class="category-delete" onclick="deleteCategory('${escapeHtml(cat.category)}')" title="Удалить категорию">✖</button>
                            </div>
                        `).join('');
                        }
                    } else {
                        categoriesList.innerHTML = '<p style="color: red;">Ошибка загрузки категорий</p>';
                    }
                })
                .catch(error => {
                    categoriesList.innerHTML = '<p style="color: red;">Ошибка: ' + error + '</p>';
                });
        }

        function addCategory() {
            const input = document.getElementById('newCategoryInput');
            const categoryName = input.value.trim();

            if (!categoryName) {
                alert('Введите название категории');
                return;
            }

            const formData = new URLSearchParams();
            formData.append('action', 'add_category');
            formData.append('category', categoryName);

            fetch('categories.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        input.value = '';
                        showCategoryMessage(data.message, 'success');
                        loadCategories();
                    } else {
                        showCategoryMessage(data.message, 'error');
                    }
                })
                .catch(error => {
                    showCategoryMessage('Ошибка: ' + error, 'error');
                });
        }

        function deleteCategory(categoryName) {
            if (!confirm(`Вы уверены, что хотите удалить категорию "${categoryName}"?\n\nВсе товары этой категории также будут удалены!`)) {
                return;
            }

            const formData = new URLSearchParams();
            formData.append('action', 'delete_category');
            formData.append('category', categoryName);

            fetch('categories.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showCategoryMessage(data.message, 'success');
                        loadCategories();
                        setTimeout(() => {
                            window.location.reload();
                        }, 1000);
                    } else {
                        showCategoryMessage(data.message, 'error');
                    }
                })
                .catch(error => {
                    showCategoryMessage('Ошибка: ' + error, 'error');
                });
        }

        function showCategoryMessage(message, type) {
            const categoriesList = document.getElementById('categoriesList');
            const messageDiv = document.createElement('div');
            messageDiv.className = 'message-category ' + type;
            messageDiv.textContent = message;
            categoriesList.insertBefore(messageDiv, categoriesList.firstChild);

            setTimeout(() => {
                messageDiv.remove();
            }, 3000);
        }

        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }

        function getPlural(count) {
            if (count % 10 === 1 && count % 100 !== 11) return '';
            if (count % 10 >= 2 && count % 10 <= 4 && (count % 100 < 10 || count % 100 >= 20)) return 'а';
            return 'ов';
        }

        document.getElementById('categoriesModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeCategoriesModal();
            }
        });

        document.getElementById('newCategoryInput')?.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                addCategory();
            }
        });
    </script>
</body>

</html>