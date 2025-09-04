<?php
session_start();
header('Content-Type: application/json');

// Проверка авторизации
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    echo json_encode(['success' => false, 'message' => 'Доступ запрещен']);
    exit;
}

// Загрузка данных
$contentFile = '../data/content.json';
if (!file_exists($contentFile)) {
    echo json_encode([]);
    exit;
}

$contentData = json_decode(file_get_contents($contentFile), true);
echo json_encode($contentData);