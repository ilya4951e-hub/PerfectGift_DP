<?php
// includes/functions.php

function getProducts($pdo, $category = null, $limit = null, $search = null, $sort = 'default') {
    $sql = "SELECT * FROM products WHERE 1=1";
    $params = [];
    
    if ($category && $category !== 'all') {
        $sql .= " AND category = ?";
        $params[] = $category;
    }
    
    if ($search) {
        $sql .= " AND (name LIKE ? OR category LIKE ?)";
        $params[] = "%$search%";
        $params[] = "%$search%";
    }
    
    switch($sort) {
        case 'price_asc':
            $sql .= " ORDER BY price ASC";
            break;
        case 'price_desc':
            $sql .= " ORDER BY price DESC";
            break;
        case 'rating':
            $sql .= " ORDER BY rating DESC";
            break;
        default:
            $sql .= " ORDER BY id DESC";
    }
    
    // ИСПРАВЛЕНО: проверка на null и преобразование в int
    if ($limit !== null && $limit > 0) {
        $sql .= " LIMIT " . intval($limit);
    }
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

function getProductById($pdo, $id) {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch();
}

function addToCart($pdo, $userId, $productId, $quantity = 1) {
    $stmt = $pdo->prepare("INSERT INTO cart (user_id, product_id, quantity) VALUES (?, ?, ?) 
                           ON DUPLICATE KEY UPDATE quantity = quantity + ?");
    return $stmt->execute([$userId, $productId, $quantity, $quantity]);
}

function removeFromCart($pdo, $userId, $productId) {
    $stmt = $pdo->prepare("DELETE FROM cart WHERE user_id = ? AND product_id = ?");
    return $stmt->execute([$userId, $productId]);
}

function getCartItems($pdo, $userId) {
    $stmt = $pdo->prepare("SELECT c.*, p.name, p.price, p.image, p.category 
                           FROM cart c 
                           JOIN products p ON c.product_id = p.id 
                           WHERE c.user_id = ?");
    $stmt->execute([$userId]);
    return $stmt->fetchAll();
}

function createOrder($pdo, $userId, $items, $total, $deliveryMethod, $deliveryAddress, $paymentMethod, $comment = '') {
    $orderNumber = 'PG' . time() . rand(100, 999);
    
    $pdo->beginTransaction();
    
    try {
        $stmt = $pdo->prepare("INSERT INTO orders (order_number, user_id, total, delivery_method, delivery_address, payment_method, comment, status) 
                               VALUES (?, ?, ?, ?, ?, ?, ?, 'processing')");
        $stmt->execute([$orderNumber, $userId, $total, $deliveryMethod, $deliveryAddress, $paymentMethod, $comment]);
        $orderId = $pdo->lastInsertId();
        
        foreach ($items as $item) {
            $stmt = $pdo->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
            $stmt->execute([$orderId, $item['product_id'], $item['quantity'], $item['price']]);
        }
        
        $stmt = $pdo->prepare("DELETE FROM cart WHERE user_id = ?");
        $stmt->execute([$userId]);
        
        $pdo->commit();
        return $orderNumber;
    } catch (Exception $e) {
        $pdo->rollBack();
        return false;
    }
}

function getUserOrders($pdo, $userId) {
    $stmt = $pdo->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
    $stmt->execute([$userId]);
    $orders = $stmt->fetchAll();
    
    foreach ($orders as &$order) {
        $stmt = $pdo->prepare("SELECT oi.*, p.name, p.image FROM order_items oi JOIN products p ON oi.product_id = p.id WHERE oi.order_id = ?");
        $stmt->execute([$order['id']]);
        $order['items'] = $stmt->fetchAll();
    }
    
    return $orders;
}

function getFavorites($pdo, $userId) {
    $stmt = $pdo->prepare("SELECT p.* FROM favorites f JOIN products p ON f.product_id = p.id WHERE f.user_id = ?");
    $stmt->execute([$userId]);
    return $stmt->fetchAll();
}

function addToFavorites($pdo, $userId, $productId) {
    $stmt = $pdo->prepare("INSERT IGNORE INTO favorites (user_id, product_id) VALUES (?, ?)");
    return $stmt->execute([$userId, $productId]);
}

function removeFromFavorites($pdo, $userId, $productId) {
    $stmt = $pdo->prepare("DELETE FROM favorites WHERE user_id = ? AND product_id = ?");
    return $stmt->execute([$userId, $productId]);
}

function getPromotions($pdo) {
    $stmt = $pdo->prepare("SELECT * FROM promotions WHERE is_active = 1 ORDER BY id DESC");
    $stmt->execute();
    return $stmt->fetchAll();
}
?>