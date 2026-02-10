<?php
// Удаляем все буферы вывода
while (ob_get_level()) {
    ob_end_clean();
}

require_once 'config.php';

header('Content-Type: application/json; charset=utf-8');

$action = $_POST['action'] ?? '';

// Проверяем подключение к БД
$pdo = getDBConnection();
if (!$pdo) {
    echo json_encode([
        'success' => false, 
        'message' => 'Ошибка подключения к базе данных. Пожалуйста, попробуйте позже.'
    ]);
    exit;
}

if ($action === 'login') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        echo json_encode(['success' => false, 'message' => 'Заполните все поля']);
        exit;
    }

    try {
        $stmt = $pdo->prepare("SELECT id, email, name, phone, password, role FROM users WHERE email = :email");
        $stmt->bindParam(':email', $email, PDO::PARAM_STR);
        $stmt->execute();
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            updateLoginAttempts($email, true);

            startSession();
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_role'] = $user['role'];

            $redirect = $_POST['redirect'] ?? 'index.php';
            echo json_encode([
                'success' => true, 
                'message' => 'Успешный вход', 
                'redirect' => $redirect
            ]);
        } else {
            echo json_encode([
                'success' => false,
                'message' => 'Неверный email или пароль'
            ]);
        }
    } catch (PDOException $e) {
        error_log("Login error: " . $e->getMessage());
        echo json_encode([
            'success' => false, 
            'message' => 'Ошибка сервера. Пожалуйста, попробуйте позже.'
        ]);
    }
    exit;
}



require_once 'config.php';

header('Content-Type: application/json');

$action = $_POST['action'] ?? '';

if ($action === 'login') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    // 1. Проверяем, не заблокирован ли пользователь
    if (!canLogin($email)) {
        echo json_encode([
            'success' => false,
            'message' => 'Слишком много попыток входа. Попробуйте через 15 минут.'
        ]);
        exit;
    }

    if (empty($email) || empty($password)) {
        echo json_encode(['success' => false, 'message' => 'Заполните все поля']);
        exit;
    }

    $pdo = getDBConnection();
    $stmt = $pdo->prepare("SELECT id, email, name, phone, password, role FROM users WHERE email = :email");
    $stmt->bindParam(':email', $email, PDO::PARAM_STR);
    $stmt->execute();
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        updateLoginAttempts($email, true);

        startSession();
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_role'] = $user['role'];

        $redirect = $_POST['redirect'] ?? 'index.php';
        echo json_encode(['success' => true, 'message' => 'Успешный вход', 'redirect' => $redirect]);
    } else {
        // Неудачная попытка - увеличиваем счетчик
        updateLoginAttempts($email, false);

        // Проверяем, не пора ли заблокировать
        $attempts = $user ? $user['login_attempts'] + 1 : 1;

        if ($attempts >= 5) {
            echo json_encode([
                'success' => false,
                'message' => 'Слишком много неудачных попыток. Попробуйте позже или восстановите пароль.'
            ]);
        } else {
            echo json_encode([
                'success' => false,
                'message' => 'Неверный email или пароль. Осталось попыток: ' . (5 - $attempts)
            ]);
        }
    }
    exit;
}

if ($action === 'register') {
    $email = trim($_POST['email'] ?? '');
    $name = trim($_POST['name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';
    $passwordConfirm = $_POST['password_confirm'] ?? '';
    $passwordErrors = [];


    // 2. Заглавные буквы
    if (!preg_match('/[A-Z]/', $password)) {
        $passwordErrors[] = 'заглавные буквы (A-Z)';
    }

    // 3. Строчные буквы  
    if (!preg_match('/[a-z]/', $password)) {
        $passwordErrors[] = 'строчные буквы (a-z)';
    }

    // 4. Цифры
    if (!preg_match('/[0-9]/', $password)) {
        $passwordErrors[] = 'цифры (0-9)';
    }

    // 5. Спецсимволы (опционально, но рекомендуется)
    if (!preg_match('/[!@#$%^&*()\-_=+{};:,<.>]/', $password)) {
        $passwordErrors[] = 'спецсимволы (!@#$% и т.д.)';
    }


    
    if (empty($email) || empty($name) || empty($password)) {
        echo json_encode(['success' => false, 'message' => 'Заполните все обязательные поля']);
        exit;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['success' => false, 'message' => 'Неверный формат email']);
        exit;
    }

    if (strlen($password) < 6) {
        echo json_encode(['success' => false, 'message' => 'Пароль должен быть не менее 6 символов']);
        exit;
    }

    if ($password !== $passwordConfirm) {
        echo json_encode(['success' => false, 'message' => 'Пароли не совпадают']);
        exit;
    }

    $pdo = getDBConnection();

    $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE email = :email");
    $stmt->bindParam(':email', $email, PDO::PARAM_STR);
    $stmt->execute();

    if ($stmt->fetchColumn() > 0) {
        echo json_encode(['success' => false, 'message' => 'Пользователь с таким email уже существует']);
        exit;
    }

    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    $role = 'client';

    $stmt = $pdo->prepare("INSERT INTO users (email, name, phone, password, role) VALUES (:email, :name, :phone, :password, :role)");
    $stmt->bindParam(':email', $email, PDO::PARAM_STR);
    $stmt->bindParam(':name', $name, PDO::PARAM_STR);
    $stmt->bindParam(':phone', $phone, PDO::PARAM_STR);
    $stmt->bindParam(':password', $hashedPassword, PDO::PARAM_STR);
    $stmt->bindParam(':role', $role, PDO::PARAM_STR);

    if ($stmt->execute()) {
        $userId = $pdo->lastInsertId();
        startSession();
        $_SESSION['user_id'] = $userId;
        $_SESSION['user_email'] = $email;
        $_SESSION['user_name'] = $name;
        $_SESSION['user_role'] = $role;

        echo json_encode(['success' => true, 'message' => 'Регистрация успешна', 'redirect' => 'index.php']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Ошибка при регистрации']);
    }
    exit;
}

echo json_encode(['success' => false, 'message' => 'Неизвестное действие']);
