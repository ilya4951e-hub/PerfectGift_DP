<?php
// forgot-password.php
session_start();
require_once 'config/database.php';

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    
    if (empty($email)) {
        $error = 'Введите email';
    } else {
        $stmt = $pdo->prepare("SELECT id, name FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        
        if ($user) {
            $token = bin2hex(random_bytes(32));
            $expires = date('Y-m-d H:i:s', strtotime('+1 hour'));
            
            $stmt = $pdo->prepare("UPDATE users SET reset_token = ?, reset_expires = ? WHERE id = ?");
            $stmt->execute([$token, $expires, $user['id']]);
            
            $reset_link = "reset-password.php?token=$token";
            $message = "Ссылка для сброса пароля: <a href='$reset_link'>$reset_link</a><br><small>Ссылка действительна 1 час.</small>";
        } else {
            $error = 'Пользователь с таким email не найден';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Восстановление пароля - PerfectGift</title><link rel="stylesheet" href="assets/css/style.css"></head>
<body>
    <header><div class="container header-content"><div class="logo"><a href="index.php">Perfect<span>Gift</span></a></div><div class="nav"><a href="index.php">Главная</a><a href="catalog.php">Каталог</a><a href="test.php">Подбор подарка</a><a href="promotions.php">Акции</a><a href="about.php">О нас</a></div><div class="user-actions"><a href="login.php" class="login-btn">Войти</a><a href="register.php">Регистрация</a></div></div></header>
    <section class="auth-page"><div class="auth-container"><h1>🔐 Восстановление пароля</h1>
        <?php if($message): ?><div style="background:#d4edda;color:#155724;padding:15px;border-radius:8px;margin-bottom:20px;text-align:center;"><?= $message ?></div><?php endif; ?>
        <?php if($error): ?><div style="background:#f8d7da;color:#721c24;padding:15px;border-radius:8px;margin-bottom:20px;text-align:center;"><?= htmlspecialchars($error) ?></div><?php endif; ?>
        <?php if(!$message): ?>
        <form method="POST" action=""><div class="form-group"><label>Введите ваш email</label><input type="email" name="email" required placeholder="example@mail.ru"></div><button type="submit" class="btn" style="width:100%;background:linear-gradient(135deg,#667eea,#764ba2);">Отправить ссылку</button><div class="auth-links" style="text-align:center;margin-top:20px;"><a href="login.php">Вспомнили пароль? Войти</a></div></form>
        <?php else: ?><div class="auth-links" style="text-align:center;"><a href="login.php">Перейти ко входу</a></div><?php endif; ?>
    </div></section>
    <?php require_once 'includes/footer.php'; ?>
</body>
</html>