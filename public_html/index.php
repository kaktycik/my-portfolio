<?php 
session_start();


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Главная страница</title>

    <!-- Для всех страниц -->
    <link rel="stylesheet" href="styles/shared.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <!-- font-family: "Roboto", serif; -->

    <link rel="stylesheet" href="styles/index.css">
    <link rel="stylesheet" href="styles/rec_tovar.css">
</head>
<body class="body_color">
    
    <?php require_once 'blocks/header.php' ?>
    <main>
        <section class="hero">
            <div class="container">
                <div class="hero_content">
                    <h1>Добро пожаловать в GameShop24</h1>
                    <p>Ваш надежный источник игровых консолей и аксессуаров. Найдите идеальную игровую систему для незабываемых приключений!</p>
                    <a href="catalog.php" class="hero_button color_text back_color">Смотреть каталог</a>
                </div>
            </div>
        </section>

        <section class="why_us">
            <div class="container">
                <h2>Почему выбирают нас</h2>
                <div class="features">
                    <div class="feature_card back_color color_text border">
                        <div class="feature_icon">🎮</div>
                        <h3>Широкий ассортимент</h3>
                        <p>Огромный выбор консолей, игр и аксессуаров от ведущих производителей</p>
                    </div>
                                        
                    <div class="feature_card back_color color_text border">
                        <div class="feature_icon">💎</div>
                        <h3>Гарантия качества</h3>
                        <p>Только оригинальная продукция с официальной гарантией</p>
                    </div>
                    
                    <div class="feature_card back_color color_text border">
                        <div class="feature_icon">🎯</div>
                        <h3>Экспертная поддержка</h3>
                        <p>Наши специалисты помогут с выбором и ответят на все вопросы</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="categ_tov">
            <div class="container">
                <hr style="margin-bottom: 10px;">
                <h2 style="text-align: center;">Наш ассортимент</h2>
                <div class="cat_tov_content d-flex">                    
                    <a href="" class="cat_tov back_color color_text border">
                        <h2>- Xbox -</h2>
                    </a>
                    <a href="" class="cat_tov back_color color_text border">
                        <h2>- PlayStation -</h2>
                    </a>
                    <a href="" class="cat_tov back_color color_text border">
                        <h2>- Игры -</h2>
                    </a>
                    
                </div>
                <hr style="margin-top: 20px;">

            </div>
        </section>

        <section class="rec_tovar">
            <div class="container">
                <h2 style="text-align: center; margin-top: 20px;" class="rec_tovar_title">- Рекомендованные товары -</h2>

                <?php require_once 'blocks/rec_tovar.php' ?>
                <hr style="margin-top: 40px;">
            </div>
        </section>

        <section class="map">
            <div class="container">
                <div class="map_content d-flex">
                    <div class="adres_text back_color border color_text">
                        <h2>Мы находимся по следующим адресам:</h2><br>
                        <a href="https://go.2gis.com/HTaJN" target="_blank">- Сибирский переулок, 5а</a><br>
                        <a href="https://go.2gis.com/DSbvR" target="_blank">- ​Улица Чернышевского, 118а</a>
                    </div>
                    <div class="map_widget border">
                        <a class="dg-widget-link" href="http://2gis.ru/krasnoyarsk/profiles/70000001082131036,70000001087675698/center/92.91378021240236,56.02966293285146/zoom/13?utm_medium=widget-source&utm_campaign=firmsonmap&utm_source=bigMap">Посмотреть на карте Красноярска</a><script charset="utf-8" src="https://widgets.2gis.com/js/DGWidgetLoader.js"></script><script charset="utf-8">new DGWidgetLoader({"width":640,"height":300,"borderColor":"#a3a3a3","pos":{"lat":56.02966293285146,"lon":92.91378021240236,"zoom":13},"opt":{"city":"krasnoyarsk"},"org":[{"id":"70000001082131036"},{"id":"70000001087675698"}]});</script><noscript style="color:#c00;font-size:16px;font-weight:bold;">Виджет карты использует JavaScript. Включите его в настройках вашего браузера.</noscript>
                    </div>
                </div>
            </div>
        </section>

        

        <section class="form_email">
            <div class="container">
                <div class="subscription-form back_color border color_text">
                    <h2>Подписка на уведомления</h2>
                    <form action="" method="POST">
                        <input class="border" type="email" name="email" placeholder="Введите ваш email" required>
                        <div class="checkbox">
                            <input type="checkbox" class="border" required>
                            <label for="" style="margin-left: 10px;">Даю своё согласие на получение уведомлений на почту</label>
                        </div>
                        
                        <button class="color_text border" type="submit">Подписаться</button>
                    </form>
                    
                </div>
            </div>
        </section>

        

        




    </main>




    <?php 
    require_once 'blocks/change.php'
    ?>

    <?php require_once 'blocks/footer.php' ?>
    

    <script src="js/burger.js"></script>
    <script src="js/change.js"></script>
</body>
</html>