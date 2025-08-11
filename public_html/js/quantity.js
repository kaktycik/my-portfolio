document.addEventListener('DOMContentLoaded', function() {
    const quantityBtns = document.querySelectorAll('.quantity-btn');
    
    quantityBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            const cartId = this.dataset.cartId;
            const container = this.closest('.quantity-controls');
            const quantitySpan = container.querySelector('.quantity');
            const currentQuantity = parseInt(quantitySpan.textContent);
            const isPlus = this.classList.contains('plus');
            
            let newQuantity = isPlus ? currentQuantity + 1 : currentQuantity - 1;
            
            // Ограничиваем количество от 1 до 2
            if (newQuantity >= 1 && newQuantity <= 2) {
                updateQuantity(cartId, newQuantity, quantitySpan);
            }
        });
    });
});

function updateQuantity(cartId, quantity, quantitySpan) {
    fetch('/lib/update_quantity.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `cart_id=${cartId}&quantity=${quantity}`
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            quantitySpan.textContent = quantity;
            // Обновляем общую сумму
            const cartItem = quantitySpan.closest('.cart_item');
            const priceText = cartItem.querySelector('.cart_item_info p:nth-child(2)').textContent;
            const price = parseInt(priceText.replace(/[^\d]/g, ''));
            const totalPriceElement = cartItem.querySelector('.total-price');
            totalPriceElement.textContent = (price * quantity).toLocaleString('ru-RU');
        }
    })
    .catch(error => console.error('Ошибка:', error));
}