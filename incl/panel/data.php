<?php
session_start();
require '../config/config.php';

// Проверка авторизации пользователя
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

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

// Получение только цифр из db_name
$db_name_digits = preg_replace('/\D/', '', $db_name);

// Путь к файлу timestamps.php
$config_file_path = __DIR__ . '../gdps/' . $db_name_digits . '/config/timestamps.php';

// Проверка существования файла
if (!file_exists($config_file_path)) {
    die('Файл конфигурации timestamps.php не найден.');
}

// Обработка POST-запроса для изменения режима
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $new_mode = isset($_POST['timestampsMode']) ? 1 : 0;

    // Чтение файла и изменение значения $timestampsMode
    $file_contents = file_get_contents($config_file_path);
    
    if (strpos($file_contents, '$timestampsMode = 0;') !== false) {
        $file_contents = str_replace('$timestampsMode = 0;', '$timestampsMode = ' . $new_mode . ';', $file_contents);
    } elseif (strpos($file_contents, '$timestampsMode = 1;') !== false) {
        $file_contents = str_replace('$timestampsMode = 1;', '$timestampsMode = ' . $new_mode . ';', $file_contents);
    } else {
        die('Невозможно найти или изменить значение timestampsMode.');
    }

    // Запись обратно в файл
    if (file_put_contents($config_file_path, $file_contents) === false) {
        die('Ошибка при записи в файл.');
    }

    // Сообщение об успешной смене режима
    echo '<p></p>';
}

// Чтение текущего значения $timestampsMode
$current_mode = null;
$file_contents = file_get_contents($config_file_path);
if (strpos($file_contents, '$timestampsMode = 0;') !== false) {
    $current_mode = 0;
} elseif (strpos($file_contents, '$timestampsMode = 1;') !== false) {
    $current_mode = 1;
} else {
    die('Не удалось определить текущее значение timestampsMode.');
}

$connection->close();
?>

<!DOCTYPE html>
<html lang="ru" class="notranslate">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google" content="notranslate">
    <title>отображение времени</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #121212;
            color: #e0e0e0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .container {
            background-color: #1f1f1f;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.5);
            text-align: center;
        }
        button {
            background-color: #6200ea;
            color: #fff;
            padding: 10px 20px;
            border: none;
            cursor: pointer;
            border-radius: 5px;
            transition: background-color 0.3s;
        }
        button:hover {
            background-color: #3700b3;
        }
        .emoji {
            width: 24px;
            height: 24px;
            vertical-align: middle;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Изменение типа отображения времени</h1>
        <form method="post">
            <label>
                <input type="checkbox" name="timestampsMode" value="1" <?php echo $current_mode === 1 ? 'checked' : ''; ?>>
                <img src="../img/good.png" alt="Good" class="emoji"> = 18.09.2024  
                .  
                <img src="../img/bad.png" alt="Bad" class="emoji"> = 45 minutes ago
            </label>
            <br><br>
            <button type="submit">Сохранить изменения</button>
        </form>
        <p>Текущее значение: <?php echo $current_mode === 0 ? 'Отображение времени' : 'Отображение дат'; ?></p>
    </div>
</body>
</html>
</html>