<?php
// includes/footer.php
?>
    </main>
    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-column">
                    <h4>PerfectGift</h4>
                    <p>Умный сервис по подбору подарков. Экономьте время и дарите радость.</p>
                </div>
                <div class="footer-column">
                    <h4>Навигация</h4>
                    <a href="index.php">Главная</a>
                    <a href="catalog.php">Каталог</a>
                    <a href="test.php">Подбор подарка</a>
                    <a href="promotions.php">Акции</a>
                    <a href="about.php">О нас</a>
                </div>
                <div class="footer-column">
                    <h4>Документы</h4>
                    <a href="#" onclick="showNotification('Политика конфиденциальности')">Политика конфиденциальности</a>
                    <a href="#" onclick="showNotification('Пользовательское соглашение')">Пользовательское соглашение</a>
                </div>
                <div class="footer-column">
                    <h4>Контакты</h4>
                    <p>Email: info@perfectgift.ru</p>
                    <p>Тел: +7 (999) 123-45-67</p>
                    <p><a href="about.php#contacts" style="color: #999;">г. Чебоксары, ул. Пушкина, 1</a></p>
                </div>
            </div>
            <div class="copyright">
                © 2026 PerfectGift. Курсовой проект по дисциплине "Экономика отрасли"
            </div>
        </div>
    </footer>

    <div class="notification" id="notification"></div>

    <script src="assets/js/main.js"></script>
    <script>
        function showNotification(message, duration = 3000) {
            let notification = document.getElementById('notification');
            if (!notification) {
                notification = document.createElement('div');
                notification.id = 'notification';
                notification.className = 'notification';
                document.body.appendChild(notification);
            }
            notification.textContent = message;
            notification.classList.add('show');
            setTimeout(() => notification.classList.remove('show'), duration);
        }
        
        function updateCartCount() {
            fetch('/Новая папка/api/get-cart-count.php')
                .then(response => response.json())
                .then(data => {
                    document.querySelectorAll('.cart-count').forEach(el => {
                        el.textContent = data.count;
                    });
                })
                .catch(() => {
                    console.log('Error fetching cart count');
                });
        }
        
        function addToCart(productId) {
            fetch('/Новая папка/api/add-to-cart.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ product_id: productId, quantity: 1 })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showNotification('Товар добавлен в корзину');
                    updateCartCount();
                } else {
                    showNotification(data.message || 'Ошибка при добавлении');
                }
            })
            .catch(() => showNotification('Ошибка при добавлении в корзину'));
        }
        
        function copyToClipboard(text) {
            navigator.clipboard.writeText(text).then(() => showNotification('Скопировано!'));
        }
        
        function handleContactForm(event) {
            event.preventDefault();
            showNotification('Сообщение отправлено!');
            event.target.reset();
        }
        
        function copyPromoCode(code) {
            copyToClipboard(code);
        }
        
        function showPromoDetails(title) {
            showNotification(`Подробности акции "${title}" отправлены на email`);
        }
    </script>
</body>
</html>