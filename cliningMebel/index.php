<?php
// Загрузка данных из JSON-файлов с проверкой ошибок
function loadJsonData($filename, $default = []) {
    if (!file_exists($filename)) {
        return $default;
    }
    
    $json = file_get_contents($filename);
    $data = json_decode($json, true);
    
    if (json_last_error() !== JSON_ERROR_NONE) {
        return $default;
    }
    
    return $data;
}

// Загрузка данных
$contentData = loadJsonData('data/content.json', [
    'slogan_text' => 'Профессиональная химчистка мебели с гарантией качества. Вернем вашей мебели первоначальный вид!',
    'slogan_image' => 'images/cleaning-team.jpg',
    'services_intro' => 'Мы предлагаем полный спектр услуг по чистке мебели:',
    'services_list' => [
        'Химчистка диванов и кресел',
        'Чистка офисных кресел',
        'Удаление сложных пятен',
        'Антибактериальная обработка',
        'Чистка матрасов',
        'Защитная пропитка'
    ],
    'services_image' => 'images/cleaning-team.jpg',
    'collaboration_text' => 'Вместе мы добьёмся больших результатов и станем ещё ценнее для своих клиентов!',
    'contacts' => [
        '<strong>Москва, ул. Одесская, д. 2А</strong>',
        '<a href="tel:+79859662603">+7 (985) 966-26-03</a>',
        '<a href="mailto:az@zionagency.ru">az@zionagency.ru</a>',
        '<a href="https://zionagency.ru" target="_blank">zionagency.ru</a>'
    ],
    'qr_code' => 'images/qr-placeholder.png'
]);

$projectsData = loadJsonData('data/projects.json', []);
$advantagesData = loadJsonData('data/advantages.json', []);

// Проверка авторизации администратора
session_start();
$isAdmin = isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CliningMebel - Профессиональная чистка мебели</title>
    <link rel="stylesheet" href="./uploads/style.css">
    <?php if ($isAdmin): ?>
    <link rel="stylesheet" href="./uploads/admin-style.css">
    <script src="./uploads/admin.js" defer></script>
    <?php endif; ?>
</head>

<body>
<?php if ($isAdmin): ?>
    <!-- Блок для администратора -->
    <div class="admin-bar">
        <span>Режим администратора</span>
        <a href="admin/dashboard.php">Панель управления</a>
        <a href="admin/logout.php">Выйти</a>
    </div>
<?php else: ?>
    <!-- Хедер для обычных пользователей -->
    <header class="header">
        <div class="logo">
            <h1>CliningMebel</h1>
        </div>
        <nav class="navigation">
            <a href="#services" class="nav-link">Услуги</a>
            <a href="#advantages" class="nav-link">Преимущества</a>
            <a href="#projects" class="nav-link">Проекты</a>
            <a href="#contacts" class="nav-link">Контакты</a>
        </nav>
    </header>
