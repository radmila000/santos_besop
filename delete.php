<?php
require_once 'config.php';
requireAdmin(); 

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? 0;
    
    if (!$id) {
        header('Location: admin_tovars.php?error=invalid_id');
        exit;
    }
    
    try {
        $pdo = getDBConnection();
        
       
        $sql = "SELECT image FROM products WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        $product = $stmt->fetch();
        
        $sql = "DELETE FROM products WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        
        if ($stmt->execute()) {
            if ($product && $product['image'] && file_exists($product['image'])) {
                unlink($product['image']);
            }
            
            header('Location: admin_tovars.php?success=deleted');
            exit;
        } else {
            header('Location: admin_tovars.php?error=delete_failed');
            exit;
        }
    } catch (PDOException $e) {
        error_log("Ошибка удаления товара: " . $e->getMessage());
        header('Location: admin_tovars.php?error=database_error');
        exit;
    }
} else {
    header('Location: admin_tovars.php');
    exit;
}
?>

