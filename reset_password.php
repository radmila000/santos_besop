<?php
require_once 'config.php';

$error = '';
$success = false;
$token = $_GET['token'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['token'] ?? '';
    $password = $_POST['password'] ?? '';
    $password_confirm = $_POST['password_confirm'] ?? '';
    
    if (empty($token)) {
        $error = 'Неверная ссылка';
    } elseif ($password !== $password_confirm) {
        $error = 'Пароли не совпадают';
    } elseif (strlen($password) < 8) {
        $error = 'Пароль должен быть не менее 8 символов';
    } elseif (!preg_match('/[A-Z]/', $password) || 
               !preg_match('/[a-z]/', $password) || 
               !preg_match('/[0-9]/', $password)) {
        $error = 'Пароль должен содержать заглавные и строчные буквы и цифры';
    } else {
        $pdo = getDBConnection();
        
        // Проверяем токен и срок
        $stmt = $pdo->prepare("SELECT id FROM users WHERE reset_token = :token AND reset_expires > NOW()");
        $stmt->bindParam(':token', $token, PDO::PARAM_STR);
        $stmt->execute();
        
        if ($user = $stmt->fetch()) {
            // Меняем пароль
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            
            $stmt = $pdo->prepare("UPDATE users SET password = :password, reset_token = NULL, reset_expires = NULL WHERE id = :id");
            $stmt->bindParam(':password', $hashedPassword, PDO::PARAM_STR);
            $stmt->bindParam(':id', $user['id'], PDO::PARAM_INT);
            
            if ($stmt->execute()) {
                $success = true;
            } else {
                $error = 'Ошибка при смене пароля';
            }
        } else {
            $error = 'Ссылка устарела или недействительна';
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Новый пароль</title>
    <style>
        .container { max-width: 400px; margin: 100px auto; padding: 20px; border: 1px solid #ddd; border-radius: 5px; }
        .alert { padding: 10px; margin: 10px 0; border-radius: 5px; }
        .alert-success { background: #d4edda; color: #155724; }
        .alert-danger { background: #f8d7da; color: #721c24; }
    </style>
</head>
<body>
    <div class="container">
        <?php if ($success): ?>
            <div class="alert alert-success">
                <h3>✅ Пароль изменен!</h3>
                <p><a href="avtoriz.php">Войти с новым паролем</a></p>
            </div>
        <?php else: ?>
            <h2>Новый пароль</h2>
            
            <?php if ($error): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            
            <form method="POST">
                <input type="hidden" name="token" value="<?= htmlspecialchars($token) ?>">
                
                <label>Новый пароль (мин. 8 символов, буквы+цифры):</label>
                <input type="password" name="password" required minlength="8" style="width: 100%; padding: 8px; margin: 5px 0;">
                
                <label>Повторите пароль:</label>
                <input type="password" name="password_confirm" required minlength="8" style="width: 100%; padding: 8px; margin: 5px 0;">
                
                <button type="submit" style="width: 100%; padding: 10px; margin-top: 10px;">Изменить пароль</button>
            </form>
        <?php endif; ?>
    </div>
</body>
</html>