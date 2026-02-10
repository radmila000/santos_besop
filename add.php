<?php
require_once 'config.php';
requireAdmin(); 

$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $price = trim($_POST['price'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $description = trim($_POST['description'] ?? '');

  
    if (empty($name) || empty($price) || empty($category)) {
        $message = 'Пожалуйста, заполните все обязательные поля';
        $messageType = 'error';
    } elseif (!is_numeric($price) || $price <= 0) {
        $message = 'Цена должна быть положительным числом';
        $messageType = 'error';
    } else {
        try {
            $pdo = getDBConnection();

        
            $imagePath = '';
            if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                $uploadDir = 'assets/img/products/';
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0777, true);
                }

                $fileExtension = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
                $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

                if (in_array(strtolower($fileExtension), $allowedExtensions)) {
                    $fileName = uniqid() . '_' . time() . '.' . $fileExtension;
                    $targetPath = $uploadDir . $fileName;

                    if (move_uploaded_file($_FILES['image']['tmp_name'], $targetPath)) {
                        $imagePath = $targetPath;
                    }
                }
            }

           
            $sql = "INSERT INTO products (name, price, category, description, image) 
                    VALUES (:name, :price, :category, :description, :image)";

            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(':name', $name, PDO::PARAM_STR);
            $stmt->bindParam(':price', $price, PDO::PARAM_STR);
            $stmt->bindParam(':category', $category, PDO::PARAM_STR);
            $stmt->bindParam(':description', $description, PDO::PARAM_STR);
            $stmt->bindParam(':image', $imagePath, PDO::PARAM_STR);

            if ($stmt->execute()) {
                $message = 'Товар успешно добавлен!';
                $messageType = 'success';
         
                $_POST = [];
            } else {
                $message = 'Ошибка при добавлении товара';
                $messageType = 'error';
            }
        } catch (PDOException $e) {
            $message = 'Ошибка базы данных: ' . $e->getMessage();
            $messageType = 'error';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Добавление товара</title>
    <link rel="stylesheet" href="assets/css/add.css">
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
        }

        .message.error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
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
                    <?php else: ?>
                        <p>Администратор</p>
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
                    height: 1650px;
                    background-color: #212020;
                    display: flex;
                    flex-direction: column;
                }

                @media screen and (max-width:768px) {
                    .menu {
                        width: 100px;
                        height: 1505px;
                    }
                }

                @media screen and (max-width:375px) {
                    .menu {
                        width: 88px;
                        height: 722px;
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
                    width: 271px;
                    height: 52px;
                    margin-top: 49px;
                    display: flex;
                    align-items: center;
                    background-color: #000000;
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
            <!-- вход -->
            <div class="vhod container">
                <div class="zag">
                    <h2>Добавление товара</h2>
                </div>

                <?php if ($message): ?>
                    <div class="message <?php echo $messageType; ?>">
                        <?php echo htmlspecialchars($message); ?>
                    </div>
                <?php endif; ?>

                <form method="POST" enctype="multipart/form-data">
                    <label>Название:</label>
                    <input type="text" name="name" placeholder="Введите название"
                        value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>" required>

                    <label>Цена:</label>
                    <input type="number" name="price" step="0.01" min="0" placeholder="Введите цену"
                        value="<?php echo htmlspecialchars($_POST['price'] ?? ''); ?>" required>

                    <label>Категория:</label>
                    <input type="text" name="category" placeholder="Введите категорию"
                        value="<?php echo htmlspecialchars($_POST['category'] ?? ''); ?>" required>

                    <label>Описание</label>
                    <textarea name="description" placeholder="Введите описание"><?php echo htmlspecialchars($_POST['description'] ?? ''); ?></textarea>

                    <div class="form-group">
                        <label for="image">Фото товара:</label>
                        <input type="file" name="image" accept="image/*">
                    </div>

                    <div class="btn_banner1">
                        <button type="submit" class="btn-primary">Добавить товар</button>
                        <a href="admin_tovars.php" class="btn-link">
                            <button type="button" class="btn-secondary">Отмена</button>
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>

</html>