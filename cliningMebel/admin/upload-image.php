<?php
session_start();
header('Content-Type: application/json');

// Проверка авторизации
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    echo json_encode(['success' => false, 'message' => 'Доступ запрещен']);
    exit;
}

// Получение данных
$section = $_POST['section'] ?? '';
$field = $_POST['field'] ?? '';

if (empty($section) || empty($field)) {
    echo json_encode(['success' => false, 'message' => 'Не указан раздел или поле']);
    exit;
}

if (empty($_FILES['image']['name'])) {
    echo json_encode(['success' => false, 'message' => 'Файл не выбран']);
    exit;
}

$uploadDir = '../uploads/';
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}

$fileName = uniqid() . '_' . basename($_FILES['image']['name']);
$targetPath = $uploadDir . $fileName;

// Проверка типа файла
$allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
$fileType = mime_content_type($_FILES['image']['tmp_name']);

if (!in_array($fileType, $allowedTypes)) {
    echo json_encode(['success' => false, 'message' => 'Недопустимый тип файла. Разрешены только изображения.']);
    exit;
}

if (move_uploaded_file($_FILES['image']['tmp_name'], $targetPath)) {
    // Обновление данных в content.json
    $contentFile = '../data/content.json';
    $contentData = json_decode(file_get_contents($contentFile), true);
    
    if ($contentData === null) {
        $contentData = [];
    }
    
    $contentData[$section . '_' . $field] = 'uploads/' . $fileName;
    
    if (file_put_contents($contentFile, json_encode($contentData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE))) {
        echo json_encode(['success' => true, 'path' => 'uploads/' . $fileName]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Ошибка сохранения данных']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Ошибка загрузки изображения']);
}