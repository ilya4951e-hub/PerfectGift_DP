<?php
// index.php
session_start();
$page_title = 'PerfectGift - умный подбор подарков';
$page_description = 'PerfectGift — умный сервис подбора подарков за 5 минут.';

require_once 'includes/header.php';

// Получаем популярные товары
$popular_products = getProducts($pdo, null, 4);

// Подготавливаем товары для JavaScript - исправляем пути к картинкам
$popular_products_js = [];
foreach ($popular_products as $p) {
    // Извлекаем только имя файла и добавляем правильный путь
    $image_name = basename($p['image']);
    $p['image'] = 'assets/images/' . $image_name;
    $popular_products_js[] = $p;
}
?>

<div class="hero">
    <div class="container">
        <h1>Идеальный подарок за 5 минут</h1>
        <p>Персонализированный сервис по подбору подарков на основе искусственного интеллекта</p>
        <a href="test.php" class="btn">Пройти тест</a>
        <a href="catalog.php" class="btn btn-outline">Каталог</a>
    </div>
</div>

<section class="problem">
    <div class="container">
        <h2 class="section-title">Проблема выбора подарка</h2>
        <div class="problem-content">
            <div class="problem-text">
                <h3>Знакомая ситуация?</h3>
                <ul>
                    <li onclick="showNotification('Часы поиска в интернете без результата')">Часы поиска в интернете без результата</li>
                    <li onclick="showNotification('Страх подарить ненужную вещь')">Страх подарить ненужную вещь</li>
                    <li onclick="showNotification('Огромный ассортимент')">Огромный ассортимент и "паралич выбора"</li>
                </ul>
            </div>
            <div class="problem-image" onclick="showNotification('Найдем идеальный подарок!')">
                <img src="assets/images/gift-thinking.png" alt="Проблема выбора" onerror="this.parentElement.innerHTML='🎁'">
            </div>
        </div>
    </div>
</section>

<section class="how-it-works">
    <div class="container">
        <h2 class="section-title">Как это работает</h2>
        <div class="steps">
            <div class="step"><div class="step-number">1</div><h3>Ответьте на вопросы</h3><p>Пройдите быстрый квиз о получателе</p></div>
            <div class="step"><div class="step-number">2</div><h3>Получите подборку</h3><p>ИИ подберет идеальные варианты</p></div>
            <div class="step"><div class="step-number">3</div><h3>Купите в один клик</h3><p>Перейдите в магазин партнера</p></div>
        </div>
    </div>
</section>

<section class="advantages">
    <div class="container">
        <h2 class="section-title">Наши преимущества</h2>
        <div class="advantages-grid">
            <div class="advantage-item"><div class="advantage-icon">🤖</div><div class="advantage-text"><h3>Искусственный интеллект</h3><p>Точные рекомендации</p></div></div>
            <div class="advantage-item"><div class="advantage-icon">🛍️</div><div class="advantage-text"><h3>Интеграция с маркетплейсами</h3><p>Wildberries, Ozon и другие</p></div></div>
            <div class="advantage-item"><div class="advantage-icon">⚡</div><div class="advantage-text"><h3>Экономия времени</h3><p>От квиза до покупки — 5 минут</p></div></div>
            <div class="advantage-item"><div class="advantage-icon">💎</div><div class="advantage-text"><h3>Персонализация</h3><p>Учет более 50 параметров</p></div></div>
        </div>
    </div>
</section>

<section class="catalog-page" style="padding-top:0">
    <div class="container">
        <h2 class="section-title">Популярные подарки</h2>
        <div class="catalog-grid" id="popularProducts"></div>
        <div style="text-align:center; margin-top:30px"><a href="catalog.php" class="btn">Все товары</a></div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const products = <?= json_encode($popular_products_js) ?>;
    const popularGrid = document.getElementById('popularProducts');
    if (popularGrid && products.length) {
        popularGrid.innerHTML = products.map(p => `
            <div class="product-card">
                <a href="product.php?id=${p.id}" class="product-image">
                    <img src="${p.image}" alt="${p.name}" onerror="this.src='assets/images/chanel.webp'">
                </a>
                <div class="product-info">
                    <div class="product-category">${p.category}</div>
                    <div class="product-title"><a href="product.php?id=${p.id}">${p.name}</a></div>
                    <div class="product-price">${Number(p.price).toLocaleString()} ₽</div>
                    <div class="product-rating">${'★'.repeat(p.rating)}${'☆'.repeat(5-p.rating)}</div>
                    <button class="add-to-cart" onclick="addToCart(${p.id})">В корзину</button>
                </div>
            </div>
        `).join('');
    }
});
</script>

<?php require_once 'includes/footer.php'; ?>