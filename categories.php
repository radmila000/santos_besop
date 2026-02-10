<?php
require_once 'config.php';
requireAdmin(); 

header('Content-Type: application/json');

$action = $_POST['action'] ?? '';

if ($action === 'get_categories') {
   
    $pdo = getDBConnection();
 
    $sql = "SELECT name FROM categories ORDER BY name";
    $stmt = $pdo->query($sql);
    $categoriesFromTable = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    $sql = "SELECT category, COUNT(*) as count FROM products GROUP BY category";
    $stmt = $pdo->query($sql);
    $categoriesFromProducts = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    $categoriesMap = [];
    
    foreach ($categoriesFromProducts as $cat) {
        $categoriesMap[$cat['category']] = (int)$cat['count'];
    }
    
    foreach ($categoriesFromTable as $catName) {
        if (!isset($categoriesMap[$catName])) {
            $categoriesMap[$catName] = 0;
        }
    }
    
    $categories = [];
    foreach ($categoriesMap as $name => $count) {
        $categories[] = ['category' => $name, 'count' => $count];
    }
    
    usort($categories, function($a, $b) {
        return strcmp($a['category'], $b['category']);
    });
    
    echo json_encode(['success' => true, 'categories' => $categories]);
    exit;
}

if ($action === 'add_category') {
    $category = trim($_POST['category'] ?? '');
    
    if (empty($category)) {
        echo json_encode(['success' => false, 'message' => 'Название категории не может быть пустым']);
        exit;
    }
    
    $pdo = getDBConnection();
    
    $sql = "SELECT COUNT(*) FROM categories WHERE name = :category";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':category', $category, PDO::PARAM_STR);
    $stmt->execute();
    $existsInTable = $stmt->fetchColumn() > 0;
    
    $sql = "SELECT COUNT(*) FROM products WHERE category = :category";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':category', $category, PDO::PARAM_STR);
    $stmt->execute();
    $existsInProducts = $stmt->fetchColumn() > 0;
    
    if ($existsInTable || $existsInProducts) {
        echo json_encode(['success' => false, 'message' => 'Категория уже существует']);
        exit;
    }
    
    try {
        $sql = "INSERT INTO categories (name) VALUES (:category)";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':category', $category, PDO::PARAM_STR);
        
        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'message' => 'Категория успешно добавлена!']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Ошибка при добавлении категории']);
        }
    } catch (PDOException $e) {
        if ($e->getCode() == 23000) { 
            echo json_encode(['success' => false, 'message' => 'Категория уже существует']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Ошибка базы данных: ' . $e->getMessage()]);
        }
    }
    exit;
}

if ($action === 'delete_category') {
    $category = trim($_POST['category'] ?? '');
    
    if (empty($category)) {
        echo json_encode(['success' => false, 'message' => 'Категория не указана']);
        exit;
    }
    
    $pdo = getDBConnection();
    
    $sql = "SELECT COUNT(*) FROM products WHERE category = :category";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':category', $category, PDO::PARAM_STR);
    $stmt->execute();
    $productCount = $stmt->fetchColumn();
    
    if ($productCount > 0) {
        $sql = "DELETE FROM products WHERE category = :category";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':category', $category, PDO::PARAM_STR);
        
        if ($stmt->execute()) {
            $sql = "DELETE FROM categories WHERE name = :category";
            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(':category', $category, PDO::PARAM_STR);
            $stmt->execute();
            
            echo json_encode([
                'success' => true, 
                'message' => "Категория и все товары ($productCount шт.) успешно удалены"
            ]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Ошибка при удалении категории']);
        }
    } else {
        $sql = "DELETE FROM categories WHERE name = :category";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':category', $category, PDO::PARAM_STR);
        
        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'message' => 'Категория успешно удалена']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Ошибка при удалении категории']);
        }
    }
    exit;
}

echo json_encode(['success' => false, 'message' => 'Неизвестное действие']);
?>

