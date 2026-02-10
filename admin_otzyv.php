<?php
require_once 'config.php';

if (!isLoggedIn() || !isAdmin()) {
    header("Location: avtoriz.php");
    exit;
}

$pdo = getDBConnection();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['approve_review'])) {
        $reviewId = (int)$_POST['review_id'];
        $stmt = $pdo->prepare("UPDATE reviews SET status = 'approved' WHERE id = ?");
        $stmt->execute([$reviewId]);
        $_SESSION['success_message'] = "Отзыв одобрен";
    } elseif (isset($_POST['reject_review'])) {
        $reviewId = (int)$_POST['review_id'];
        $stmt = $pdo->prepare("UPDATE reviews SET status = 'rejected' WHERE id = ?");
        $stmt->execute([$reviewId]);
        $_SESSION['success_message'] = "Отзыв отклонен";
    }
    
    header("Location: admin_otzyv.php");
    exit;
}

$statusFilter = $_GET['status'] ?? 'all';

$sql = "SELECT * FROM reviews WHERE 1=1";
$params = [];

if ($statusFilter === 'approved') {
    $sql .= " AND status = 'approved'";
} elseif ($statusFilter === 'rejected') {
    $sql .= " AND status = 'rejected'";
} elseif ($statusFilter === 'pending') {
    $sql .= " AND status = 'pending'";
}

$sql .= " ORDER BY created_at DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$reviews = $stmt->fetchAll();

$statsStmt = $pdo->query("
    SELECT status, COUNT(*) as count 
    FROM reviews 
    GROUP BY status
");
$statusStats = $statsStmt->fetchAll(PDO::FETCH_KEY_PAIR);
?>

<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Управление отзывами - Сантос</title>
    <link rel="stylesheet" href="assets/css/admin_otzyv.css">
    <link rel="shortcut icon" href="assets/img/icon/favicon.png" type="image/x-icon">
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
                    <p>Заказы</p>
                </a>
            </div>
            <div class="otz">
                <a href="admin_otzyv.php">
                    <p>Отзывы</p>
                </a>
            </div>
        </div>

        <div class="container">
            <div class="zag">
                <h1>Управление отзывами</h1>
            </div>

            <!-- Сообщения об успехе -->
            <?php if (isset($_SESSION['success_message'])): ?>
                <div style="color: green; text-align: center; margin-bottom: 20px; font-size: 18px;">
                    <?php echo $_SESSION['success_message']; unset($_SESSION['success_message']); ?>
                </div>
            <?php endif; ?>

            <div class="zakaz_pravo">
                <div class="status-filters">
                    <a href="?status=all" class="<?php echo $statusFilter === 'all' ? 'active' : ''; ?>">
                        Все (<?php echo array_sum($statusStats); ?>)
                    </a>
                    <a href="?status=pending" class="<?php echo $statusFilter === 'pending' ? 'active' : ''; ?>">
                        Ожидают (<?php echo $statusStats['pending'] ?? 0; ?>)
                    </a>
                    <a href="?status=approved" class="<?php echo $statusFilter === 'approved' ? 'active' : ''; ?>">
                        Одобренные (<?php echo $statusStats['approved'] ?? 0; ?>)
                    </a>
                    <a href="?status=rejected" class="<?php echo $statusFilter === 'rejected' ? 'active' : ''; ?>">
                        Отклоненные (<?php echo $statusStats['rejected'] ?? 0; ?>)
                    </a>
                </div>

                <?php if (empty($reviews)): ?>
                    <div style="text-align: center; color: #666; padding: 40px;">
                        <h3 style="color: #000;">Отзывы не найдены</h3>
                        <p style="color: #000;">Нет отзывов по выбранному фильтру</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($reviews as $review): ?>
                        <div class="one_zakaz">
                            <div class="levo">
                                <h2>Отзыв #<?php echo $review['id']; ?></h2>
                                <h3>От: <?php echo htmlspecialchars($review['user_name']); ?></h3>
                                <?php if (!empty($review['user_email'])): ?>
                                    <h4>Email: <?php echo htmlspecialchars($review['user_email']); ?></h4>
                                <?php endif; ?>
                                <label>Отзыв:</label>
                                <input type="text" 
                                       value="<?php echo htmlspecialchars($review['message']); ?>" 
                                       readonly
                                       style="color: #000; background: #fff; cursor: default;">
                                <p style="color: #666; font-size: 14px; margin-top: 5px;">
                                    <?php echo date('d.m.Y H:i', strtotime($review['created_at'])); ?>
                                    | Статус: 
                                    <span style="color: 
                                        <?php 
                                            if ($review['status'] === 'approved') echo 'green';
                                            elseif ($review['status'] === 'rejected') echo 'red';
                                            else echo 'orange';
                                        ?>
                                    ;">
                                        <?php 
                                            if ($review['status'] === 'approved') echo 'Одобрен';
                                            elseif ($review['status'] === 'rejected') echo 'Отклонен';
                                            else echo 'На модерации';
                                        ?>
                                    </span>
                                </p>
                            </div>

                            <div class="pravo">
                                <?php if ($review['status'] !== 'approved'): ?>
                                    <form method="POST" style="display: inline;">
                                        <input type="hidden" name="review_id" value="<?php echo $review['id']; ?>">
                                        <input type="submit" name="approve_review" value="Принять">
                                    </form>
                                <?php endif; ?>
                                
                                <?php if ($review['status'] !== 'rejected'): ?>
                                    <div class="otkl">
                                        <form method="POST" style="display: inline;">
                                            <input type="hidden" name="review_id" value="<?php echo $review['id']; ?>">
                                            <input type="submit" name="reject_review" value="Отклонить">
                                        </form>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                    <?php endforeach; ?>
                <?php endif; ?>

            
                
            </div>
        </div>
    </div>
    
</body>
</html>