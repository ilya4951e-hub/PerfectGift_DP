// assets/js/main.js

// Функция показа уведомлений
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
    
    setTimeout(() => {
        notification.classList.remove('show');
    }, duration);
}

// Функция копирования в буфер
function copyToClipboard(text) {
    navigator.clipboard.writeText(text).then(() => {
        showNotification('Скопировано!');
    });
}

// Функция для формы контактов
function handleContactForm(event) {
    event.preventDefault();
    showNotification('Сообщение отправлено!');
    event.target.reset();
}

// Функция для акций
function copyPromoCode(code) {
    copyToClipboard(code);
}

function showPromoDetails(title) {
    showNotification(`Подробности акции "${title}" отправлены на email`);
}

// Добавление в корзину через AJAX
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

// Обновление счетчика корзины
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

// Инициализация при загрузке страницы
document.addEventListener('DOMContentLoaded', function() {
    updateCartCount();
});