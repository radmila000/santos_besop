<?php
require_once 'config.php';

if (session_status() === PHP_SESSION_NONE) {
    header('Location: index.php');
    exit;
}

startSession();

if (isset($_SESSION['user_id'])) {
    error_log("User logout: User ID " . $_SESSION['user_id'] . 
              ", IP: " . ($_SERVER['REMOTE_ADDR'] ?? 'unknown') . 
              ", Time: " . date('Y-m-d H:i:s'));
}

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
    
    setcookie(session_name(), '', time() - 3600, '/');
}

session_destroy();

unset($_SESSION);

header('Location: index.php?message=logged_out&' . mt_rand());
exit;
?>