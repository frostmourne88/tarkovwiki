<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Escape from Tarkov Wiki - Оружие и патроны</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <link rel="icon" href="images/favi.png" type="image/png">
</head>
<body>
    <?php include 'functions.php'; ?>
    
    <?php
    $category = isset($_GET['category']) ? $_GET['category'] : 'weapons';
    ?>

    <div class="container">
        <!-- Шапка -->
        <header class="fade-in">
            <div class="logo">
                <img src="images/Site-logo.jpg" alt="EFT Wiki" class="footer-icon">
            </div>
            
            <nav class="main-nav">
                <a href="index.php" class="nav-item">ГЛАВНОЕ</a>
                <a href="gun.php" class="nav-item">ОРУЖИЕ, ПАТРОНЫ</a>
                <a href="snar.php" class="nav-item">СНАРЯЖЕНИЕ</a>
                <a href="maps.php" class="nav-item">КАРТЫ</a>
            </nav>
        </header>

        <main class="main-content">
            <!-- Приветственная секция -->
            <section class="welcome-section fade-in">
                <h2>Оружие и патроны в Escape from Tarkov</h2>
                <p>Подробная информация об оружии и боеприпасах, доступных в игре. Характеристики, калибры, цены и рекомендации по использованию.</p>
                
                <div class="setting-block">
                    <h3>Оружейная система</h3>
                    <p>В Escape from Tarkov реализована уникальная система кастомизации оружия. Вы можете менять практически любые компоненты: стволы, приклады, цевья, прицелы и многое другое.</p>
                </div>
            </section>

            <!-- Вкладки категорий -->
            <div class="category-tabs">
                <a href="?category=weapons" class="category-tab <?php echo $category == 'weapons' ? 'active' : ''; ?>">
                    <i class="fas fa-gun"></i> ОРУЖИЕ
                </a>
                <a href="?category=ammo" class="category-tab <?php echo $category == 'ammo' ? 'active' : ''; ?>">
                    <i class="fas fa-bomb"></i> ПАТРОНЫ
                </a>
            </div>

            <!-- Карточки товаров -->
            <?php if ($category == 'weapons'): ?>
                <div class="products-grid">
                    <?php foreach ($weapons as $weapon): ?>
                        <div class="product-card fade-in">
                            <div class="product-image">
                                <img src="<?php echo $weapon['image']; ?>" 
                                     alt="<?php echo $weapon['name']; ?>"
                                     onerror="this.style.display='none'; this.parentNode.innerHTML += '<span>🔫</span>';">
                                <div class="product-type"><?php echo $weapon['type']; ?></div>
                            </div>
                            <div class="product-content">
                                <div class="product-name"><?php echo $weapon['name']; ?></div>
                                <div class="product-details">
                                    <p>Калибр: <span><?php echo $weapon['caliber']; ?></span></p>
                                    <p>Магазин: <span><?php echo $weapon['magazine']; ?></span></p>
                                    <p>Темп стрельбы: <span><?php echo $weapon['fire_rate']; ?> выстр/мин</span></p>
                                    <p>Эргономика: <span><?php echo $weapon['ergonomics']; ?></span></p>
                                    <p>Дальность: <span><?php echo $weapon['effective_range']; ?> м</span></p>
                                </div>
                                <div class="product-price"><?php echo formatPrice($weapon['price']); ?></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="products-grid">
                    <?php foreach ($ammo as $round): ?>
                        <div class="product-card fade-in">
                            <div class="product-image">
                                <img src="<?php echo $round['image']; ?>" 
                                     alt="<?php echo $round['name']; ?>"
                                     onerror="this.style.display='none'; this.parentNode.innerHTML += '<span>🧨</span>';">
                                <div class="product-type"><?php echo $round['type']; ?></div>
                            </div>
                            <div class="product-content">
                                <div class="product-name"><?php echo $round['name']; ?></div>
                                <div class="product-details">
                                    <p>Урон: <span><?php echo $round['damage']; ?></span></p>
                                    <p>Пробитие: <span><?php echo $round['penetration']; ?></span></p>
                                    <p>Скорость: <span><?php echo $round['velocity']; ?> м/с</span></p>
                                    <p>Упаковка: <span><?php echo $round['pack_size']; ?> шт</span></p>
                                    <p>Точность: <span><?php echo $round['accuracy']; ?></span></p>
                                </div>
                                <div class="product-price"><?php echo formatPrice($round['price']); ?> <span class="price-rub">за шт.</span></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </main>
    </div>

    <!-- Подвал -->
    <footer class="fade-in">
        <div class="container">
            <div class="footer-content">
                <div class="footer-top">
                    <div class="footer-logo">Escape from Tarkov Wiki</div>
                    <div class="footer-links">
                        <a href="#">О проекте</a>
                    </div>
                </div>
                <div class="copyright">
                    &copy; 2023 Escape from Tarkov Wiki. Все права защищены. Battlestate Games является правообладателем.
                </div>
            </div>
        </div>
    </footer>

    <script src="script.js"></script>
</body>
</html>