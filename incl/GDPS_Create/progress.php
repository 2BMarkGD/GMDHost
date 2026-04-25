<?php
session_start();
require 'config.php';  // Подключение к базе данных

// Проверка, авторизован ли пользователь
if (!isset($_SESSION['user_id'])) {
    header('HTTP/1.1 403 Forbidden');
    exit();
}

$user_id = $_SESSION['user_id'];

// Генерация уникального идентификатора для текущего процесса
$progress_file = 'progress/progress_' . $_SESSION['gdps_id'] . '.txt';

if (file_exists($progress_file)) {
    // Чтение прогресса из файла
    $progress = file_get_contents($progress_file);
    echo $progress;
} else {
    // Если файл не найден, вернуть 0%
    echo '0';
}
?>