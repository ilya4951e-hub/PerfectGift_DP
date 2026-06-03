<?php
// order-confirmation.php
session_start();
require_once 'includes/functions.php';
require_once 'includes/header.php';

$orderNumber = $_GET['order'] ?? '';
$order = null;

if ($orderNumber && isset($_SESSION['user_id'])) {
    $stmt = $pdo->prepare("SELECT * FROM orders WHERE order_number = ? AND user_id = ?");
    $stmt->execute([$orderNumber, $_SESSION['user_id']]);
    $order = $stmt->fetch();
    
    if ($order) {
        $stmt = $pdo->prepare("SELECT oi.*, p.name, p.image FROM order_items oi JOIN products p ON oi.product_id = p.id WHERE oi.order_id = ?");
        $stmt->execute([$order['id']]);
        $order['items'] = $stmt->fetchAll();
    }
}
?>

<section class="confirmation-page">
    <div class="container">
        <div class="confirmation-card">
            <?php if ($order): ?>
                <div class="success-icon">✓</div>
                <h1>Спасибо за заказ!</h1>
                <p>Ваш заказ успешно оформлен и принят в обработку</p>
                <div class="order-number">Заказ №<?= htmlspecialchars($order['order_number']) ?></div>
                <div class="confirmation-details">
                    <p>📧 Подтверждение отправлено на: <strong><?= htmlspecialchars($_SESSION['user_email']) ?></strong></p>
                    <p>📦 Способ доставки: <strong><?= htmlspecialchars($order['delivery_method']) ?></strong></p>
                    <p>📍 Адрес доставки: <strong><?= htmlspecialchars($order['delivery_address']) ?></strong></p>
                    <p>💳 Способ оплаты: <strong><?= htmlspecialchars($order['payment_method']) ?></strong></p>
                    <p>📅 Дата заказа: <strong><?= date('d.m.Y H:i', strtotime($order['created_at'])) ?></strong></p>
                </div>
                <p>Мы свяжемся с вами в ближайшее время для подтверждения заказа</p>
                <div class="confirmation-actions">
                    <a href="catalog.php" class="btn">Продолжить покупки</a>
                    <a href="https://wa.me/79991234567?text=Здравствуйте! У меня вопрос по заказу №<?= $order['order_number'] ?>" target="_blank" class="btn whatsapp-btn">Написать в WhatsApp</a>
                </div>
            <?php else: ?>
                <h1>Заказ не найден</h1>
                <p>К сожалению, информация о заказе отсутствует</p>
                <a href="catalog.php" class="btn">Перейти в каталог</a>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>