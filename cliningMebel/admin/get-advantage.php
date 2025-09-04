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
$advantagesFile = '../data/advantages.json';
$advantages = json_decode(file_get_contents($advantagesFile), true);

if ($advantages === null || !isset($advantages[$id])) {
    echo json_encode(['success' => false, 'message' => 'Элемент не найден']);
    exit;
}

echo json_encode($advantages[$id]);