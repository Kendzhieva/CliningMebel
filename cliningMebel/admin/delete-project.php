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
$projectsFile = '../data/projects.json';
$projects = json_decode(file_get_contents($projectsFile), true);

if ($projects === null || !isset($projects[$id])) {
    echo json_encode(['success' => false, 'message' => 'Элемент не найден']);
    exit;
}

// Удаление элемента
array_splice($projects, $id, 1);

// Сохранение данных
if (file_put_contents($projectsFile, json_encode($projects, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE))) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'message' => 'Ошибка сохранения данных']);
}