document.addEventListener('DOMContentLoaded', () => {
    // Открытие модального окна при клике на карточку товара
    document.querySelectorAll('.card_tovar').forEach(card => {
        card.addEventListener('click', () => {
            const productId = card.dataset.productId;
            const modal = document.getElementById(`modal-${productId}`);
            modal.style.display = 'block';
            document.body.style.overflow = 'hidden'; // Запрещаем прокрутку страницы
        });
    });

    // Закрытие модального окна при клике на крестик
    document.querySelectorAll('.close-modal').forEach(closeBtn => {
        closeBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            const modal = closeBtn.closest('.modal');
            
            // Находим iframe с видео в текущем модальном окне
            const videoIframe = modal.querySelector('.modal-video');
            if (videoIframe) {
                // Сохраняем текущий src
                const currentSrc = videoIframe.src;
                // Сбрасываем src, а затем возвращаем его обратно
                // Это останавливает воспроизведение видео
                videoIframe.src = '';
                videoIframe.src = currentSrc.replace('?autoplay=1', '');
            }

            modal.style.display = 'none';
            document.body.style.overflow = ''; // Возвращаем прокрутку страницы
        });
    });
   
}); 