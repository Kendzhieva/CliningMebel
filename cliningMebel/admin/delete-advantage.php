<?php
session_start();
header('Content-Type: application/json');

// Проверка авторизации
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    echo json_encode(['success' => false, 'message' => 'Доступ запрещен']);
    exit;
}

// Получение данных
$input = json_decode(file_get_contents('php://input'), true);
$id = $input['id'] ?? null;

if ($id === null) {
    echo json_encode(['success' => false, 'message' => 'Не указан ID']);
    exit;
}

// Загрузка текущих данных
$advantagesFile = '../data/advantages.json';
$advantages = json_decode(file_get_contents($advantagesFile), true);

if ($advantages === null || !isset($advantages[$id])) {
    echo json_encode(['success' => false, 'message' => 'Элемент не найден']);
    exit;
}

// Удаление элемента
array_splice($advantages, $id, 1);

// Сохранение данных
if (file_put_contents($advantagesFile, json_encode($advantages, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE))) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'message' => 'Ошибка сохранения данных']);
}