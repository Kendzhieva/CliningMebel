<?php
session_start();
header('Content-Type: application/json');

// Проверка авторизации
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    echo json_encode(['success' => false, 'message' => 'Доступ запрещен']);
    exit;
}

// Получение данных
$id = $_POST['id'] ?? null;
$title = $_POST['title'] ?? '';
$description = $_POST['description'] ?? '';

// Валидация данных
if (empty($title) || empty($description)) {
    echo json_encode(['success' => false, 'message' => 'Все поля обязательны для заполнения']);
    exit;
}

// Загрузка файла изображения, если он был отправлен
$imagePath = null;
if (!empty($_FILES['image']['name'])) {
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
        $imagePath = 'uploads/' . $fileName;
    } else {
        echo json_encode(['success' => false, 'message' => 'Ошибка загрузки изображения']);
        exit;
    }
}

// Загрузка текущих данных
$projectsFile = '../data/projects.json';
$projects = json_decode(file_get_contents($projectsFile), true);

if ($projects === null) {
    $projects = [];
}

// Обновление данных
if ($id !== null && isset($projects[$id])) {
    // Редактирование существующего проекта
    if ($imagePath) {
        $projects[$id]['image'] = $imagePath;
    }
    $projects[$id]['title'] = $title;
    $projects[$id]['description'] = $description;
} else {
    // Добавление нового проекта
    $newProject = [
        'title' => $title,
        'description' => $description,
        'image' => $imagePath ?: '../uploads/images/cleaning-team.jpg'
    ];
    $projects[] = $newProject;
}

// Сохранение данных
if (file_put_contents($projectsFile, json_encode($projects, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE))) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'message' => 'Ошибка сохранения данных']);
}