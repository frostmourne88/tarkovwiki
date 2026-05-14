<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Escape from Tarkov Wiki - Карты</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <link rel="icon" href="images/favi.png" type="image/png">
</head>
<body>
    <?php include 'functions.php'; ?>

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
            <!-- Заголовок страницы -->
            <h2 class="page-title fade-in">Карты локаций</h2>

            <!-- Сетка с тремя картами -->
            <div class="maps-grid">
                <!-- Карта 1: Лес -->
                <div class="map-card fade-in">
                    <div class="map-image">
                        <img src="images/map1.png" 
                             alt="Лес"
                             onerror="this.src='https://via.placeholder.com/400x250/2a2a2a/667C3E?text=Forest'">
                        <div class="map-badge">Локация</div>
                        <div class="map-level">Уровень 1-5</div>
                    </div>
                    <div class="map-info">
                        <div class="map-name">Лес</div>
                        <div class="map-details">
                            <p>Размер: <span>4x4 км</span></p>
                            <p>Сложность: <span>Средняя</span></p>
                            <p>Ключевых точек: <span>12</span></p>
                            <p>Рекомендуемый уровень: <span>1-5</span></p>
                            <p>Боссы: <span>Штурман</span></p>
                        </div>
                    </div>
                </div>

                <!-- Карта 2: Завод -->
                <div class="map-card fade-in">
                    <div class="map-image">
                        <img src="images/map2.png" 
                             alt="Завод"
                             onerror="this.src='https://via.placeholder.com/400x250/2a2a2a/667C3E?text=Factory'">
                        <div class="map-badge">Локация</div>
                        <div class="map-level">Уровень 5-15</div>
                    </div>
                    <div class="map-info">
                        <div class="map-name">Завод</div>
                        <div class="map-details">
                            <p>Размер: <span>2x2 км</span></p>
                            <p>Сложность: <span>Высокая</span></p>
                            <p>Ключевых точек: <span>8</span></p>
                            <p>Рекомендуемый уровень: <span>5-15</span></p>
                            <p>Боссы: <span>Тагилла</span></p>
                        </div>
                    </div>
                </div>

                <!-- Карта 3: Развязка -->
                <div class="map-card fade-in">
                    <div class="map-image">
                        <img src="images/map3.png" 
                             alt="Развязка"
                             onerror="this.src='https://via.placeholder.com/400x250/2a2a2a/667C3E?text=Interchange'">
                        <div class="map-badge">Локация</div>
                        <div class="map-level">Уровень 10+</div>
                    </div>
                    <div class="map-info">
                        <div class="map-name">Развязка</div>
                        <div class="map-details">
                            <p>Размер: <span>3x3 км</span></p>
                            <p>Сложность: <span>Очень высокая</span></p>
                            <p>Ключевых точек: <span>15</span></p>
                            <p>Рекомендуемый уровень: <span>10+</span></p>
                            <p>Боссы: <span>Килла</span></p>
                        </div>
                    </div>
                </div>
            </div>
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