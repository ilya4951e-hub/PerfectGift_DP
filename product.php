<?php
// product.php
require_once 'includes/functions.php';
require_once 'includes/header.php';

$product_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$product = getProductById($pdo, $product_id);

if (!$product) {
    header('Location: catalog.php');
    exit;
}

$page_title = $product['name'] . ' - PerfectGift';
$page_description = $product['description'];

// Получаем похожие товары
$similar_products = getProducts($pdo, $product['category'], 4);
?>

<section class="product-page">
    <div class="container">
        <div class="product-detail">
            <div class="product-gallery">
                <img src="<?= htmlspecialchars($product['image']) ?>" alt="<?= htmlspecialchars($product['name']) ?>" onerror="this.src='assets/images/placeholder.png'">
            </div>
            <div class="product-info-detailed">
                <h1><?= htmlspecialchars($product['name']) ?></h1>
                <div class="product-meta">
                    <span class="product-category"><?= htmlspecialchars($product['category']) ?></span>
                    <span class="product-rating"><?= str_repeat('★', $product['rating']) . str_repeat('☆', 5 - $product['rating']) ?></span>
                </div>
                <div class="product-price-large"><?= number_format($product['price'], 0, '', ' ') ?> ₽</div>
                <div class="product-description"><p><?= nl2br(htmlspecialchars($product['description'] ?? 'Описание товара временно отсутствует.')) ?></p></div>
                <div class="product-specs"><h3>Характеристики</h3><ul><li>Бренд: <?= htmlspecialchars($product['category']) ?></li><li>Гарантия: 12 месяцев</li><li>Страна производства: Китай</li></ul></div>
                <div class="product-actions">
                    <button class="btn" onclick="addToCart(<?= $product['id'] ?>)">Добавить в корзину</button>
                    <button class="favorite-btn" onclick="toggleFavorite(<?= $product['id'] ?>)">❤️ В избранное</button>
                </div>
            </div>
        </div>

        <?php if (!empty($similar_products)): ?>
        <div class="similar-products-section">
            <h3 class="section-title">Похожие товары</h3>
            <div class="catalog-grid">
                <?php foreach ($similar_products as $similar): ?>
                    <?php if ($similar['id'] == $product['id']) continue; ?>
                    <div class="product-card">
                        <a href="product.php?id=<?= $similar['id'] ?>" class="product-image"><img src="<?= htmlspecialchars($similar['image']) ?>" alt="" onerror="this.src='assets/images/placeholder.png'"></a>
                        <div class="product-info">
                            <div class="product-category"><?= htmlspecialchars($similar['category']) ?></div>
                            <div class="product-title"><a href="product.php?id=<?= $similar['id'] ?>"><?= htmlspecialchars($similar['name']) ?></a></div>
                            <div class="product-price"><?= number_format($similar['price'], 0, '', ' ') ?> ₽</div>
                            <div class="product-rating"><?= str_repeat('★', $similar['rating']) . str_repeat('☆', 5 - $similar['rating']) ?></div>
                            <button class="add-to-cart" onclick="addToCart(<?= $similar['id'] ?>)">В корзину</button>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>
    </div>
</section>

<script>
function toggleFavorite(productId) {
    fetch('/api/toggle-favorite.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ product_id: productId })
    })
    .then(response => response.json())
    .then(data => { if(data.success) showNotification(data.message); });
}
</script>

<?php require_once 'includes/footer.php'; ?>