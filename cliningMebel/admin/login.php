<?php
session_start();

// Фиксированные учетные данные
define('ADMIN_USERNAME', 'admin');
define('ADMIN_PASSWORD', 'password123'); // Замените на свой пароль

// Проверка авторизации
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header('Location: dashboard.php');
    exit;
}

// Обработка формы входа
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    
    if ($username === ADMIN_USERNAME && $password === ADMIN_PASSWORD) {
        $_SESSION['admin_logged_in'] = true;
        header('Location: dashboard.php');
        exit;
    } else {
        $error = 'Неверное имя пользователя или пароль';
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Вход в панель управления - CliningMebel</title>
    <link rel="stylesheet" href="../uploads/admin-style.css">
</head>
<body>
    <div class="login-container">
        <h2>Вход в панель управления</h2>
        
        <?php if (isset($error)): ?>
        <div style="color: red; margin-bottom: 20px; text-align: center;">
            <?php echo $error; ?>
        </div>
        <?php endif; ?>
        
        <form method="POST">
            <div class="form-group">
                <label for="username">Имя пользователя</label>
                <input type="text" id="username" name="username" required>
            </div>
            
            <div class="form-group">
                <label for="password">Пароль</label>
                <input type="password" id="password" name="password" required>
            </div>
            
            <div class="form-actions">
                <button type="submit" class="button_login">Войти</button>
            </div>
        </form>
    </div>
</body>
</html>