<?php
// Начать сессию если еще не начата
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Очистить сессию
$_SESSION = array();

// Удалить куки сессии если существует
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Уничтожить сессию
session_destroy();

// Перенаправление
$redirect_url = "http://akbsoft.ru/tomiris/index.php";

// Проверка что мы еще можем отправлять заголовки
if (!headers_sent()) {
    header("Location: " . $redirect_url);
    exit;
} else {
    // JavaScript redirect как запасной вариант
    echo '<script type="text/javascript">';
    echo 'window.location.href = "' . $redirect_url . '";';
    echo '</script>';
    echo '<noscript>';
    echo '<meta http-equiv="refresh" content="0;url=' . $redirect_url . '" />';
    echo '</noscript>';
    exit;
}