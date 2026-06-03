<?php
// profile.php
session_start();
require_once 'includes/functions.php';
require_once 'includes/header.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'];
$user_email = $_SESSION['user_email'];

// Получение данных пользователя из БД
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

// Получение заказов пользователя
$orders = getUserOrders($pdo, $user_id);

// Получение избранного
$favorites = getFavorites($pdo, $user_id);

// Обновление профиля
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    $name = trim($_POST['name']);
    $phone = trim($_POST['phone']);
    $email = trim($_POST['email']);
    
    $stmt = $pdo->prepare("UPDATE users SET name=?, phone=?, email=? WHERE id=?");
    if ($stmt->execute([$name, $phone, $email, $user_id])) {
        $_SESSION['user_name'] = $name;
        $_SESSION['user_email'] = $email;
        header('Location: profile.php?success=1');
        exit;
    }
}

// Смена пароля
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['change_password'])) {
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];
    
    if ($new_password !== $confirm_password) {
        $error = 'Новые пароли не совпадают';
    } elseif (strlen($new_password) < 6) {
        $error = 'Пароль должен быть не менее 6 символов';
    } else {
        $stmt = $pdo->prepare("SELECT password FROM users WHERE id = ?");
        $stmt->execute([$user_id]);
        $user_data = $stmt->fetch();
        
        if (password_verify($current_password, $user_data['password'])) {
            $hashed = password_hash($new_password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("UPDATE users SET password=? WHERE id=?");
            if ($stmt->execute([$hashed, $user_id])) {
                $success = 'Пароль изменен';
            } else {
                $error = 'Ошибка при смене пароля';
            }
        } else {
            $error = 'Текущий пароль неверен';
        }
    }
}

// Добавление адреса
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_address'])) {
    $address = trim($_POST['address']);
    if ($address) {
        $addresses = json_decode($user['addresses'] ?? '[]', true);
        $addresses[] = ['address' => $address, 'is_default' => count($addresses) == 0];
        $stmt = $pdo->prepare("UPDATE users SET addresses=? WHERE id=?");
        $stmt->execute([json_encode($addresses, JSON_UNESCAPED_UNICODE), $user_id]);
        header('Location: profile.php?tab=addresses');
        exit;
    }
}

// Удаление адреса
if (isset($_GET['delete_address'])) {
    $index = intval($_GET['delete_address']);
    $addresses = json_decode($user['addresses'] ?? '[]', true);
    if (isset($addresses[$index])) {
        array_splice($addresses, $index, 1);
        $stmt = $pdo->prepare("UPDATE users SET addresses=? WHERE id=?");
        $stmt->execute([json_encode($addresses, JSON_UNESCAPED_UNICODE), $user_id]);
    }
    header('Location: profile.php?tab=addresses');
    exit;
}

// Установка основного адреса
if (isset($_GET['set_default'])) {
    $index = intval($_GET['set_default']);
    $addresses = json_decode($user['addresses'] ?? '[]', true);
    foreach ($addresses as $i => &$addr) {
        $addr['is_default'] = ($i == $index);
    }
    $stmt = $pdo->prepare("UPDATE users SET addresses=? WHERE id=?");
    $stmt->execute([json_encode($addresses, JSON_UNESCAPED_UNICODE), $user_id]);
    header('Location: profile.php?tab=addresses');
    exit;
}

$active_tab = $_GET['tab'] ?? 'orders';
$success = isset($_GET['success']) ? 'Профиль обновлен' : '';
?>

