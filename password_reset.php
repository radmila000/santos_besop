<?php
require_once 'config.php';

$error = '';
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    
    if (empty($email)) {
        $error = 'Введите email';
    } else {
        $pdo = getDBConnection();
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = :email");
        $stmt->bindParam(':email', $email, PDO::PARAM_STR);
        $stmt->execute();
        
        if ($user = $stmt->fetch()) {
            // Генерируем токен (32 байта → 64 hex символа)
            $token = bin2hex(random_bytes(32));
            $expires = date('Y-m-d H:i:s', time() + 3600); // 1 час
            
            // Сохраняем
            $stmt = $pdo->prepare("UPDATE users SET reset_token = :token, reset_expires = :expires WHERE id = :id");
            $stmt->bindParam(':token', $token, PDO::PARAM_STR);
            $stmt->bindParam(':expires', $expires, PDO::PARAM_STR);
            $stmt->bindParam(':id', $user['id'], PDO::PARAM_INT);
            $stmt->execute();
            
            // Ссылка
            $resetLink = (isset($_SERVER['HTTPS']) ? "https://" : "http://") . 
                        $_SERVER['HTTP_HOST'] . "/reset_password.php?token=" . $token;
            
            // В РЕАЛЬНОСТИ ОТПРАВИТЬ EMAIL, а не показывать!
            $message = "Ссылка для сброса: <a href='$resetLink'>$resetLink</a> (действует 1 час)";
            
        } else {
            // Всегда одинаковый ответ (защита от утечки)
            $message = "Если email существует, ссылка будет отправлена";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Восстановление пароля</title>
    <style>
        .container { max-width: 400px; margin: 100px auto; padding: 20px; border: 1px solid #ddd; border-radius: 5px; }
        .alert { padding: 10px; margin: 10px 0; border-radius: 5px; }
        .alert-success { background: #d4edda; color: #155724; }
        .alert-danger { background: #f8d7da; color: #721c24; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Восстановление пароля</h2>
        
        <?php if ($message): ?>
            <div class="alert alert-success"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>
        
        <?php if ($error): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        
        <form method="POST">
            <label>Введите ваш email:</label>
            <input type="email" name="email" required style="width: 100%; padding: 8px; margin: 5px 0;">
            <button type="submit" style="width: 100%; padding: 10px; margin-top: 10px;">Отправить ссылку</button>
        </form>
        
        <p style="text-align: center; margin-top: 15px;">
            <a href="avtoriz.php">← Назад ко входу</a>
        </p>
    </div>
</body>
</html>