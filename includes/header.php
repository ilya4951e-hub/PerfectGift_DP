<?php
// includes/header.php
session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/functions.php';

// Получаем количество товаров в корзине
$cart_count = 0;
if (isset($_SESSION['user_id'])) {
    $stmt = $pdo->prepare("SELECT SUM(quantity) as total FROM cart WHERE user_id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $cart_count = $stmt->fetch()['total'] ?? 0;
}

$page_title = $page_title ?? 'PerfectGift - умный подбор подарков';
$page_description = $page_description ?? 'PerfectGift — умный сервис подбора подарков за 5 минут';
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?= htmlspecialchars($page_description) ?>">
    <title><?= htmlspecialchars($page_title) ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header>
        <div class="container header-content">
            <div class="logo"><a href="index.php">Perfect<span>Gift</span></a></div>
            <div class="nav">
                <a href="index.php">Главная</a>
                <a href="catalog.php">Каталог</a>
                <a href="test.php">Подбор подарка</a>
                <a href="promotions.php">Акции</a>
                <a href="about.php">О нас</a>
            </div>
            <div class="user-actions">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <a href="profile.php" class="login-btn">👤 <?= htmlspecialchars($_SESSION['user_name']) ?></a>
                    <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                        <a href="admin/admin.php">⚙️ Админка</a>
                    <?php endif; ?>
                    <a href="logout.php">Выйти</a>
                <?php else: ?>
                    <a href="login.php" class="login-btn">Войти</a>
                    <a href="register.php">Регистрация</a>
                <?php endif; ?>
                <a href="cart.php" class="cart-link">🛒<span class="cart-count"><?= $cart_count ?></span></a>
            </div>
        </div>
    </header>
    <main>

    <?php
// includes/header.php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/functions.php';

// Получаем количество товаров в корзине
$cart_count = 0;
if (isset($_SESSION['user_id'])) {
    $stmt = $pdo->prepare("SELECT SUM(quantity) as total FROM cart WHERE user_id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $cart_count = $stmt->fetch()['total'] ?? 0;
}

$page_title = $page_title ?? 'PerfectGift - умный подбор подарков';
$page_description = $page_description ?? 'PerfectGift — умный сервис подбора подарков за 5 минут';
?>
