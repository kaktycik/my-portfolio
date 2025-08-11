document.addEventListener('DOMContentLoaded', function() {
    const quantityControls = document.querySelectorAll('.quantity-controls');
    
    quantityControls.forEach(control => {
        const minusBtn = control.querySelector('.minus');
        const plusBtn = control.querySelector('.plus');
        const quantitySpan = control.querySelector('.quantity');
        
        if (minusBtn && plusBtn && quantitySpan) {
            minusBtn.addEventListener('click', function() {
                const cartId = this.dataset.cartId;
                updateQuantity(cartId, 'decrease', quantitySpan);
            });
            
            plusBtn.addEventListener('click', function() {
                const cartId = this.dataset.cartId;
                updateQuantity(cartId, 'increase', quantitySpan);
            });
        }
    });
});

function updateQuantity(cartId, action, quantitySpan) {
    fetch('/lib/update_quantity.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `cart_id=${cartId}&action=${action}`
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            quantitySpan.textContent = data.quantity;
        }
    })
    .catch(error => console.error('Error:', error));
} 