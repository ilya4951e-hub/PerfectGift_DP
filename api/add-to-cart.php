<?php
// api/add-to-cart.php
session_start();
require_once '../config/database.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Необходимо войти в аккаунт']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);
$product_id = $data['product_id'] ?? 0;
$quantity = $data['quantity'] ?? 1;

if (!$product_id) {
    echo json_encode(['success' => false, 'message' => 'Не указан товар']);
    exit;
}

// Проверяем, существует ли товар
$stmt = $pdo->prepare("SELECT id FROM products WHERE id = ?");
$stmt->execute([$product_id]);
if (!$stmt->fetch()) {
    echo json_encode(['success' => false, 'message' => 'Товар не найден']);
    exit;
}

// Добавляем в корзину
$stmt = $pdo->prepare("INSERT INTO cart (user_id, product_id, quantity) VALUES (?, ?, ?) 
                       ON DUPLICATE KEY UPDATE quantity = quantity + ?");
$success = $stmt->execute([$_SESSION['user_id'], $product_id, $quantity, $quantity]);

if ($success) {
    echo json_encode(['success' => true, 'message' => 'Товар добавлен в корзину']);
} else {
    echo json_encode(['success' => false, 'message' => 'Ошибка при добавлении']);
}
?>