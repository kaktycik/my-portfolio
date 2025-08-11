document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.querySelector('header form input');
    const searchResults = document.querySelector('.search-results');
    let searchTimeout;

    searchInput.addEventListener('input', function() {
        clearTimeout(searchTimeout);
        const query = this.value.trim();
        
        if (query.length < 2) {
            searchResults.style.display = 'none';
            return;
        }

        searchTimeout = setTimeout(() => {
            fetch(`lib/search.php?query=${encodeURIComponent(query)}`)
                .then(response => response.json())
                .then(data => {
                    if (data.length > 0) {
                        searchResults.innerHTML = data.map(item => `
                            <a href="product.php?id=${item.product_id}" class="search-result-item">
                                <img src="${item.product_image}" alt="${item.product_name}">
                                <div class="item-info">
                                    <div class="item-name">${item.product_name}</div>
                                </div>
                            </a>
                        `).join('');
                        searchResults.style.display = 'block';
                    } else {
                        searchResults.innerHTML = '<div class="search-result-item">Ничего не найдено</div>';
                        searchResults.style.display = 'block';
                    }
                })
                .catch(error => console.error('Error:', error));
        }, 300);
    });

    // Скрываем результаты при клике вне поиска
    document.addEventListener('click', function(e) {
        if (!searchInput.contains(e.target) && !searchResults.contains(e.target)) {
            searchResults.style.display = 'none';
        }
    });
}); 