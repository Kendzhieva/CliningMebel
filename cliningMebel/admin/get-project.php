<?php
session_start();
header('Content-Type: application/json');

// Проверка авторизации
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    echo json_encode(['success' => false, 'message' => 'Доступ запрещен']);
    exit;
}

// Получение ID
$id = $_GET['id'] ?? null;

if ($id === null) {
    echo json_encode(['success' => false, 'message' => 'Не указан ID']);
    exit;
}

// Загрузка данных
$projectsFile = '../data/projects.json';
$projects = json_decode(file_get_contents($projectsFile), true);

if ($projects === null || !isset($projects[$id])) {
    echo json_encode(['success' => false, 'message' => 'Элемент не найден']);
    exit;
}

echo json_encode($projects[$id]);