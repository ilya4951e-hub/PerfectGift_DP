<?php
// reset-password.php
session_start();
require_once 'config/database.php';

$token = $_GET['token'] ?? '';
$error = '';
$success = '';

if (empty($token)) {
    header('Location: login.php');
    exit;
}

// Проверка токена
$stmt = $pdo->prepare("SELECT id, email FROM users WHERE reset_token = ? AND reset_expires > NOW()");
$stmt->execute([$token]);
$user = $stmt->fetch();

if (!$user) {
    $error = 'Недействительная или истекшая ссылка для сброса пароля';
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password = $_POST['password'];
    $confirm = $_POST['confirm_password'];
    
    if (strlen($password) < 6) {
        $error = 'Пароль должен быть не менее 6 символов';
    } elseif ($password !== $confirm) {
        $error = 'Пароли не совпадают';
    } else {
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("UPDATE users SET password = ?, reset_token = NULL, reset_expires = NULL WHERE id = ?");
        if ($stmt->execute([$hashed, $user['id']])) {
            $success = 'Пароль успешно изменен! <a href="login.php">Войти</a>';
        } else {
            $error = 'Ошибка при смене пароля';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Сброс пароля - PerfectGift</title><link rel="stylesheet" href="assets/css/style.css"></head>
<body>
    <header><div class="container header-content"><div class="logo"><a href="index.php">Perfect<span>Gift</span></a></div><div class="nav"><a href="index.php">Главная</a><a href="catalog.php">Каталог</a><a href="test.php">Подбор подарка</a><a href="promotions.php">Акции</a><a href="about.php">О нас</a></div><div class="user-actions"><a href="login.php" class="login-btn">Войти</a><a href="register.php">Регистрация</a></div></div></header>
    <section class="auth-page"><div class="auth-container"><h1>🔐 Сброс пароля</h1>
        <?php if($error): ?><div style="background:#f8d7da;color:#721c24;padding:15px;border-radius:8px;margin-bottom:20px;"><?= htmlspecialchars($error) ?></div><?php endif; ?>
        <?php if($success): ?><div style="background:#d4edda;color:#155724;padding:15px;border-radius:8px;margin-bottom:20px;"><?= $success ?></div><?php endif; ?>
        <?php if(!$success && !$error): ?>
        <form method="POST" action=""><div class="form-group"><label>Новый пароль</label><input type="password" name="password" required placeholder="Минимум 6 символов"></div><div class="form-group"><label>Подтверждение пароля</label><input type="password" name="confirm_password" required placeholder="Повторите пароль"></div><button type="submit" class="btn" style="width:100%;background:linear-gradient(135deg,#667eea,#764ba2);">Сменить пароль</button></form>
        <?php endif; ?>
    </div></section>
    <?php require_once 'includes/footer.php'; ?>
</body>
</html>