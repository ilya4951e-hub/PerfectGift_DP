<?php
// admin/admin.php
session_start();
require_once '../config/database.php';
require_once '../includes/functions.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../login.php');
    exit;
}

$page_title = 'Админ-панель - PerfectGift';
$action = $_GET['action'] ?? 'dashboard';
$message = '';
$error = '';

// Добавление товара
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'add_product') {
    $name = trim($_POST['name']);
    $category = trim($_POST['category']);
    $price = floatval($_POST['price']);
    $rating = intval($_POST['rating']);
    $image = trim($_POST['image']);
    $description = trim($_POST['description']);
    
    if ($name && $category && $price) {
        $stmt = $pdo->prepare("INSERT INTO products (name, category, price, rating, image, description) VALUES (?, ?, ?, ?, ?, ?)");
        if ($stmt->execute([$name, $category, $price, $rating, $image, $description])) {
            $message = 'Товар успешно добавлен';
        } else {
            $error = 'Ошибка при добавлении товара';
        }
    } else {
        $error = 'Заполните все обязательные поля';
    }
}

// Редактирование товара
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'edit_product') {
    $id = intval($_POST['id']);
    $name = trim($_POST['name']);
    $category = trim($_POST['category']);
    $price = floatval($_POST['price']);
    $rating = intval($_POST['rating']);
    $image = trim($_POST['image']);
    $description = trim($_POST['description']);
    
    $stmt = $pdo->prepare("UPDATE products SET name=?, category=?, price=?, rating=?, image=?, description=? WHERE id=?");
    if ($stmt->execute([$name, $category, $price, $rating, $image, $description, $id])) {
        $message = 'Товар обновлен';
    } else {
        $error = 'Ошибка при обновлении';
    }
}

// Удаление товара
if ($action === 'delete_product' && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $stmt = $pdo->prepare("DELETE FROM products WHERE id=?");
    if ($stmt->execute([$id])) {
        $message = 'Товар удален';
    } else {
        $error = 'Ошибка при удалении';
    }
    header('Location: admin.php?action=products');
    exit;
}

// Обновление статуса заказа
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'update_order') {
    $order_id = intval($_POST['order_id']);
    $status = $_POST['status'];
    $stmt = $pdo->prepare("UPDATE orders SET status=? WHERE id=?");
    $stmt->execute([$status, $order_id]);
    $message = 'Статус заказа обновлен';
}

// Получение данных
$total_users = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$total_orders = $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
$total_products = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
$total_revenue = $pdo->query("SELECT SUM(total) FROM orders WHERE status != 'cancelled'")->fetchColumn();

$products_list = $pdo->query("SELECT * FROM products ORDER BY id DESC")->fetchAll();
$orders_list = $pdo->query("SELECT o.*, u.name as user_name FROM orders o LEFT JOIN users u ON o.user_id = u.id ORDER BY o.created_at DESC")->fetchAll();
$users_list = $pdo->query("SELECT id, name, email, role, registered_at FROM users ORDER BY id DESC")->fetchAll();
?>

