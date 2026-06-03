<?php
// checkout.php
session_start();
require_once 'includes/functions.php';
require_once 'includes/header.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$cart_items = getCartItems($pdo, $_SESSION['user_id']);

if (empty($cart_items)) {
    header('Location: cart.php');
    exit;
}

$subtotal = 0;
foreach ($cart_items as $item) {
    $subtotal += $item['price'] * $item['quantity'];
}
$delivery_cost = $subtotal > 5000 ? 0 : 350;
$total = $subtotal + $delivery_cost;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $firstName = trim($_POST['first_name']);
    $lastName = trim($_POST['last_name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $deliveryMethod = $_POST['delivery_method'];
    $deliveryAddress = '';
    
    if ($deliveryMethod === 'courier') {
        $city = trim($_POST['city']);
        $street = trim($_POST['street']);
        $house = trim($_POST['house']);
        $apartment = trim($_POST['apartment']);
        $deliveryAddress = "$city, $street, д. $house" . ($apartment ? ", кв. $apartment" : '');
    } elseif ($deliveryMethod === 'pickup') {
        $deliveryAddress = 'г. Чебоксары, ул. Пушкина, д. 1';
    } else {
        $city = trim($_POST['city']);
        $street = trim($_POST['street']);
        $house = trim($_POST['house']);
        $deliveryAddress = "$city, $street, д. $house";
    }
    
    $paymentMethod = $_POST['payment_method'];
    $comment = trim($_POST['comment']);
    
    $items = [];
    foreach ($cart_items as $item) {
        $items[] = ['product_id' => $item['product_id'], 'quantity' => $item['quantity'], 'price' => $item['price']];
    }
    
    $orderNumber = createOrder($pdo, $_SESSION['user_id'], $items, $total, $deliveryMethod, $deliveryAddress, $paymentMethod, $comment);
    
    if ($orderNumber) {
        header("Location: order-confirmation.php?order=$orderNumber");
        exit;
    } else {
        $error = 'Ошибка при оформлении заказа. Попробуйте позже.';
    }
}
?>

<section class="checkout-page">
    <div class="container">
        <h2 class="section-title">Оформление заказа</h2>
        
        <?php if (isset($error)): ?><div class="error-message"><?= htmlspecialchars($error) ?></div><?php endif; ?>
        
        <div class="checkout-steps"><div class="checkout-steps-indicator"><div class="step active">1. Корзина</div><div class="step active">2. Оформление</div><div class="step">3. Завершение</div></div></div>
        
        <div class="checkout-grid">
            <div class="checkout-form">
                <h3>Контактные данные</h3>
                <form method="POST" action="">
                    <div class="form-row"><div class="form-group"><label>Имя *</label><input type="text" name="first_name" required value="<?= htmlspecialchars($_SESSION['user_name'] ?? '') ?>"></div><div class="form-group"><label>Фамилия *</label><input type="text" name="last_name" required></div></div>
                    <div class="form-group"><label>Email *</label><input type="email" name="email" required value="<?= htmlspecialchars($_SESSION['user_email'] ?? '') ?>"></div>
                    <div class="form-group"><label>Телефон *</label><input type="tel" name="phone" required placeholder="+7 (999) 123-45-67"></div>
                    
                    <h3>Способ доставки</h3>
                    <div class="delivery-options">
                        <div class="delivery-option selected" onclick="selectDelivery('courier', this)"><div class="delivery-option-content"><div class="delivery-option-header"><span class="delivery-option-title">Курьером</span><span class="delivery-option-price"><?= $delivery_cost === 0 ? 'Бесплатно' : '350 ₽' ?></span></div><div class="delivery-option-desc">Доставка курьером до двери. Срок: 1-3 дня</div></div></div>
                        <div class="delivery-option" onclick="selectDelivery('pickup', this)"><div class="delivery-option-content"><div class="delivery-option-header"><span class="delivery-option-title">Самовывоз</span><span class="delivery-option-price">Бесплатно</span></div><div class="delivery-option-desc">г. Чебоксары, ул. Пушкина, д. 1</div></div></div>
                        <div class="delivery-option" onclick="selectDelivery('post', this)"><div class="delivery-option-content"><div class="delivery-option-header"><span class="delivery-option-title">Почта России</span><span class="delivery-option-price">от 400 ₽</span></div><div class="delivery-option-desc">Доставка почтой по всей России. Срок: 5-14 дней</div></div></div>
                    </div>
                    
                    <div id="deliveryAddress" style="display:block;">
                        <h3>Адрес доставки</h3>
                        <div class="form-row"><div class="form-group"><label>Город *</label><input type="text" name="city" id="city"></div><div class="form-group"><label>Улица *</label><input type="text" name="street" id="street"></div></div>
                        <div class="form-row"><div class="form-group"><label>Дом *</label><input type="text" name="house" id="house"></div><div class="form-group"><label>Квартира</label><input type="text" name="apartment" id="apartment"></div></div>
                    </div>
                    
                    <h3>Способ оплаты</h3>
                    <div class="payment-options">
                        <div class="payment-option selected" onclick="selectPayment('card', this)"><div class="payment-option-content"><span class="payment-option-icon">💳</span><div><div class="payment-option-title">Банковской картой</div><div class="payment-option-desc">Visa, MasterCard, МИР</div></div></div></div>
                        <div class="payment-option" onclick="selectPayment('cash', this)"><div class="payment-option-content"><span class="payment-option-icon">💵</span><div><div class="payment-option-title">Наличными при получении</div><div class="payment-option-desc">Оплата курьеру наличными</div></div></div></div>
                    </div>
                    
                    <div class="form-group"><label>Комментарий к заказу</label><textarea name="comment" rows="3"></textarea></div>
                    <div class="form-group checkbox-group"><input type="checkbox" id="agreeTerms" required><label>Я согласен с условиями обработки персональных данных *</label></div>
                    
                    <input type="hidden" name="delivery_method" id="deliveryMethod" value="courier">
                    <input type="hidden" name="payment_method" id="paymentMethod" value="card">
                    <button type="submit" class="btn submit-order-btn">Подтвердить заказ</button>
                </form>
            </div>
            
            <div class="order-summary">
                <h3>Ваш заказ</h3>
                <div class="order-items">
                    <?php foreach ($cart_items as $item): ?>
                    <div class="order-item"><div class="order-item-image"><img src="<?= htmlspecialchars($item['image']) ?>" alt="" onerror="this.parentElement.innerHTML='🎁'"></div><div class="order-item-info"><div class="order-item-title"><?= htmlspecialchars($item['name']) ?></div><div class="order-item-price"><?= number_format($item['price'], 0, '', ' ') ?> ₽ x <?= $item['quantity'] ?></div></div></div>
                    <?php endforeach; ?>
                </div>
                <div class="summary-divider"></div>
                <div class="summary-row"><span>Товары (<?= count($cart_items) ?>)</span><span><?= number_format($subtotal, 0, '', ' ') ?> ₽</span></div>
                <div class="summary-row" id="deliveryRow"><span>Доставка</span><span><?= $delivery_cost === 0 ? 'Бесплатно' : number_format($delivery_cost, 0, '', ' ') . ' ₽' ?></span></div>
                <div class="summary-row total"><span>Итого</span><span><?= number_format($total, 0, '', ' ') ?> ₽</span></div>
                <div class="payment-security"><div class="security-icon">🔒</div><div class="security-text"><strong>Безопасная оплата</strong><span>Ваши платежные данные защищены</span></div></div>
            </div>
        </div>
    </div>
</section>

<script>
function selectDelivery(type, el) {
    document.querySelectorAll('.delivery-option').forEach(opt => opt.classList.remove('selected'));
    el.classList.add('selected');
    document.getElementById('deliveryMethod').value = type;
    const addressBlock = document.getElementById('deliveryAddress');
    if (type === 'courier') {
        addressBlock.style.display = 'block';
        document.getElementById('city').required = true;
        document.getElementById('street').required = true;
        document.getElementById('house').required = true;
    } else {
        addressBlock.style.display = 'none';
        document.getElementById('city').required = false;
        document.getElementById('street').required = false;
        document.getElementById('house').required = false;
    }
}
function selectPayment(type, el) {
    document.querySelectorAll('.payment-option').forEach(opt => opt.classList.remove('selected'));
    el.classList.add('selected');
    document.getElementById('paymentMethod').value = type;
}
</script>

<?php require_once 'includes/footer.php'; ?>