<?php endif; ?>

    <main>
        <section id="slogan" class="slogan-section">
            <div class="slogan-content">
                <h2>Чистота вашей <p>мебели - <br>наша</p> забота</h2>
                <p><?php echo htmlspecialchars($contentData['slogan_text']); ?></p>
            </div>
            <div class="slogan-image">
                <?php $image = !empty($contentData['slogan_image']) ? htmlspecialchars($contentData['slogan_image']) : './uploads/images/cleaning-team.jpg'; ?>
                    <img src="<?php echo $image; ?>" alt="Профессиональная команда клинеров">
                <?php if ($isAdmin): ?>
                <div class="admin-overlay" data-section="slogan" data-field="image">
                    <button class="edit-btn">Изменить изображение</button>
                </div>
                <?php endif; ?>
            </div>
        </section>

        <section id="services" class="services-section">
            <div class="services-image">
                <?php 
                    $image = !empty($contentData['services_image']) ? htmlspecialchars($contentData['services_image']) : './uploads/images/cleaning-team.jpg'; ?>
                    <img src="<?php echo $image; ?>" alt="Чистка дивана">
                <?php if ($isAdmin): ?>
                <div class="admin-overlay" data-section="services" data-field="image">
                    <button class="edit-btn">Изменить изображение</button>
                </div>
                <?php endif; ?>
            </div>
            <div class="services-content">
                <h2>Наши услуги</h2>
                <p><?php echo htmlspecialchars($contentData['services_intro']); ?></p>
                <ul>
                    <?php foreach ($contentData['services_list'] as $service): ?>
                    <li><?php echo htmlspecialchars($service); ?></li>
                    <?php endforeach; ?>
                </ul>
                <?php if ($isAdmin): ?>
                <div class="admin-edit-text" data-section="services">
                    <button class="edit-btn">Редактировать текст</button>
                </div>
                <?php endif; ?>
            </div>
        </section>

        <section id="advantages" class="advantages-section">
            <h2>Наши преимущества</h2>
            <div class="advantages-grid">
                <?php if (is_array($advantagesData)): ?>
                <?php foreach ($advantagesData as $index => $advantage): ?>
                <div class="advantage-card">
                    <div class="advantage-card_svg">
                        <?php 
                        // Безопасный вывод SVG (лучше хранить только имя файла)
                        if (isset($advantage['icon'])) {
                            echo $advantage['icon'];
                        }
                        ?>
                    </div>
                    <h3><?php echo isset($advantage['title']) ? htmlspecialchars($advantage['title']) : ''; ?></h3>
                    <p><?php echo isset($advantage['description']) ? htmlspecialchars($advantage['description']) : ''; ?></p>
                    <?php if ($isAdmin): ?>
                    <div class="admin-overlay" data-type="advantage" data-id="<?php echo (int)$index; ?>">
                        <button class="edit-btn"><a href="https://akbsoft.ru/tomiris/admin/edit-advantage.php" class="button_link">Редактировать</a></button>
                    </div>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
                <?php endif; ?>
            </div>
            <?php if ($isAdmin): ?>
            <div class="admin-add-button">
                <button class="add-btn" data-type="advantage">+ Добавить преимущество</button>
            </div>
            <?php endif; ?>
        </section>

        <section id="projects" class="projects-section">
            <h2>Наши проекты</h2>
            <div class="projects-grid">
                <?php if (is_array($projectsData)): ?>
                <?php foreach ($projectsData as $index => $project): ?>
                <div class="project-card">
                    <img src="<?php echo isset($project['image']) ? htmlspecialchars($project['image']) : './uploads/images/cleaning-team.jpg'; ?>" alt="<?php echo isset($project['title']) ? htmlspecialchars($project['title']) : 'Проект'; ?>">
                    <h3><?php echo isset($project['title']) ? htmlspecialchars($project['title']) : ''; ?></h3>
                    <p><?php echo isset($project['description']) ? htmlspecialchars($project['description']) : ''; ?></p>
                    <?php if ($isAdmin): ?>
                    <div class="admin-overlay" data-type="project" data-id="<?php echo (int)$index; ?>">
                        <button class="edit-btn"><a href="https://akbsoft.ru/tomiris/admin/edit-project.php" class="button_link">Редактировать</a></button>
                        <button class="delete-btn" data-type="project" data-id="<?php echo (int)$index; ?>">Удалить</button>
                    </div>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
                <?php endif; ?>
            </div>
            <?php if ($isAdmin): ?>
            <div class="admin-add-button">
                <button class="add-btn" data-type="project">+ Добавить проект</button>
            </div>
            <?php endif; ?>
        </section>

        <section id="contacts" class="contacts-section">
            <h2>Давайте сотрудничать</h2>
            <div class="contacts-content">
                <div class="contact-info">
                    <h6 class="collaboration-text"><?php echo htmlspecialchars($contentData['collaboration_text']); ?></h6>

                    <div class="contact-details">
                        <h3>Как с нами связаться?</h3>
                        <?php if (is_array($contentData['contacts'])): ?>
                        <?php foreach ($contentData['contacts'] as $contact): ?>
                        <div class="contact-item">
                            <?php echo $contact; // Здесь HTML, поэтому не экранируем ?>
                        </div>
                        <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                    <?php if ($isAdmin): ?>
                    <div class="admin-edit-text" data-section="contacts">
                        <button class="edit-btn">Редактировать контакты</button>
                    </div>
                    <?php endif; ?>
                </div>

                <div class="qr-code">
                    <h3>Отсканируй QR-код!</h3>
                    <div class="qr-placeholder">
                        <img src="<?php echo htmlspecialchars($contentData['qr_code']); ?>" alt="QR код">
                        <?php if ($isAdmin): ?>
                        <div class="admin-overlay" data-section="contacts" data-field="qr_code">
                            <button class="edit-btn">Изменить QR-код</button>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer class="footer">
        <p>© 2025 <a href="https://akbsoft.ru/tomiris/admin/login.php">CliningMebel</a>. Все права защищены. Tomi ~ Tiki_Toki</p>
    </footer>

    <!-- Модальное окно для редактирования -->
    <?php if ($isAdmin): ?>
    <div id="editModal" class="modal">
        <div class="modal-content">
            <span class="close">&times;</span>
            <h2 id="modalTitle">Редактирование</h2>
            <div id="modalBody"></div>
        </div>
    </div>
    <?php endif; ?>

    <script>
        // Плавная прокрутка к разделам
        document.querySelectorAll('.nav-link').forEach(link => {
            link.addEventListener('click', function (e) {
                e.preventDefault();
                const targetId = this.getAttribute('href');
                const targetElement = document.querySelector(targetId);
                if (targetElement) {
                    window.scrollTo({
                        top: targetElement.offsetTop - 80,
                        behavior: 'smooth'
                    });
                }
            });
        });
    </script>
</body>
</html>



