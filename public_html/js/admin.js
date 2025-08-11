document.addEventListener('DOMContentLoaded', function() {
    const productsButton = document.getElementById('products_button');
    const productsForm = document.querySelector('.products_form');
    const usersButton = document.getElementById('users_button');
    const usersForm = document.querySelector('.users_form');
    const ordersButton = document.getElementById('orders_button');
    const ordersForm = document.querySelector('.orders_form');

    productsButton.addEventListener('click', function() {
        productsForm.classList.add('active');
        usersForm.classList.remove('active');
        ordersForm.classList.remove('active');
    });

    usersButton.addEventListener('click', function() {
        usersForm.classList.add('active');
        productsForm.classList.remove('active');
        ordersForm.classList.remove('active');
    });

    ordersButton.addEventListener('click', function() {
        ordersForm.classList.add('active');
        productsForm.classList.remove('active');
        usersForm.classList.remove('active');
    });

    // Обработка изменения статуса заказа
    document.querySelectorAll('.order_status select').forEach(select => {
        select.addEventListener('change', function() {
            const form = this.closest('form');
            form.submit();
        });
    });

    // Функция открытия модального окна редактирования
    window.openEditModal = function(product) {
        const modal = document.getElementById('editModal');
        document.getElementById('edit_product_id').value = product.product_id;
        document.getElementById('edit_product_name').value = product.product_name;
        document.getElementById('edit_product_description').value = product.product_description;
        document.getElementById('edit_product_price').value = product.product_price;
        document.getElementById('edit_product_image').value = product.product_image;
        document.getElementById('edit_product_category').value = product.product_category;
        document.getElementById('edit_product_video').value = product.product_video || '';
        modal.style.display = 'block';
    }

    // Закрытие модального окна при клике на крестик
    document.querySelector('.close').addEventListener('click', function() {
        document.getElementById('editModal').style.display = 'none';
    });

    // Закрытие модального окна при клике вне его области
    window.addEventListener('click', function(event) {
        const modal = document.getElementById('editModal');
        if (event.target === modal) {
            modal.style.display = 'none';
        }
    });

    // Добавляем обработчик для фильтрации по категориям
    const categoryFilter = document.getElementById('category_filter');
    const productItems = document.querySelectorAll('.product_item');

    categoryFilter.addEventListener('change', function() {
        const selectedCategory = this.value;
        
        productItems.forEach(item => {
            const productCategory = item.getAttribute('data-category');
            if (!selectedCategory || productCategory === selectedCategory) {
                item.style.display = 'block';
            } else {
                item.style.display = 'none';
            }
        });
    });

    // Живой поиск заказов
    const searchInput = document.getElementById('searchReservations');
    const ordersList = document.querySelector('.orders_list');
    let searchTimeout;

    if (searchInput) {
        searchInput.addEventListener('input', function() {
            clearTimeout(searchTimeout);
            const searchValue = this.value.trim();
            
            searchTimeout = setTimeout(() => {
                fetch(`lib/search_reservations.php?search=${encodeURIComponent(searchValue)}`)
                    .then(response => response.text())
                    .then(html => {
                        ordersList.innerHTML = html;
                    })
                    .catch(error => console.error('Ошибка:', error));
            }, 300); // Задержка 300мс перед отправкой запроса
        });
    }
});