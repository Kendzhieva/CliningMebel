<?php
session_start();
header('Content-Type: application/json');

// Проверка авторизации
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    echo json_encode(['success' => false, 'message' => 'Доступ запрещен']);
    exit;
}

// Получение ID преимущества
$id = $_POST['id'] ?? null;
$title = $_POST['title'] ?? '';
$description = $_POST['description'] ?? '';
$icon = $_POST['icon'] ?? '';

// Валидация данных
if (empty($title) || empty($description) || empty($icon)) {
    echo json_encode(['success' => false, 'message' => 'Все поля обязательны для заполнения']);
    exit;
}

// Загрузка текущих данных
$advantagesFile = '../data/advantages.json';
$advantages = json_decode(file_get_contents($advantagesFile), true);

if ($advantages === null) {
    $advantages = [];
}

// Обновление или добавление данных
if ($id !== null && isset($advantages[$id])) {
    // Редактирование существующего преимущества
    $advantages[$id] = [
        'title' => $title,
        'description' => $description,
        'icon' => $icon
    ];
} else {
    // Добавление нового преимущества
    $advantages[] = [
        'title' => $title,
        'description' => $description,
        'icon' => $icon
    ];
}

// Сохранение данных
if (file_put_contents($advantagesFile, json_encode($advantages, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE))) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'message' => 'Ошибка сохранения данных']);
}