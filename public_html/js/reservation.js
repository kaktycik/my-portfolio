document.addEventListener('DOMContentLoaded', function() {
    const reservationModal = document.getElementById('reservationModal');
    const confirmReservationBtn = document.getElementById('confirmReservation');
    const cancelReservationBtn = document.getElementById('cancelReservation');
    const deliveryAddressSelect = document.getElementById('deliveryAddress');
    let currentCartId = null;

    // Открытие модального окна при нажатии на кнопку "Забронировать"
    document.querySelectorAll('.bron_btn').forEach(button => {
        button.addEventListener('click', function() {
            const cartItem = this.closest('.cart_item');
            currentCartId = cartItem.querySelector('.delete_btn').dataset.cartId;
            reservationModal.style.display = 'block';
        });
    });

    // Закрытие модального окна при нажатии на "Отмена"
    cancelReservationBtn.addEventListener('click', function() {
        reservationModal.style.display = 'none';
    });

    // Подтверждение бронирования
    confirmReservationBtn.addEventListener('click', function() {
        const formData = new FormData();
        formData.append('cart_id', currentCartId);
        formData.append('delivery_address', deliveryAddressSelect.value);

        fetch('/lib/make_reservation.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Удаляем элемент из DOM
                const cartItem = document.querySelector(`[data-cart-id="${currentCartId}"]`).closest('.cart_item');
                cartItem.remove();
                
                // Проверяем, остались ли товары в корзине
                const remainingItems = document.querySelectorAll('.cart_item');
                if (remainingItems.length === 0) {
                    document.querySelector('.cart_items').innerHTML = '<p class="empty-cart">Ваша корзина пуста</p>';
                }

                alert('Товар успешно забронирован!');
            } else {
                alert('Произошла ошибка при бронировании товара');
            }
            reservationModal.style.display = 'none';
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Произошла ошибка при бронировании товара');
            reservationModal.style.display = 'none';
        });
    });

    // Закрытие модального окна при клике вне его
    window.addEventListener('click', function(event) {
        if (event.target === reservationModal) {
            reservationModal.style.display = 'none';
        }
    });
}); 