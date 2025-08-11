document.addEventListener('DOMContentLoaded', function() {
    const cancelButtons = document.querySelectorAll('.bron_btn[data-reservation-id]');
    const modal = document.getElementById('cancelReservationModal');
    const confirmButton = document.getElementById('confirmCancelReservation');
    const cancelButton = document.getElementById('cancelCancelReservation');
    let currentReservationId = null;

    // Функция для показа модального окна
    function showModal(reservationId) {
        currentReservationId = reservationId;
        modal.style.display = 'block';
    }

    // Функция для скрытия модального окна
    function hideModal() {
        modal.style.display = 'none';
        currentReservationId = null;
    }

    // Обработчик нажатия на кнопки отмены бронирования
    cancelButtons.forEach(button => {
        button.addEventListener('click', function() {
            const reservationId = this.getAttribute('data-reservation-id');
            showModal(reservationId);
        });
    });

    // Обработчик подтверждения отмены бронирования
    confirmButton.addEventListener('click', function() {
        if (currentReservationId) {
            fetch('/lib/cancel_reservation.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: 'reservation_id=' + currentReservationId
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Удаляем элемент бронирования из DOM
                    const reservationItem = document.querySelector(`.bron_btn[data-reservation-id="${currentReservationId}"]`).closest('.reservations_item');
                    reservationItem.remove();
                    
                    // Проверяем, есть ли еще бронирования
                    const reservationsContainer = document.querySelector('.reservations_items');
                    if (reservationsContainer.children.length === 0) {
                        reservationsContainer.innerHTML = '<p class="empty-reservations">У вас нет забронированных товаров</p>';
                    }
                    
                    // Обновляем корзину
                    location.reload();
                } else {
                    alert('Ошибка: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Произошла ошибка при отмене бронирования');
            })
            .finally(() => {
                hideModal();
            });
        }
    });

    // Обработчик отмены действия
    cancelButton.addEventListener('click', hideModal);

    // Закрытие модального окна при клике вне его области
    window.addEventListener('click', function(event) {
        if (event.target === modal) {
            hideModal();
        }
    });
}); 