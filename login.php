<?php
// login.php
session_start();
require_once 'config/database.php';

if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $remember = isset($_POST['remember']);
    
    if (empty($email) || empty($password)) {
        $error = 'Пожалуйста, заполните все поля';
    } else {
        $stmt = $pdo->prepare("SELECT id, name, email, password, role FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['role'] = $user['role'];
            
            if ($remember) {
                setcookie('user_email', $email, time() + (86400 * 30), '/');
            }
            
            if ($user['role'] === 'admin') {
                header('Location: admin/admin.php');
            } else {
                header('Location: index.php');
            }
            exit;
        } else {
            $error = 'Неверный email или пароль';
        }
    }
}

$remember_email = $_COOKIE['user_email'] ?? '';

require_once 'includes/header.php';
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Вход — PerfectGift</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <section class="auth-page">
        <div class="auth-container">
            <h1>Вход в аккаунт</h1>
            
            <?php if($error): ?>
                <div class="error-message"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" required value="<?= htmlspecialchars($remember_email) ?>" placeholder="example@mail.ru">
                </div>
                <div class="form-group">
                    <label>Пароль</label>
                    <input type="password" name="password" required placeholder="••••••••">
                </div>
                <div class="checkbox-group" style="display:flex;align-items:center;gap:10px;margin-bottom:20px;">
                    <input type="checkbox" name="remember" id="remember" <?= $remember_email ? 'checked' : '' ?>>
                    <label for="remember">Запомнить меня</label>
                </div>
                <button type="submit" class="btn" style="width:100%;background:linear-gradient(135deg,#667eea,#764ba2);">Войти</button>
                
                <div class="auth-links" style="text-align:center;margin-top:20px;">
                    <a href="register.php">Нет аккаунта? Зарегистрироваться</a><br>
                    <a href="forgot-password.php">Забыли пароль?</a>
                </div>
            </form>
        </div>
    </section>
<?php require_once 'includes/footer.php'; ?>