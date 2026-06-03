<?php
// cart.php
session_start();
require_once 'includes/functions.php';
require_once 'includes/header.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$cart_items = getCartItems($pdo, $_SESSION['user_id']);
$total = 0;
foreach ($cart_items as $item) {
    $total += $item['price'] * $item['quantity'];
}
?>

<section class="cart-page">
    <div class="container">
        <h2 class="section-title">Корзина</h2>
        
        <?php if (empty($cart_items)): ?>
            <div class="empty-cart">
                <h2>Корзина пуста</h2>
                <p>Добавьте товары в корзину, чтобы оформить заказ</p>
                <a href="catalog.php" class="btn">Перейти в каталог</a>
            </div>
        <?php else: ?>
            <form method="POST" action="update-cart.php">
                <table class="cart-table">
                    <thead><tr><th>Товар</th><th>Цена</th><th>Количество</th><th>Сумма</th><th></th></tr></thead>
                    <tbody>
                        <?php foreach ($cart_items as $item): ?>
                        <tr>
                            <td>
                                <div class="cart-product">
                                    <a href="product.php?id=<?= $item['product_id'] ?>" class="cart-product-image">
                                        <img src="<?= htmlspecialchars($item['image']) ?>" alt="" onerror="this.src='assets/images/placeholder.png'">
                                    </a>
                                    <div class="cart-product-info">
                                        <a href="product.php?id=<?= $item['product_id'] ?>"><?= htmlspecialchars($item['name']) ?></a>
                                        <div><?= htmlspecialchars($item['category']) ?></div>
                                    </div>
                                </div>
                            </td>
                            <td><?= number_format($item['price'], 0, '', ' ') ?> ₽</td>
                            <td><input type="number" name="quantity[<?= $item['product_id'] ?>]" class="cart-quantity" value="<?= $item['quantity'] ?>" min="1" onchange="this.form.submit()"></td>
                            <td><?= number_format($item['price'] * $item['quantity'], 0, '', ' ') ?> ₽</td>
                            <td><a href="remove-from-cart.php?id=<?= $item['product_id'] ?>" class="cart-remove">✕</a></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </form>
            
            <div class="cart-summary">
                <h3>Итого</h3>
                <div class="summary-row"><span>Товары (<?= count($cart_items) ?>)</span><span><?= number_format($total, 0, '', ' ') ?> ₽</span></div>
                <div class="summary-row"><span>Доставка</span><span>Бесплатно</span></div>
                <div class="summary-row total"><span>К оплате</span><span><?= number_format($total, 0, '', ' ') ?> ₽</span></div>
                <a href="checkout.php" class="checkout-btn">Оформить заказ</a>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>