<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Escape from Tarkov Wiki - Главная</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <script src="https://unpkg.com/vue@3/dist/vue.global.js"></script>
    <link rel="icon" href="images/favi.png" type="image/png">
</head>
<body>
    <?php include 'functions.php'; ?>
    
    <div class="container" id="app">
        <!-- Шапка -->
        <header class="fade-in">
            <div class="logo">
                <img src="images/Site-logo.jpg" alt="EFT Wiki" class="footer-icon">
            </div>
            
            <!-- Навигация -->
            <nav class="main-nav">
                <a href="index.php" class="nav-item">ГЛАВНОЕ</a>
                <a href="gun.php" class="nav-item">ОРУЖИЕ, ПАТРОНЫ</a>
                <a href="snar.php" class="nav-item">СНАРЯЖЕНИЕ</a>
                <a href="maps.php" class="nav-item">КАРТЫ</a>
            </nav>
        </header>

        <!-- Основной контент -->
        <main class="main-content">
            <!-- Приветственная секция -->
            <section class="welcome-section fade-in">
                <h2>Добро пожаловать на русскую wiki по Escape from Tarkov</h2>
                <p>Здесь вы найдете много полезной информации, которая поможет вам более эффективно выживать на просторах Норвинской области.</p>
                
                <div class="setting-block">
                    <h3>Сеттинг</h3>
                    <p>«Escape from Tarkov» (с англ. — «Побег из Таркова») — хардкорная сюжетная многопользовательская ролевая онлайн-игра от первого лица, разработанная компанией Battlestate Games (г. Санкт-Петербург), сочетающая в себе жанры FPS, боевого симулятора и RPG с MMO элементами.</p>
                </div>
            </section>
            
            <!-- СЕТКА БЛОКОВ -->
            <div class="sections-grid">
                <!-- БЛОК 1: ГЛАВНОЕ -->
                <div class="unified-section fade-in">
                    <div class="section-header">
                        <i class="fas fa-map-marked-alt"></i>
                        <h3>Главное</h3>
                    </div>
                    <div class="section-content">
                        <div class="main-items">
                            <div class="main-column">
                                <ul>
                                    <li v-for="item in mainItems.slice(0,2)" :key="item.name">
                                        <a :href="item.link">{{ item.name }}</a>
                                    </li>
                                </ul>
                            </div>
                            <div class="main-column">
                                <ul>
                                    <li v-for="item in mainItems.slice(2,4)" :key="item.name">
                                        <a :href="item.link">{{ item.name }}</a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- БЛОК 2: ОРУЖИЕ, ПАТРОНЫ, СНАРЯЖЕНИЕ -->
                <div class="unified-section fade-in">
                    <div class="section-header">
                        <i class="fas fa-shield-alt"></i>
                        <h3>ОРУЖИЕ, ПАТРОНЫ, СНАРЯЖЕНИЕ</h3>
                    </div>
                    <div class="section-content">
                        <div class="weapons-grid">
                            <div class="weapons-column">
                                <ul>
                                    <li v-for="item in weaponsItems.slice(0,2)" :key="item.name">
                                        <a :href="item.link">{{ item.name }}</a>
                                    </li>
                                </ul>
                            </div>
                            <div class="weapons-column">
                                <ul>
                                    <li v-for="item in weaponsItems.slice(2,4)" :key="item.name">
                                        <a :href="item.link">{{ item.name }}</a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- БЛОК 3: ПОСЛЕДНИЕ ВИДЕО -->
                <div class="unified-section video-section-side fade-in">
                    <div class="section-header">
                        <i class="fas fa-play-circle"></i>
                        <h3>Последние видео</h3>
                    </div>
                    <div class="section-content">
                        <a :href="video.link" target="_blank" class="video-link-wrapper">
                            <div class="video-item">
                                <div class="video-icon">
                                    <i class="fas fa-play"></i>
                                </div>
                                <div class="video-info">
                                    <h4>{{ video.title }}</h4>
                                    <p>{{ video.description }}</p>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>

                        <!-- БЛОК 4: ПАТЧ -->
                <div class="unified-section patch-section fade-in">
                    <div class="section-header">
                        <i class="fas fa-code-branch"></i>
                        <h3>PATCH 0.4.2</h3>
                    </div>
                    <div class="section-content">
                        <div class="patch-header">
                            <h4>EVENT DUBAK</h4>
                        </div>
                        <ul class="patch-list">
                            <p>Следите за обновлением DUBAC на официальном сайте разработчиков Escape from Tarkov: Battlestate Games</p>
                        </ul>
                    </div>
                </div>
            </div>
        </main>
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

    <!-- VUE СКРИПТ -->
    <script>
        const { createApp, ref } = Vue;

        const app = createApp({
            setup() {
                const navItems = ref([
                    { name: 'ГЛАВНОЕ', link: 'index.php', active: true },
                    { name: 'ОРУЖИЕ, ПАТРОНЫ', link: 'gun.php', active: false },
                    { name: 'СНАРЯЖЕНИЕ', link: 'snar.php', active: false },
                    { name: 'КАРТЫ', link: 'maps.php', active: false }
                ]);

                const mainItems = ref([
                    { name: 'Локации', link: 'maps.php' },
                    { name: 'Карты', link: 'maps.php' },
                    { name: 'Управление', link: 'https://yandex.ru/video/preview/6879830094527380549' },
                    { name: 'Системные требования', link: 'https://escapefromtarkov.fandom.com/ru/wiki/Системные_требования' }
                ]);

                const weaponsItems = ref([
                    { name: 'ОРУЖИЕ', link: 'gun.php' },
                    { name: 'ПАТРОНЫ', link: 'gun.php?category=ammo' },
                    { name: 'БРОНЯ', link: 'snar.php?category=armor' },
                    { name: 'ШЛЕМЫ', link: 'snar.php?category=helmets' }
                ]);

                const video = ref({
                    title: 'Escape from Tarkov: Arena - 0.4.2 Trailer',
                    description: 'Патч 0.4.2 - новый контент',
                    link: 'https://yandex.ru/video/preview/7540593480781279352'
                });

                const setActiveNav = (index) => {
                    navItems.value.forEach((item, i) => {
                        item.active = i === index;
                    });
                };

                return {
                    navItems,
                    mainItems,
                    weaponsItems,
                    video,
                    setActiveNav
                };
            }
        });

        app.mount('#app');
    </script>
</body>
</html>