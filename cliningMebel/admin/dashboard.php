<?php
session_start();

// Проверка авторизации
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Панель управления - CliningMebel</title>
    <link rel="stylesheet" href="../uploads/admin-style.css">
</head>
<body>
    <div class="admin-bar">
        <span>Панель управления</span>
        <a href="../index.php">Вернуться на сайт</a>
        <a href="logout.php">Выйти</a>
    </div>
    
    <div style="padding: 20px 5%; margin-top: 60px;">
        <h1>Панель управления CliningMebel</h1>
        
        <div class="dashboard-menu">
            <div class="dashboard-card">
                <h3>Редактирование контента</h3>
                <p>Изменение текстовых блоков на сайте</p>
                <a href="../index.php" class="edit-btn">Перейти к редактированию</a>
            </div>
            
            <div class="dashboard-card">
                <h3>Управление преимуществами</h3>
                <p>Добавление, редактирование и удаление преимуществ</p>
                <a href="../index.php#advantages" class="edit-btn">Перейти к редактированию</a>
            </div>
            
            <div class="dashboard-card">
                <h3>Управление проектами</h3>
                <p>Добавление, редактирование и удаление проектов</p>
                <a href="../index.php#projects" class="edit-btn">Перейти к редактированию</a>
            </div>
            
            <div class="dashboard-card">
                <h3>Управление изображениями</h3>
                <p>Замена изображений на сайте</p>
                <a href="../index.php" class="edit-btn">Перейти к редактированию</a>
            </div>
        </div>
    </div>
</body>
</html>