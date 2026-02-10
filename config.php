<?php
// Удаляем все буферы вывода
while (ob_get_level()) {
    ob_end_clean();
}

// Включение отладки (отключить на продакшене)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Настройки базы данных
define('DB_HOST', 'localhost');
define('DB_NAME', 'santos_db');
define('DB_USER', 'root');
define('DB_PASS', '');
define('ENVIRONMENT', 'development'); // development или production

// Настройки безопасности
define('CSRF_TOKEN_LIFETIME', 3600); // 1 час
define('SESSION_TIMEOUT', 1800); // 30 минут

// ==================== БАЗА ДАННЫХ ====================

function getDBConnection() {
    static $pdo = null;
    
    if ($pdo === null) {
        try {
            $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
                PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci"
            ];
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            error_log("Database connection error: " . $e->getMessage());
            return null;
        }
    }
    
    return $pdo;
}

// ==================== УПРАВЛЕНИЕ СЕССИЯМИ ====================

function startSession() {
    if (session_status() === PHP_SESSION_NONE) {

    $sessionParams = [
            'cookie_lifetime' => 0,
            'cookie_secure' => isset($_SERVER['HTTPS']),
            'cookie_httponly' => true,
            'cookie_samesite' => 'Strict',
            'use_strict_mode' => true,
            'use_only_cookies' => true,
            'use_trans_sid' => false,
            'sid_length' => 128,
            'sid_bits_per_character' => 6,
            'hash_function' => 'sha256',
            'gc_maxlifetime' => SESSION_TIMEOUT
        ];

        // Применяем настройки
        session_set_cookie_params([
            'lifetime' => $sessionParams['cookie_lifetime'],
            'path' => '/',
            'domain' => $_SERVER['HTTP_HOST'] ?? '',
            'secure' => $sessionParams['cookie_secure'],
            'httponly' => $sessionParams['cookie_httponly'],
            'samesite' => $sessionParams['cookie_samesite']
        ]);

        ini_set('session.use_strict_mode', $sessionParams['use_strict_mode']);
        ini_set('session.use_only_cookies', $sessionParams['use_only_cookies']);
        ini_set('session.use_trans_sid', $sessionParams['use_trans_sid']);
        ini_set('session.sid_length', $sessionParams['sid_length']);
        ini_set('session.sid_bits_per_character', $sessionParams['sid_bits_per_character']);
        ini_set('session.hash_function', $sessionParams['hash_function']);
        ini_set('session.gc_maxlifetime', $sessionParams['gc_maxlifetime']);

        @session_start();

        // Защита от сессионных атак
        protectSession();
    }
}

function protectSession() {
    // Проверяем таймаут сессии
    if (isset($_SESSION['LAST_ACTIVITY']) && 
        (time() - $_SESSION['LAST_ACTIVITY'] > SESSION_TIMEOUT)) {
        destroySession();
        header('Location: avtoriz.php?expired=1');
        exit;
    }
    
    // Проверяем фингерпринт браузера
    $currentFingerprint = calculateSessionFingerprint();
    if (isset($_SESSION['SESSION_FINGERPRINT']) && 
        $_SESSION['SESSION_FINGERPRINT'] !== $currentFingerprint) {
        destroySession();
        header('Location: avtoriz.php?security=1');
        exit;
    }
    
    // Обновляем время активности
    $_SESSION['LAST_ACTIVITY'] = time();
    
    // Устанавливаем фингерпринт если его нет
    if (!isset($_SESSION['SESSION_FINGERыPRINT'])) {
        $_SESSION['SESSION_FINGERPRINT'] = $currentFingerprint;
    }
}

function calculateSessionFingerprint() {
    $components = [
        $_SERVER['HTTP_USER_AGENT'] ?? '',
        $_SERVER['REMOTE_ADDR'] ?? '',
        $_SERVER['HTTP_ACCEPT_LANGUAGE'] ?? ''
    ];
    
    return hash('sha256', implode('|', $components));
}

function regenerateSessionId() {
    session_regenerate_id(true);
    $_SESSION['SESSION_FINGERPRINT'] = calculateSessionFingerprint();
}

function destroySession() {
    $_SESSION = [];
    
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params["path"],
            $params["domain"],
            $params["secure"],
            $params["httponly"]
        );
    }
    
    @session_destroy();
}

// ==================== CSRF ЗАЩИТА ====================

class CSRF {
    
    public static function generateToken($formName = 'default') {
        startSession();
        
        if (function_exists('random_bytes')) {
            $token = bin2hex(random_bytes(32));
        } elseif (function_exists('openssl_random_pseudo_bytes')) {
            $token = bin2hex(openssl_random_pseudo_bytes(32));
        } else {
            $token = md5(uniqid(mt_rand(), true) . session_id());
        }
        
        $_SESSION['csrf_tokens'][$formName] = [
            'token' => $token,
            'created_at' => time()
        ];
        
        self::cleanupOldTokens();
        
        return $token;
    }
    
