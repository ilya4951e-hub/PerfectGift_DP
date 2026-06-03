<?php
// catalog.php
$page_title = 'Каталог подарков - PerfectGift';
$page_description = 'Широкий выбор подарков на любой вкус и бюджет.';

require_once 'includes/functions.php';
require_once 'includes/header.php';

$category = $_GET['category'] ?? null;
$search = $_GET['search'] ?? null;
$sort = $_GET['sort'] ?? 'default';
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$per_page = 8;

$products = getProducts($pdo, $category, null, $search, $sort);
$total_products = count($products);
$total_pages = ceil($total_products / $per_page);
$offset = ($page - 1) * $per_page;
$page_products = array_slice($products, $offset, $per_page);
?>

<section class="catalog-page">
    <div class="container">
        <h2 class="section-title">Каталог подарков</h2>
        
        <div class="catalog-header">
            <div class="catalog-filters">
                <select class="filter-select" id="categoryFilter" onchange="applyFilters()">
                    <option value="">Все категории</option>
                    <option value="Техника" <?= $category == 'Техника' ? 'selected' : '' ?>>Техника</option>
                    <option value="Красота" <?= $category == 'Красота' ? 'selected' : '' ?>>Красота</option>
                    <option value="Аксессуары" <?= $category == 'Аксессуары' ? 'selected' : '' ?>>Аксессуары</option>
                    <option value="Книги" <?= $category == 'Книги' ? 'selected' : '' ?>>Книги</option>
                    <option value="Для детей" <?= $category == 'Для детей' ? 'selected' : '' ?>>Для детей</option>
                    <option value="Ювелирка" <?= $category == 'Ювелирка' ? 'selected' : '' ?>>Ювелирка</option>
                    <option value="Развлечения" <?= $category == 'Развлечения' ? 'selected' : '' ?>>Развлечения</option>
                    <option value="Дом" <?= $category == 'Дом' ? 'selected' : '' ?>>Дом</option>
                    <option value="Искусство" <?= $category == 'Искусство' ? 'selected' : '' ?>>Искусство</option>
                </select>
                <select class="filter-select" id="sortFilter" onchange="applyFilters()">
                    <option value="default" <?= $sort == 'default' ? 'selected' : '' ?>>По умолчанию</option>
                    <option value="price_asc" <?= $sort == 'price_asc' ? 'selected' : '' ?>>По цене (возрастание)</option>
                    <option value="price_desc" <?= $sort == 'price_desc' ? 'selected' : '' ?>>По цене (убывание)</option>
                    <option value="rating" <?= $sort == 'rating' ? 'selected' : '' ?>>По рейтингу</option>
                </select>
            </div>
            <input type="text" class="search-input" id="searchInput" placeholder="Поиск подарков..." value="<?= htmlspecialchars($search ?? '') ?>" onkeypress="if(event.key===13) applyFilters()">
        </div>

        <div class="catalog-grid">
            <?php if (empty($page_products)): ?>
                <div class="empty-state" style="grid-column:1/-1;text-align:center;padding:60px;"><div class="empty-icon">🔍</div><h3>Товары не найдены</h3></div>
            <?php else: ?>
                <?php foreach ($page_products as $product): ?>
                <div class="product-card">
                    <a href="product.php?id=<?= $product['id'] ?>" class="product-image"><img src="<?= htmlspecialchars($product['image']) ?>" alt="" onerror="this.src='assets/images/placeholder.png'"></a>
                    <div class="product-info">
                        <div class="product-category"><?= htmlspecialchars($product['category']) ?></div>
                        <div class="product-title"><a href="product.php?id=<?= $product['id'] ?>"><?= htmlspecialchars($product['name']) ?></a></div>
                        <div class="product-price"><?= number_format($product['price'], 0, '', ' ') ?> ₽</div>
                        <div class="product-rating"><?= str_repeat('★', $product['rating']) . str_repeat('☆', 5 - $product['rating']) ?></div>
                        <button class="add-to-cart" onclick="addToCart(<?= $product['id'] ?>)">В корзину</button>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <?php if ($total_pages > 1): ?>
        <div class="pagination">
            <?php if ($page > 1): ?><a href="?page=<?= $page-1 ?>&category=<?= urlencode($category ?? '') ?>&sort=<?= urlencode($sort) ?>&search=<?= urlencode($search ?? '') ?>" class="page-link">«</a><?php endif; ?>
            <?php for($i = 1; $i <= $total_pages; $i++): ?><a href="?page=<?= $i ?>&category=<?= urlencode($category ?? '') ?>&sort=<?= urlencode($sort) ?>&search=<?= urlencode($search ?? '') ?>" class="page-link <?= $i === $page ? 'active' : '' ?>"><?= $i ?></a><?php endfor; ?>
            <?php if ($page < $total_pages): ?><a href="?page=<?= $page+1 ?>&category=<?= urlencode($category ?? '') ?>&sort=<?= urlencode($sort) ?>&search=<?= urlencode($search ?? '') ?>" class="page-link">»</a><?php endif; ?>
        </div>
        <?php endif; ?>
    </div>
</section>

<script>
function applyFilters() {
    const category = document.getElementById('categoryFilter').value;
    const sort = document.getElementById('sortFilter').value;
    const search = document.getElementById('searchInput').value;
    window.location.href = `?category=${encodeURIComponent(category)}&sort=${encodeURIComponent(sort)}&search=${encodeURIComponent(search)}`;
}
</script>

<?php require_once 'includes/footer.php'; ?>