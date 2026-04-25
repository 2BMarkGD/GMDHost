<?php
// Подключение к базе данных
require '../../config.php';

// Получение имени текущей директории, где расположен скрипт
$currentDir = basename(__DIR__);

// Получение данных из базы данных
$sql = "SELECT gdps_name, db_name FROM gdps_list";
$result = $connection->query($sql);

if (!$result) {
    die("Ошибка запроса: " . $connection->error);
}

$gdpsList = [];
while ($row = $result->fetch_assoc()) {
    // Извлечение чисел из db_name
    $dbNumber = preg_replace('/\D/', '', $row['db_name']);
    $gdpsList[$dbNumber] = $row['gdps_name'];
}

// Извлечение чисел из текущей директории
$currentNumber = preg_replace('/\D/', '', $currentDir);

// Проверка, есть ли соответствие для текущей директории
$displayName = isset($gdpsList[$currentNumber])
    ? $gdpsList[$currentNumber] . ' (' . $currentDir . ')'
    : $currentDir; // Или другой текст, если нет соответствия

// Функция для чтения содержимого файла
function getDownloadLink($file) {
    $filePath = __DIR__ . '/download/' . $file;
    return file_exists($filePath) ? file_get_contents($filePath) : '#'; // Если файл не найден, возвращаем ссылку по умолчанию
}

// Получение ссылок для скачивания
$androidLink = getDownloadLink('android.txt');
$windowsLink = getDownloadLink('windows.txt');
$toolsLink = getDownloadLink('tools.txt');
$iosLink = getDownloadLink('ios.txt');
$linuxLink = getDownloadLink('linux.txt');
$macosLink = getDownloadLink('macos.txt');

// Отображение названия и ссылок
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google" content="notranslate"> <!-- Предотвращение автоматического перевода -->
    <title>Название GDPS</title>
    <style>
        body {
            background-color: #1e1e1e;
            overflow: hidden;
            color: #e0e0e0;
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background-image: url('../../bg.svg');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }

        .container {
            background-color: #2c2c2c;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.7);
            text-align: center;
        }
        .display-name {
            font-size: 2em;
            font-weight: bold;
            color: #f0f0f0;
        }
        h1 {
            margin-bottom: 20px;
        }
        .download-links, .tools-links {
            margin-top: 20px;
        }
        .download-links a, .tools-links a {
            display: block;
            margin: 10px 0;
            color: #4caf50;
            text-decoration: none;
            font-size: 1.2em;
        }
        .download-links a:hover, .tools-links a:hover {
            text-decoration: underline;
        }
        .icon {
            width: 24px;
            height: 24px;
            vertical-align: middle;
            margin-right: 10px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Привет, Это страница GDPS</h1>
        <p class="display-name">Название GDPS: <?php echo htmlspecialchars($displayName); ?></p>

        <div class="tools-links">
            <h2>Инструменты:</h2>
            <a href="<?php echo htmlspecialchars($toolsLink); ?>" target="_blank">
                <img class="icon" src="../../icons/tools.png" alt="Инструменты"> Инструменты
            </a>
        </div>

        <div class="download-links">
            <h2>Скачать:</h2>
            <a href="<?php echo htmlspecialchars($androidLink); ?>" target="_blank">
                <img class="icon" src="../../icons/android.png" alt="Android"> Android
            </a>
            <a href="<?php echo htmlspecialchars($windowsLink); ?>" target="_blank">
                <img class="icon" src="../../icons/windows.png" alt="Windows"> Windows
            </a>
            <a href="<?php echo htmlspecialchars($iosLink); ?>" target="_blank">
                <img class="icon" src="../../icons/Ios.png" alt="IOS"> IOS
            </a>
            <a href="<?php echo htmlspecialchars($linuxLink); ?>" target="_blank">
                <img class="icon" src="../../icons/tux.png" alt="Linux"> Linux
            </a>
            <a href="<?php echo htmlspecialchars($macosLink); ?>" target="_blank">
                <img class="icon" src="../../icons/macos.png" alt="MacOS"> MacOS
            </a>
        </div>
    </div>
</body>
</html>