    public static function validateToken($token, $formName = 'default') {
        startSession();
        
        if (empty($token) || empty($_SESSION['csrf_tokens'][$formName])) {
            return false;
        }
        
        $storedToken = $_SESSION['csrf_tokens'][$formName];
        
        if (!hash_equals($storedToken['token'], $token)) {
            return false;
        }
        
        if (time() - $storedToken['created_at'] > CSRF_TOKEN_LIFETIME) {
            unset($_SESSION['csrf_tokens'][$formName]);
            return false;
        }
        
        unset($_SESSION['csrf_tokens'][$formName]);
        
        return true;
    }
    
    private static function cleanupOldTokens() {
        if (empty($_SESSION['csrf_tokens'])) {
            return;
        }
        
        foreach ($_SESSION['csrf_tokens'] as $name => $data) {
            if (time() - $data['created_at'] > CSRF_TOKEN_LIFETIME) {
                unset($_SESSION['csrf_tokens'][$name]);
            }
        }
    }
    
    public static function getTokenField($formName = 'default') {
        $token = self::generateToken($formName);
        return '<input type="hidden" name="csrf_token" value="' . 
               htmlspecialchars($token, ENT_QUOTES, 'UTF-8') . '">';
    }
    
    public static function getTokenForJS($formName = 'default') {
        return self::generateToken($formName);
    }
    
    public static function checkPostRequest($formName = 'default') {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $token = $_POST['csrf_token'] ?? '';
            
            if (!self::validateToken($token, $formName)) {
                $logData = [
                    'ip' => $_SERVER['REMOTE_ADDR'] ?? 'unknown',
                    'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? 'unknown',
                    'url' => $_SERVER['REQUEST_URI'] ?? 'unknown',
                    'time' => date('Y-m-d H:i:s'),
                    'form_name' => $formName
                ];
                error_log('CSRF attack attempt: ' . json_encode($logData));
                
                if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && 
                    strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
                    header('Content-Type: application/json');
                    http_response_code(403);
                    echo json_encode([
                        'success' => false, 
                        'message' => 'Ошибка безопасности. Обновите страницу.'
                    ]);
                } else {
                    http_response_code(403);
                    echo '<h1>Ошибка безопасности</h1>';
                    echo '<p>CSRF токен недействителен или истек.</p>';
                    echo '<p><a href="javascript:history.back()">Вернуться назад</a></p>';
                }
                exit;
            }
        }
    }
}

// ==================== ФУНКЦИИ АУТЕНТИФИКАЦИИ ====================

function isLoggedIn() {
    startSession();
    return isset($_SESSION['user_id']) && isset($_SESSION['LAST_ACTIVITY']);
}

function getCurrentUser() {
    if (!isLoggedIn()) {
        return null;
    }

    try {
        $pdo = getDBConnection();
        if (!$pdo) return null;
        
        $stmt = $pdo->prepare("SELECT id, email, name, phone, role, created_at FROM users WHERE id = :id");
        $stmt->bindParam(':id', $_SESSION['user_id'], PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch();
    } catch (PDOException $e) {
        error_log("Error getting current user: " . $e->getMessage());
        return null;
    }
}

function hasRole($requiredRole) {
    $user = getCurrentUser();
    if (!$user) {
        return false;
    }

    if ($user['role'] === 'admin') {
        return true;
    }

    return $user['role'] === $requiredRole;
}

function isAdmin() {
    return hasRole('admin');
}

function requireLogin() {
    if (!isLoggedIn()) {
        $redirect = urlencode($_SERVER['REQUEST_URI'] ?? 'index.php');
        header('Location: avtoriz.php?redirect=' . $redirect);
        exit;
    }
}

function requireAdmin() {
    requireLogin();
    if (!isAdmin()) {
        http_response_code(403);
        include 'error.php';
        exit;
    }
}

// ==================== ДОПОЛНИТЕЛЬНЫЕ ФУНКЦИИ БЕЗОПАСНОСТИ ====================

/**
 * Всегда разрешаем вход (отключена проверка попыток)
 */
function canLogin($email) {
    return true; // Всегда разрешаем вход
}

/**
 * Обновляет счетчик попыток входа (упрощенная версия)
 */
function updateLoginAttempts($email, $success) {
    try {
        $pdo = getDBConnection();
        if (!$pdo) return;
        
        // Только сбрасываем счетчик при успешном входе
        if ($success) {
            $stmt = $pdo->prepare("UPDATE users SET login_attempts = 0, last_login_attempt = NULL WHERE email = :email");
            $stmt->bindParam(':email', $email, PDO::PARAM_STR);
            $stmt->execute();
        }
        // При неудачной попытке ничего не делаем
    } catch (PDOException $e) {
        error_log("Error updating login attempts: " . $e->getMessage());
    }
}

function logout() {
    startSession();
    
    if (isset($_SESSION['user_id'])) {
        error_log("User logout: ID " . $_SESSION['user_id'] . ", IP: " . ($_SERVER['REMOTE_ADDR'] ?? 'unknown'));
    }
    
    destroySession();
}

// ==================== ИНИЦИАЛИЗАЦИЯ ====================

// Начинаем сессию
startSession();

// Устанавливаем заголовки безопасности
header("X-Frame-Options: DENY");
header("X-Content-Type-Options: nosniff");
header("X-XSS-Protection: 1; mode=block");
header("Referrer-Policy: strict-origin-when-cross-origin");
?>