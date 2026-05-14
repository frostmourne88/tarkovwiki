<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Escape from Tarkov Wiki - Снаряжение</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <link rel="icon" href="images/favi.png" type="image/png">
</head>
<body>
    <?php include 'functions.php'; ?>
    
    <?php
    $category = isset($_GET['category']) ? $_GET['category'] : 'armor';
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
                <h2>Снаряжение в Escape from Tarkov</h2>
                <p>Бронежилеты, шлемы, рюкзаки - правильный выбор снаряжения может спасти вам жизнь в суровых условиях Норвинской области.</p>
                
                <div class="setting-block">
                    <h3>О снаряжении</h3>
                    <p>В Escape from Tarkov представлено множество видов снаряжения: от легких разгрузок до тяжелых штурмовых бронежилетов. Каждый предмет имеет свои характеристики, класс защиты и влияет на мобильность персонажа.</p>
                </div>
            </section>

            <!-- Вкладки категорий -->
            <div class="category-tabs">
                <a href="?category=armor" class="category-tab <?php echo $category == 'armor' ? 'active' : ''; ?>">
                    <i class="fas fa-shield-alt"></i> БРОНЕЖИЛЕТЫ
                </a>
                <a href="?category=helmets" class="category-tab <?php echo $category == 'helmets' ? 'active' : ''; ?>">
                    <i class="fas fa-hard-hat"></i> ШЛЕМЫ
                </a>
                <a href="?category=backpacks" class="category-tab <?php echo $category == 'backpacks' ? 'active' : ''; ?>">
                    <i class="fas fa-shopping-bag"></i> РЮКЗАКИ
                </a>
            </div>

            <!-- Карточки товаров -->
            <?php if ($category == 'armor'): ?>
                <div class="products-grid">
                    <?php foreach ($armor as $item): ?>
                        <div class="product-card fade-in">
                            <div class="product-image">
                                <img src="<?php echo $item['image']; ?>" 
                                     alt="<?php echo $item['name']; ?>"
                                     onerror="this.style.display='none'; this.parentNode.innerHTML += '<span>🛡️</span>';">
                                <div class="product-type"><?php echo $item['type']; ?></div>
                                <div class="product-class"><?php echo $item['class']; ?></div>
                            </div>
                            <div class="product-content">
                                <div class="product-name"><?php echo $item['name']; ?></div>
                                <div class="product-details">
                                    <p>Материал: <span><?php echo $item['material']; ?></span></p>
                                    <p>Прочность: <span><?php echo $item['durability']; ?>%</span></p>
                                    <p>Скорость: <span><?php echo $item['movement_speed']; ?></span></p>
                                    <p>Поворот: <span><?php echo $item['turn_speed']; ?></span></p>
                                    <p>Вес: <span><?php echo $item['weight']; ?> кг</span></p>
                                    <p>Зоны: <span><?php echo $item['zones']; ?></span></p>
                                </div>
                                <div class="product-price"><?php echo formatPrice($item['price']); ?></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

            <?php elseif ($category == 'helmets'): ?>
                <div class="products-grid">
                    <?php foreach ($helmets as $item): ?>
                        <div class="product-card fade-in">
                            <div class="product-image">
                                <img src="<?php echo $item['image']; ?>" 
                                     alt="<?php echo $item['name']; ?>"
                                     onerror="this.style.display='none'; this.parentNode.innerHTML += '<span>⛑️</span>';">
                                <div class="product-type"><?php echo $item['type']; ?></div>
                                <div class="product-class"><?php echo $item['class']; ?></div>
                            </div>
                            <div class="product-content">
                                <div class="product-name"><?php echo $item['name']; ?></div>
                                <div class="product-details">
                                    <p>Материал: <span><?php echo $item['material']; ?></span></p>
                                    <p>Прочность: <span><?php echo $item['durability']; ?>%</span></p>
                                    <p>Слух: <span><?php echo $item['hearing']; ?></span></p>
                                    <p>Обзор: <span><?php echo $item['vision']; ?></span></p>
                                    <p>Вес: <span><?php echo $item['weight']; ?> кг</span></p>
                                    <p>Забрало: <span><?php echo $item['face_shield']; ?></span></p>
                                </div>
                                <div class="product-price"><?php echo formatPrice($item['price']); ?></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

            <?php elseif ($category == 'backpacks'): ?>
                <div class="products-grid">
                    <?php foreach ($backpacks as $item): ?>
                        <div class="product-card fade-in">
                            <div class="product-image">
                                <img src="<?php echo $item['image']; ?>" 
                                     alt="<?php echo $item['name']; ?>"
                                     onerror="this.style.display='none'; this.parentNode.innerHTML += '<span>🎒</span>';">
                                <div class="product-type"><?php echo $item['type']; ?></div>
                            </div>
                            <div class="product-content">
                                <div class="product-name"><?php echo $item['name']; ?></div>
                                <div class="product-details">
                                    <p>Вместимость: <span><?php echo $item['slots']; ?> ячеек</span></p>
                                    <p>Карманы: <span><?php echo $item['capacity']; ?></span></p>
                                    <p>Материал: <span><?php echo $item['material']; ?></span></p>
                                    <p>Вес: <span><?php echo $item['weight']; ?> кг</span></p>
                                    <p>Особенность: <span><?php echo $item['special']; ?></span></p>
                                </div>
                                <div class="product-price"><?php echo formatPrice($item['price']); ?></div>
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
                    &copy; 2023 Escape from Tarkov Wiki. Все права защищены. Battlestate Games является правообладателем Escape from Tarkov.
                </div>
            </div>
        </div>
    </footer>

    <script src="script.js"></script>
</body>
</html>