<section class="profile-page">
    <div class="profile-container">
        <div class="profile-header">
            <div class="profile-avatar"><?= mb_substr($user_name, 0, 1) ?></div>
            <div class="profile-info">
                <h1><?= htmlspecialchars($user_name) ?></h1>
                <p><?= htmlspecialchars($user_email) ?></p>
                <p class="member-since">На сайте с <?= date('d.m.Y', strtotime($user['registered_at'])) ?></p>
            </div>
        </div>

        <div class="profile-tabs">
            <a href="?tab=orders" class="profile-tab <?= $active_tab == 'orders' ? 'active' : '' ?>">📦 Мои заказы</a>
            <a href="?tab=favorites" class="profile-tab <?= $active_tab == 'favorites' ? 'active' : '' ?>">❤️ Избранное</a>
            <a href="?tab=settings" class="profile-tab <?= $active_tab == 'settings' ? 'active' : '' ?>">⚙️ Настройки</a>
            <a href="?tab=addresses" class="profile-tab <?= $active_tab == 'addresses' ? 'active' : '' ?>">📍 Адреса доставки</a>
            <a href="?tab=password" class="profile-tab <?= $active_tab == 'password' ? 'active' : '' ?>">🔒 Смена пароля</a>
        </div>

        <div class="profile-content">
            <?php if ($success): ?><div style="background:#d4edda;color:#155724;padding:10px;border-radius:5px;margin-bottom:20px;"><?= $success ?></div><?php endif; ?>
            <?php if (isset($error)): ?><div style="background:#f8d7da;color:#721c24;padding:10px;border-radius:5px;margin-bottom:20px;"><?= $error ?></div><?php endif; ?>

            <?php if ($active_tab == 'orders'): ?>
                <?php if (empty($orders)): ?>
                    <div class="empty-state"><div class="empty-icon">📦</div><h3>У вас пока нет заказов</h3><a href="catalog.php" class="btn">Перейти в каталог</a></div>
                <?php else: ?>
                    <div class="orders-list">
                        <?php foreach ($orders as $order): ?>
                        <div class="order-card">
                            <div class="order-header"><div><span class="order-number">Заказ №<?= htmlspecialchars($order['order_number']) ?></span><div class="order-date"><?= date('d.m.Y H:i', strtotime($order['created_at'])) ?></div></div><span class="order-status status-<?= $order['status'] ?>"><?= $order['status'] ?></span></div>
                            <div class="order-items"><?php foreach ($order['items'] as $item): ?><div class="order-item"><div class="order-item-image"><img src="<?= htmlspecialchars($item['image']) ?>" alt="" onerror="this.parentElement.innerHTML='🎁'"></div><div class="order-item-details"><div class="order-item-name"><?= htmlspecialchars($item['name']) ?></div><div class="order-item-price"><?= number_format($item['price'], 0, '', ' ') ?> ₽ x <?= $item['quantity'] ?></div></div></div><?php endforeach; ?></div>
                            <div class="order-total">Итого: <?= number_format($order['total'], 0, '', ' ') ?> ₽</div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

            <?php elseif ($active_tab == 'favorites'): ?>
                <?php if (empty($favorites)): ?>
                    <div class="empty-state"><div class="empty-icon">❤️</div><h3>Избранное пусто</h3><a href="catalog.php" class="btn">Перейти в каталог</a></div>
                <?php else: ?>
                    <div class="favorites-grid">
                        <?php foreach ($favorites as $item): ?>
                        <div class="product-card">
                            <a href="product.php?id=<?= $item['id'] ?>" class="product-image"><img src="<?= htmlspecialchars($item['image']) ?>" alt="" onerror="this.src='assets/images/placeholder.png'"></a>
                            <div class="product-info"><div class="product-category"><?= htmlspecialchars($item['category']) ?></div><div class="product-title"><a href="product.php?id=<?= $item['id'] ?>"><?= htmlspecialchars($item['name']) ?></a></div><div class="product-price"><?= number_format($item['price'], 0, '', ' ') ?> ₽</div><button class="add-to-cart" onclick="addToCart(<?= $item['id'] ?>)">В корзину</button></div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

            <?php elseif ($active_tab == 'settings'): ?>
                <form method="POST" class="settings-form">
                    <div class="form-row"><div class="form-group"><label>Имя</label><input type="text" name="name" value="<?= htmlspecialchars($user_name) ?>" required></div><div class="form-group"><label>Email</label><input type="email" name="email" value="<?= htmlspecialchars($user_email) ?>" required></div></div>
                    <div class="form-group"><label>Телефон</label><input type="tel" name="phone" value="<?= htmlspecialchars($user['phone'] ?? '') ?>" placeholder="+7 (999) 123-45-67"></div>
                    <button type="submit" name="update_profile" class="save-btn">Сохранить изменения</button>
                </form>

            <?php elseif ($active_tab == 'password'): ?>
                <form method="POST" class="settings-form">
                    <div class="form-group"><label>Текущий пароль</label><input type="password" name="current_password" required></div>
                    <div class="form-group"><label>Новый пароль</label><input type="password" name="new_password" required></div>
                    <div class="form-group"><label>Подтверждение пароля</label><input type="password" name="confirm_password" required></div>
                    <button type="submit" name="change_password" class="save-btn">Сменить пароль</button>
                </form>

            <?php elseif ($active_tab == 'addresses'): 
                $addresses = json_decode($user['addresses'] ?? '[]', true);
            ?>
                <div class="addresses-list">
                    <?php foreach ($addresses as $index => $addr): ?>
                    <div class="address-card <?= ($addr['is_default'] ?? false) ? 'default' : '' ?>">
                        <div class="address-info"><p><?= htmlspecialchars($addr['address']) ?></p><?= ($addr['is_default'] ?? false) ? '<span class="address-default-badge">По умолчанию</span>' : '' ?></div>
                        <div class="address-actions"><?php if (!($addr['is_default'] ?? false)): ?><a href="?tab=addresses&set_default=<?= $index ?>" class="btn-small">Сделать основным</a><?php endif; ?><a href="?tab=addresses&delete_address=<?= $index ?>" class="btn-small" onclick="return confirm('Удалить адрес?')">🗑️</a></div>
                    </div>
                    <?php endforeach; ?>
                    <form method="POST" style="margin-top:20px;display:flex;gap:10px;"><input type="text" name="address" placeholder="Новый адрес" required style="flex:1;padding:10px;"><button type="submit" name="add_address" class="btn">+ Добавить</button></form>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>