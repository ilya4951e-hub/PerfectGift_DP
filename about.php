<?php
// about.php
$page_title = 'О нас - PerfectGift';
$page_description = 'PerfectGift - умный сервис подбора подарков. Узнайте о нашей команде и миссии.';

require_once 'includes/functions.php';
require_once 'includes/header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['send_message'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $message = trim($_POST['message']);
    if ($name && $email && $message) {
        $success = 'Спасибо за ваше сообщение! Мы ответим вам в ближайшее время.';
    } else {
        $error = 'Пожалуйста, заполните все поля';
    }
}
?>

<section class="about-page">
    <div class="container">
        <div class="about-header"><h2 class="section-title">О нас</h2><p style="font-size:18px;text-align:center;">PerfectGift — сервис, который помогает дарить радость с 2024 года</p></div>
        <div class="about-stats">
            <div class="stat-item" onclick="showNotification('Более 50 000 счастливых получателей!')"><div class="stat-number">50 000+</div><div>Счастливых получателей</div></div>
            <div class="stat-item" onclick="showNotification('В нашем каталоге более 1500 товаров')"><div class="stat-number">1 500+</div><div>Товаров в каталоге</div></div>
            <div class="stat-item" onclick="showNotification('Более 200 магазинов-партнеров')"><div class="stat-number">200+</div><div>Магазинов-партнеров</div></div>
            <div class="stat-item" onclick="showNotification('Средний рейтинг 4.8')"><div class="stat-number">4.8</div><div>Средний рейтинг</div></div>
        </div>
        <div class="about-mission"><h3>Наша миссия</h3><p style="font-size:18px;max-width:800px;margin:0 auto;">Сделать процесс выбора подарка простым и приятным, а каждый подарок — идеальным</p></div>
    </div>
</section>

<section class="contact-page" id="contacts">
    <div class="container">
        <h2 class="section-title">Контакты</h2>
        <div class="contact-grid">
            <div class="contact-info">
                <div class="contact-item" onclick="copyToClipboard('г. Чебоксары, ул. Мира, д. 44')"><h3>📍 Адрес</h3><p>г. Чебоксары, ул. Мира, д. 44</p><p>Межрегиональный центр компетенций</p></div>
                <div class="contact-item" onclick="copyToClipboard('+7 (999) 123-45-67')"><h3>📞 Телефон</h3><p>+7 (999) 123-45-67</p><p>+7 (8352) 78-90-12</p></div>
                <div class="contact-item" onclick="copyToClipboard('info@perfectgift.ru')"><h3>📧 Email</h3><p>info@perfectgift.ru</p><p>support@perfectgift.ru</p></div>
                <div class="contact-item"><h3>🕒 Режим работы</h3><p>Пн-Пт: 9:00 - 20:00</p><p>Сб-Вс: 10:00 - 18:00</p></div>
                <div class="map-placeholder"><iframe src="https://yandex.ru/map-widget/v1/?ll=47.277058%2C56.119870&mode=search&ol=geo&ouri=ymapsbm1%3A%2F%2Fgeo%3Fdata%3DCgg1NjAxMzEyNhJ70KDQvtGB0YHQuNGPLCDQp9GD0LLQsNGI0YHQutCw0Y8g0KDQtdGB0L_Rg9Cx0LvQuNC60LAg4oCUINCn0YPQstC0YjQu9C4LCDQn9GA0L7RgdC_0LXQutGCLCDQnNC40YDQsCwgNDQiDQoNths9QhW_emBC&z=17.13" width="100%" height="300" frameborder="0" allowfullscreen></iframe></div>
            </div>
            <div class="contact-form">
                <h2>Напишите нам</h2>
                <?php if (isset($success)): ?><div style="background:#d4edda;color:#155724;padding:10px;border-radius:5px;margin-bottom:20px;"><?= $success ?></div><?php endif; ?>
                <?php if (isset($error)): ?><div style="background:#f8d7da;color:#721c24;padding:10px;border-radius:5px;margin-bottom:20px;"><?= $error ?></div><?php endif; ?>
                <form method="POST" action="">
                    <div class="form-group"><input type="text" name="name" placeholder="Ваше имя" required></div>
                    <div class="form-group"><input type="email" name="email" placeholder="Email" required></div>
                    <div class="form-group"><textarea name="message" placeholder="Сообщение" rows="5" required></textarea></div>
                    <button type="submit" name="send_message" class="btn" style="width:100%;">Отправить</button>
                </form>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>