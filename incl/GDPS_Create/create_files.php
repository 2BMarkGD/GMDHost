<?php
session_start();
require '../config/config.php';

// Проверка авторизации пользователя
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

$currentUserId = $_SESSION['user_id'];

// Получение gdpsid из URL
$gdpsid = isset($_GET['gdpsid']) ? intval($_GET['gdpsid']) : 0;

if ($gdpsid <= 0) {
    die('Некорректный ID GDPS.');
}

// Получение ID пользователя из сеанса
session_start();
$user_id = isset($_SESSION['user_id']) ? intval($_SESSION['user_id']) : 0;

if ($user_id <= 0) {
    die('Пользователь не авторизован.');
}

// Проверка существования GDPS и соответствие пользователю
$sql = "SELECT user_id, db_name FROM gdps_list WHERE id = ?";
$stmt = $connection->prepare($sql);
$stmt->bind_param('i', $gdpsid);
$stmt->execute();
$result = $stmt->get_result();
$gdps = $result->fetch_assoc();

if (!$gdps) {
    die('GDPS не найден.');
}

$gdps_user_id = $gdps['user_id'];
$db_name = $gdps['db_name'];

if ($user_id !== $gdps_user_id) {
    die('У вас нет прав на управление этой GDPS.');
}

// Проверка наличия действия в POST-запросе
$action = isset($_POST['action']) ? $_POST['action'] : '';

if ($action === 'panel') {
    header('Location: ../panel/panel.php');
    exit;
} elseif ($action === 'gdps') {
    // Поиск ссылки и Warn из POST-запроса
    $os = '';
    $link = '';
    $warn = '0'; // Значение по умолчанию для Warn

    foreach ($_POST as $key => $value) {
        if (strpos($key, '_link') !== false) {
            // Извлечение ОС из ключа
            $os = str_replace('_link', '', $key);
            $link = $value;
        }
        if (strpos($key, '_warn') !== false) {
            $warn = $value;
        }
    }

    // Отладка - выводим полученные данные
    echo '<pre>';
    echo 'Полученные данные POST: ';
    print_r($_POST);
    echo 'OS: ' . htmlspecialchars($os, ENT_QUOTES, 'UTF-8') . "\n";
    echo 'Link: ' . htmlspecialchars($link, ENT_QUOTES, 'UTF-8') . "\n";
    echo 'Warn: ' . htmlspecialchars($warn, ENT_QUOTES, 'UTF-8') . "\n";
    echo '</pre>';

    // Проверка наличия данных
    if (empty($os) || empty($link)) {
        // Если данные отсутствуют, перенаправление на страницу GDPS
        $db_name_digits = preg_replace('/\D/', '', $db_name);
        $redirect_url = '../panel/gdps/' . urlencode($db_name_digits) . '/index.php';
        header('Location: ' . $redirect_url);
        exit;
    }

    // Создание директории для GDPS, если не существует
    $gdps_folder = __DIR__ . '../panel/gdps/' . preg_replace('/\D/', '', $db_name);
    if (!file_exists($gdps_folder)) {
        mkdir($gdps_folder, 0777, true);
    }

    // Определение пути для файла
    $file_path = $gdps_folder . '../panel/download/';
    if (!file_exists($file_path)) {
        mkdir($file_path, 0777, true);
    }

    // Создание файлов
    $files = [
        strtolower($os) . '.txt' => $link,
        strtolower($os) . '_warn.txt' => $warn ? '1' : ''
    ];

    foreach ($files as $file_name => $content) {
        if ($content === '') {
            echo 'Пропущен файл: ' . htmlspecialchars($file_name, ENT_QUOTES, 'UTF-8') . ' (пустое содержание)';
            continue;
        }
        file_put_contents($file_path . $file_name, $content);
    }

    // Формирование ссылки для перенаправления
    $redirect_url = '../panel/gdps/' . urlencode(preg_replace('/\D/', '', $db_name)) . '/index.php';
    header('Location: ' . $redirect_url);
    exit;
}

$connection->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Выбор страницы</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #121212;
            color: #e0e0e0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .container {
            width: 80%;
            max-width: 800px;
            padding: 20px;
            background: #1f1f1f;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.5);
            text-align: center;
        }
        button {
            background-color: #6200ea;
            color: #ffffff;
            border: none;
            padding: 12px 24px;
            font-size: 18px;
            cursor: pointer;
            border-radius: 8px;
            transition: background-color 0.3s ease, transform 0.2s ease;
            margin: 10px;
        }
        button:hover {
            background-color: #3700b3;
        }
        button:active {
            transform: scale(0.98);
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Выберите, куда перейти:</h1>
        <form method="post">
            <button type="submit" name="action" value="panel">Перейти в Панель Управления</button>
            <button type="submit" name="action" value="gdps">Перейти на страницу GDPS</button>
        </form>
    </div>
</body>
</html>