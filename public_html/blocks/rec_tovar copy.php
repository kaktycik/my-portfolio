
<div class="rec_tovar_content ">
                    
                    <?php
                    require_once 'lib/db.php';
                    
                    try {
                        $stmt = $pdo->query("SELECT * FROM products ORDER BY RAND() LIMIT 4");
                        while ($product = $stmt->fetch()) {
                            $video_id = !empty($product['product_video']) ? basename($product['product_video']) : '';
                            echo '
                            <div class="card_tovar border" data-product-id="' . $product['product_id'] . '">
                                <img src="' . $product['product_image'] . '" alt="' . $product['product_name'] . '" class="card-image">
                                <div class="info_card">
                                    <h2>' . $product['product_name'] . '</h2>
                                    <p>' . number_format($product['product_price'], 0, ',', ' ') . ' ₽</p>
                                </div>
                                <div class="modal" id="modal-' . $product['product_id'] . '">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h2>' . $product['product_name'] . '</h2>
                                            <span class="close-modal">&times;</span>
                                        </div>
                                        <div class="modal-body">
                                            <img src="' . $product['product_image'] . '" alt="' . $product['product_name'] . '" class="modal-image">
                                            <div class="modal-info">
                                                <p class="modal-price">' . number_format($product['product_price'], 0, ',', ' ') . ' ₽</p>
                                                <p class="modal-description">' . $product['product_description'] . '</p>
                                                <a href="product.php?id=' . $product['product_id'] . '" class="modal-link back_color color_text border">Перейти к товару</a>
                                            </div>
                                            ' . ($product['product_video'] ? '
                                            <div class="modal-video-container">
                                                <iframe 
                                                    class="modal-video"
                                                    src="https://rutube.ru/play/embed/' . $video_id . '?autoplay=1"
                                                    allow="autoplay; fullscreen"
                                                    frameborder="0"
                                                    webkitallowfullscreen
                                                    mozallowfullscreen
                                                    allowfullscreen>
                                                </iframe>
                                            </div>' : '') . '
                                        </div>
                                    </div>
                                </div>
                            </div>';
                        }
                    } catch (PDOException $e) {
                        echo '<p>Ошибка при загрузке товаров</p>';
                    }
                    ?>
                </div>
    <script src="js/modal.js"></script>
