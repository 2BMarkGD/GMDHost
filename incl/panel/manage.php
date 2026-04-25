<?php
session_start();

// Проверка авторизации
if (!isset($_SESSION['user_id'])) {
    echo "Доступ запрещен. Вам необходимо войти.";
    exit();
}

// Получение значения dbname из параметров запроса
if (!isset($_GET['dbname']) || empty($_GET['dbname'])) {
    die("Ошибка: Не указан dbname.");
}

$gdps_number = $_GET['dbname'];
$config_path = "../$gdps_number/config/connection.php";

// Отладочная информация
echo "<p>Проверка файла конфигурации: $config_path</p>";

if (!file_exists($config_path)) {
    die("Файл конфигурации не найден: $config_path");
}

// Подключение к файлу конфигурации
include $config_path;

// Отладочная информация
echo "<p>Файл конфигурации подключен.</p>";

// Подключение к базе данных
$connection = new mysqli($servername, $username, $password, $dbname);

// Отладочная информация
if ($connection->connect_error) {
    die("Ошибка подключения: " . $connection->connect_error);
}

echo "<p>Подключение к базе данных успешно.</p>";

// Получение информации о текущем пользователе
$user_id = $_SESSION['user_id'];
$query = $connection->prepare("SELECT id FROM users WHERE id = ?");
if ($query === false) {
    die("Ошибка подготовки запроса: " . $connection->error);
}
$query->bind_param('i', $user_id);
$query->execute();
$user_result = $query->get_result();

if ($user_result->num_rows === 0) {
    echo "Доступ запрещен. Пользователь не найден.";
    exit();
}

// Проверка прав доступа: создатель GDPS
$gdps_query = $connection->prepare("
    SELECT * FROM gdps_list
    WHERE user_id = ?
");
if ($gdps_query === false) {
    die("Ошибка подготовки запроса: " . $connection->error);
}
$gdps_query->bind_param('i', $user_id);
$gdps_query->execute();
$gdps_result = $gdps_query->get_result();

if ($gdps_result->num_rows === 0) {
    echo "Доступ запрещен. Вам необходимо быть создателем GDPS.";
    exit();
}

// Получение статистики
$queryLevels = $connection->query("SELECT COUNT(*) as count FROM levels");
$totalLevels = $queryLevels->fetch_assoc()['count'];

$queryAccComments = $connection->query("SELECT COUNT(*) as count FROM acccomments");
$totalAccComments = $queryAccComments->fetch_assoc()['count'];

$queryComments = $connection->query("SELECT COUNT(*) as count FROM comments");
$totalComments = $queryComments->fetch_assoc()['count'];

$queryUsers = $connection->query("SELECT COUNT(*) as count FROM users");
$totalUsers = $queryUsers->fetch_assoc()['count'];

$querySongs = $connection->query("SELECT COUNT(*) as count FROM songs");
$totalSongs = $querySongs->fetch_assoc()['count'];

$connection->close();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Инструменты управления GDPS</title>
    <style>
        body {
            background-color: #1e1e1e;
            color: #ffffff;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 20px;
        }
        h1 {
            font-size: 36px;
            font-weight: 600;
            margin-bottom: 20px;
            background: linear-gradient(90deg, #00c6ff, #0072ff);
            -webkit-background-clip: text;
            color: transparent;
        }
        ul {
            list-style: none;
            padding: 0;
        }
        ul li {
            margin-bottom: 10px;
        }
        a {
            color: #ffffff;
            text-decoration: none;
            background-color: #0072ff;
            padding: 10px 20px;
            border-radius: 20px;
            display: inline-block;
            transition: background-color 0.3s, transform 0.3s;
        }
        a:hover {
            background-color: #00c6ff;
            transform: translateY(-3px);
        }
        .dashboard-link {
            display: inline-block;
            margin-bottom: 40px;
            padding: 15px 30px;
            font-size: 18px;
            background-color: #28a745;
            border-radius: 30px;
            text-transform: uppercase;
            transition: transform 0.3s, box-shadow 0.3s;
        }
        .dashboard-link:hover {
            background-color: #218838;
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 200, 83, 0.4);
        }
        .metric-item {
            margin-bottom: 10px;
            font-size: 18px;
            color: #ffffff;
        }
        .metric-label {
            font-weight: bold;
            color: #00c6ff;
        }
        .metric-value {
            color: #ffffff;
        }
        .tools-section {
            margin-top: 20px;
        }
        .tools-section h2 {
            font-size: 24px;
            margin-bottom: 15px;
            color: #00c6ff;
        }
        .tools-section button {
            background-color: #0072ff;
            color: #ffffff;
            border: none;
            padding: 10px 20px;
            border-radius: 20px;
            font-size: 16px;
            cursor: pointer;
            margin: 5px;
            transition: background-color 0.3s, transform 0.3s;
        }
        .tools-section button:hover {
            background-color: #00c6ff;
            transform: translateY(-3px);
        }
    </style>
</head>
<body>

<a href="../dashboard" class="dashboard-link">Перейти на панель управления</a>

<h1>Инструменты управления GDPS:</h1>
<ul>
    <li><a href="tools/settings_chests.php">Настройки сундуков</a></li>
    <li><a href="tools/give_moderator.php">Дать Модератора</a></li>
    <li><a href="tools/settings_quests.php">Настройки квестов</a></li>
    <li><a href="tools/daily_settings.php">Настройка Daily</a></li>
    <li><a href="tools/weekly_settings.php">Настройка Weekly</a></li>
    <li><a href="tools/event_settings.php">Настройки Event</a></li>
</ul>

<h1>Информация о GDPS:</h1>
<p class="metric-item"><span class="metric-label">Всего аккаунтов:</span> <span class="metric-value"><?php echo $totalUsers; ?></span></p>
<p class="metric-item"><span class="metric-label">Количество комментариев под аккаунтом:</span> <span class="metric-value"><?php echo $totalAccComments; ?></span></p>
<p class="metric-item"><span class="metric-label">Количество уровней:</span> <span class="metric-value"><?php echo $totalLevels; ?></span></p>
<p class="metric-item"><span class="metric-label">Количество комментариев под уровнем:</span> <span class="metric-value"><?php echo $totalComments; ?></span></p>
<p class="metric-item"><span class="metric-label">Количество песен на GDPS:</span> <span class="metric-value"><?php echo $totalSongs; ?></span></p>

</body>
</html>