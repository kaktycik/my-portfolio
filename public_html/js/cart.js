document.addEventListener('DOMContentLoaded', function() {
    const modal = document.getElementById('deleteModal');
    const confirmBtn = document.getElementById('confirmDelete');
    const cancelBtn = document.getElementById('cancelDelete');
    let currentCartId = null;

    // Открытие модального окна при нажатии на кнопку удаления
    document.querySelectorAll('.delete_btn').forEach(button => {
        button.addEventListener('click', function() {
            currentCartId = this.dataset.cartId;
            modal.style.display = 'block';
        });
    });

    // Закрытие модального окна при нажатии "Нет"
    cancelBtn.addEventListener('click', function() {
        modal.style.display = 'none';
    });

    // Удаление товара при подтверждении
    confirmBtn.addEventListener('click', function() {
        if (currentCartId) {
            const formData = new FormData();
            formData.append('cart_id', currentCartId);

            fetch('/lib/delete_from_cart.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.text())
            .then(result => {
                if (result === 'success') {
                    // Обновляем страницу после успешного удаления
                    window.location.reload();
                }
                modal.style.display = 'none';
            })
            .catch(error => {
                console.error('Error:', error);
                modal.style.display = 'none';
            });
        }
    });

    // Закрытие модального окна при клике вне его
    window.addEventListener('click', function(event) {
        if (event.target === modal) {
            modal.style.display = 'none';
        }
    });
}); 