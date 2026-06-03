<?php
// promotions.php
$page_title = 'Акции и скидки - PerfectGift';
$page_description = 'Специальные предложения, скидки и акции на подарки.';

require_once 'includes/functions.php';
require_once 'includes/header.php';

$promotions = getPromotions($pdo);
?>

<section class="promo-page">
    <div class="container">
        <div class="promo-banner" onclick="copyPromoCode('GIFT15')">
            <h2>🎁 Специальное предложение!</h2>
            <p>Скидка 15% на первый заказ</p>
            <div class="promo-code">ПРОМОКОД: GIFT15</div>
            <small style="display:block;margin-top:15px;">Нажмите, чтобы скопировать промокод</small>
        </div>

        <h2 class="section-title">Текущие акции</h2>
        
        <?php if (empty($promotions)): ?>
            <div class="empty-state"><div class="empty-icon">🎁</div><h3>Новых акций пока нет</h3><p>Следите за обновлениями!</p></div>
        <?php else: ?>
            <div class="promo-grid">
                <?php foreach ($promotions as $promo): ?>
                <div class="promo-card" onclick="showPromoDetails('<?= htmlspecialchars($promo['title']) ?>')">
                    <div class="promo-image"><?= $promo['discount_percent'] > 0 ? '🎉' : '🚚' ?></div>
                    <div class="promo-content">
                        <div class="promo-title"><?= htmlspecialchars($promo['title']) ?></div>
                        <div class="promo-dates"><?= $promo['discount_percent'] > 0 ? 'Скидка ' . $promo['discount_percent'] . '%' : 'Специальное предложение' ?></div>
                        <p><?= htmlspecialchars($promo['description']) ?></p>
                        <?php if ($promo['promo_code']): ?><div style="background:#667eea;color:white;padding:5px 10px;border-radius:20px;display:inline-block;margin-top:10px;"><?= $promo['promo_code'] ?></div><?php endif; ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
        
        <div style="margin-top: 50px; text-align: center;">
            <h3>Подпишитесь на новости об акциях</h3>
            <form onsubmit="subscribeNewsletter(event)" style="display:flex; gap:10px; max-width:400px; margin:20px auto;">
                <input type="email" id="newsletterEmail" placeholder="Ваш email" required style="flex:1; padding:10px; border:1px solid #ddd; border-radius:5px;">
                <button type="submit" class="btn">Подписаться</button>
            </form>
        </div>
    </div>
</section>

<script>
function subscribeNewsletter(event) {
    event.preventDefault();
    const email = document.getElementById('newsletterEmail').value;
    showNotification(`Спасибо! На ${email} будут приходить новости об акциях`);
    event.target.reset();
}
</script>

<?php require_once 'includes/footer.php'; ?>