<!DOCTYPE html>
<html lang="ru">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title><?= htmlspecialchars($page_title) ?></title><link rel="stylesheet" href="assets/css/style.css"><style>
.admin-container{max-width:1400px;margin:0 auto;padding:20px;}
.admin-sidebar{background:#2c3e50;color:white;width:250px;position:fixed;height:100vh;padding:20px;}
.admin-content{margin-left:270px;padding:20px;}
.admin-sidebar a{display:block;color:white;text-decoration:none;padding:10px;margin:5px 0;border-radius:5px;}
.admin-sidebar a:hover,.admin-sidebar a.active{background:#667eea;}
.stats-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:20px;margin-bottom:30px;}
.stat-card{background:white;padding:20px;border-radius:10px;box-shadow:0 2px 10px rgba(0,0,0,0.1);text-align:center;}
.stat-number{font-size:36px;font-weight:bold;color:#667eea;}
.data-table{width:100%;background:white;border-collapse:collapse;border-radius:10px;overflow:hidden;box-shadow:0 2px 10px rgba(0,0,0,0.1);}
.data-table th,.data-table td{padding:12px;text-align:left;border-bottom:1px solid #ddd;}
.data-table th{background:#667eea;color:white;}
.btn-small{padding:5px 10px;font-size:12px;margin:2px;display:inline-block;background:#f0f0f0;border-radius:5px;text-decoration:none;color:#333;}
.form-add{background:white;padding:20px;border-radius:10px;margin-bottom:30px;}
.form-row{display:grid;grid-template-columns:repeat(auto-fill,minmax(250px,1fr));gap:15px;}
.status-badge{padding:3px 8px;border-radius:20px;font-size:12px;}
.status-processing{background:#FF9800;color:white;}
.status-shipped{background:#2196F3;color:white;}
.status-delivered{background:#4CAF50;color:white;}
.status-cancelled{background:#f44336;color:white;}
</style></head>
<body>
<div class="admin-sidebar"><h3>PerfectGift Admin</h3><hr style="margin:15px 0;border-color:#555;">
<a href="?action=dashboard" class="<?= $action=='dashboard'?'active':'' ?>">📊 Главная</a>
<a href="?action=products" class="<?= $action=='products'?'active':'' ?>">📦 Товары</a>
<a href="?action=add_product" class="<?= $action=='add_product'?'active':'' ?>">➕ Добавить товар</a>
<a href="?action=orders" class="<?= $action=='orders'?'active':'' ?>">📋 Заказы</a>
<a href="?action=users" class="<?= $action=='users'?'active':'' ?>">👥 Пользователи</a>
<hr style="margin:15px 0;border-color:#555;"><a href="../index.php">🏠 На сайт</a><a href="../logout.php">🚪 Выход</a></div>
<div class="admin-content"><h1><?= htmlspecialchars($page_title) ?></h1>
<?php if($message): ?><div style="background:#d4edda;color:#155724;padding:10px;border-radius:5px;margin-bottom:20px;"><?= htmlspecialchars($message) ?></div><?php endif; ?>
<?php if($error): ?><div style="background:#f8d7da;color:#721c24;padding:10px;border-radius:5px;margin-bottom:20px;"><?= htmlspecialchars($error) ?></div><?php endif; ?>

<?php if($action=='dashboard'): ?>
<div class="stats-grid"><div class="stat-card"><div class="stat-number"><?= $total_users ?></div><div>Пользователей</div></div><div class="stat-card"><div class="stat-number"><?= $total_orders ?></div><div>Заказов</div></div><div class="stat-card"><div class="stat-number"><?= $total_products ?></div><div>Товаров</div></div><div class="stat-card"><div class="stat-number"><?= number_format($total_revenue??0,0,'',' ') ?> ₽</div><div>Выручка</div></div></div>
<?php elseif($action=='products'): ?>
<h2>Список товаров</h2><table class="data-table"><thead><tr><th>ID</th><th>Название</th><th>Категория</th><th>Цена</th><th>Рейтинг</th><th>Действия</th></tr></thead><tbody>
<?php foreach($products_list as $product): ?><tr><td><?= $product['id'] ?></td><td><?= htmlspecialchars($product['name']) ?></td><td><?= htmlspecialchars($product['category']) ?></td><td><?= number_format($product['price'],0,'',' ') ?> ₽</td><td><?= $product['rating'] ?>★</td><td><a href="?action=edit_product&id=<?= $product['id'] ?>" class="btn-small">✏️</a> <a href="?action=delete_product&id=<?= $product['id'] ?>" class="btn-small" onclick="return confirm('Удалить?')">🗑️</a></td></tr><?php endforeach; ?>
</tbody></table>
<?php elseif($action=='add_product'): ?>
<h2>Добавить товар</h2><form method="POST" class="form-add"><div class="form-row"><div class="form-group"><label>Название *</label><input type="text" name="name" required></div><div class="form-group"><label>Категория *</label><input type="text" name="category" required></div><div class="form-group"><label>Цена *</label><input type="number" name="price" step="0.01" required></div><div class="form-group"><label>Рейтинг</label><input type="number" name="rating" value="5" min="1" max="5"></div><div class="form-group"><label>Изображение</label><input type="text" name="image" placeholder="assets/images/product.jpg"></div></div><div class="form-group"><label>Описание</label><textarea name="description" rows="3"></textarea></div><button type="submit" class="btn">Добавить</button></form>
<?php elseif($action=='edit_product' && isset($_GET['id'])):
$id=intval($_GET['id']);$stmt=$pdo->prepare("SELECT * FROM products WHERE id=?");$stmt->execute([$id]);$product=$stmt->fetch(); if($product): ?>
<h2>Редактировать товар</h2><form method="POST" class="form-add"><input type="hidden" name="id" value="<?= $product['id'] ?>"><div class="form-row"><div class="form-group"><label>Название *</label><input type="text" name="name" value="<?= htmlspecialchars($product['name']) ?>" required></div><div class="form-group"><label>Категория *</label><input type="text" name="category" value="<?= htmlspecialchars($product['category']) ?>" required></div><div class="form-group"><label>Цена *</label><input type="number" name="price" step="0.01" value="<?= $product['price'] ?>" required></div><div class="form-group"><label>Рейтинг</label><input type="number" name="rating" value="<?= $product['rating'] ?>" min="1" max="5"></div><div class="form-group"><label>Изображение</label><input type="text" name="image" value="<?= htmlspecialchars($product['image']) ?>"></div></div><div class="form-group"><label>Описание</label><textarea name="description" rows="3"><?= htmlspecialchars($product['description']) ?></textarea></div><button type="submit" class="btn">Сохранить</button></form>
<?php endif; ?>
<?php elseif($action=='orders'): ?>
<h2>Список заказов</h2><table class="data-table"><thead><tr><th>ID</th><th>Заказ</th><th>Пользователь</th><th>Сумма</th><th>Статус</th><th>Дата</th><th>Действия</th></tr></thead><tbody>
<?php foreach($orders_list as $order): ?><tr><td><?= $order['id'] ?></td><td><?= htmlspecialchars($order['order_number']) ?></td><td><?= htmlspecialchars($order['user_name']??'Гость') ?></td><td><?= number_format($order['total'],0,'',' ') ?> ₽</td><td><span class="status-badge status-<?= $order['status'] ?>"><?= $order['status'] ?></span></td><td><?= date('d.m.Y',strtotime($order['created_at'])) ?></td><td><form method="POST" style="display:inline;"><input type="hidden" name="order_id" value="<?= $order['id'] ?>"><select name="status" onchange="this.form.submit()"><option value="processing" <?= $order['status']=='processing'?'selected':'' ?>>В обработке</option><option value="shipped" <?= $order['status']=='shipped'?'selected':'' ?>>Отправлен</option><option value="delivered" <?= $order['status']=='delivered'?'selected':'' ?>>Доставлен</option><option value="cancelled" <?= $order['status']=='cancelled'?'selected':'' ?>>Отменен</option></select></form></td></tr><?php endforeach; ?>
</tbody></table>
<?php elseif($action=='users'): ?>
<h2>Список пользователей</h2><table class="data-table"><thead><tr><th>ID</th><th>Имя</th><th>Email</th><th>Роль</th><th>Дата регистрации</th></tr></thead><tbody>
<?php foreach($users_list as $user): ?><tr><td><?= $user['id'] ?></td><td><?= htmlspecialchars($user['name']) ?></td><td><?= htmlspecialchars($user['email']) ?></td><td><?= $user['role'] ?></td><td><?= date('d.m.Y',strtotime($user['registered_at'])) ?></td></tr><?php endforeach; ?>
</tbody></table>
<?php endif; ?>
</div></body></html>