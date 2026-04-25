<?php
session_start();
require '../config/config.php';  // Подключение к базе данных

// Определение функции для рекурсивного копирования папки
function copy_folder($src, $dst) {
    $dir = opendir($src);
    @mkdir($dst);
    while (false !== ($file = readdir($dir))) {
        if (($file != '.') && ($file != '..')) {
            if (is_dir($src . '/' . $file)) {
                copy_folder($src . '/' . $file, $dst . '/' . $file);
            } else {
                copy($src . '/' . $file, $dst . '/' . $file);
            }
        }
    }
    closedir($dir);
    return true;
}

// Проверка авторизации пользователя
if (!isset($_SESSION['user_id'])) {
    header('Location: ../m_login.php');
    exit();
}

$user_id = $_SESSION['user_id'];

// Проверка количества существующих GDPS
$stmt = $connection->prepare("SELECT COUNT(*) AS count FROM gdps_list WHERE user_id = ?");
if (!$stmt) {
    die('Ошибка подготовки запроса: ' . $connection->error);
}
$stmt->bind_param('i', $user_id);
$stmt->execute();
$stmt->bind_result($gdps_count);
$stmt->fetch();
$stmt->close();

// Проверка лимита на создание GDPS
if ($gdps_count >= 2) {
    echo 'Вы не можете создать больше 2 GDPS.';
    echo '<br><a href=" ../panel/m_panel.php">Назад в панель управления</a>';
    exit();
}

// Если форма отправлена
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['gdps_name'])) {
    $gdps_name = $connection->real_escape_string($_POST['gdps_name']);

    // Проверка существования пользователя
    $stmt = $connection->prepare("SELECT id FROM users WHERE id = ?");
    if (!$stmt) {
        die('Ошибка подготовки запроса: ' . $connection->error);
    }
    $stmt->bind_param('i', $user_id);
    $stmt->execute();
    $stmt->store_result();
    
    if ($stmt->num_rows === 0) {
        die('Пользователь не найден.');
    }
    $stmt->close();

    // Генерация уникального имени для новой базы данных
    $gdps_id = sprintf('%06d', rand(1, 999999));
    $new_dbname = '../gdps_' . $gdps_id;

    // Создание новой базы данных
    $create_db_sql = "CREATE DATABASE `$new_dbname`";
    if ($connection->query($create_db_sql) === FALSE) {
        die('Ошибка создания базы данных: ' . $connection->error);
    }

    // Импорт структуры из файла database.sql
    $sql_file = '../../sql/database.sql';
    $sql_content = file_get_contents($sql_file);
    $sql_content = str_replace('`geometrydash`', "`$new_dbname`", $sql_content);

    // Создание нового соединения с базой данных для импорта структуры
    $new_connection = new mysqli($host, $username, $password, $new_dbname, $port);

    if ($new_connection->connect_errno) {
        die('Ошибка подключения к новой базе данных: ' . $new_connection->connect_error);
    }

    if ($new_connection->multi_query($sql_content)) {
        do {
            // Обработка результата запроса
        } while ($new_connection->more_results() && $new_connection->next_result());
    } else {
        die('Ошибка импорта структуры: ' . $new_connection->error);
    }

    // Генерация пароля для нового пользователя
    $generated_password = bin2hex(random_bytes(8));
    $username = '../gdps_' . $gdps_id;
    
    // Создание пользователя MariaDB и предоставление прав
    $create_user_sql = "CREATE USER '$username'@'localhost' IDENTIFIED BY '$generated_password'";
    if ($connection->query($create_user_sql) === FALSE) {
        die('Ошибка создания пользователя: ' . $connection->error);
    }

    $grant_privileges_sql = "GRANT ALL PRIVILEGES ON `$new_dbname`.* TO '$username'@'localhost'";
    if ($connection->query($grant_privileges_sql) === FALSE) {
        die('Ошибка предоставления привилегий: ' . $connection->error);
    }

    $flush_privileges_sql = "FLUSH PRIVILEGES";
    if ($connection->query($flush_privileges_sql) === FALSE) {
        die('Ошибка обновления привилегий: ' . $connection->error);
    }

    // Путь к папке и файл конфигурации
    $source_folder = '../../database';
    $destination_folder = '../gdps_' . $gdps_id;
    $config_file_path = $destination_folder . '/config/connection.php';

    // Копирование папки
    if (!mkdir($destination_folder, 0777, true)) {
        die('Ошибка создания папки: ' . $destination_folder);
    }
    if (!copy_folder($source_folder, $destination_folder)) {
        die('Ошибка копирования папки');
    }

    // Изменение конфигурационного файла
    $config_content = "<?php\n";
    $config_content .= "\$servername = '127.0.0.1';\n";
    $config_content .= "\$port = 3306;\n";
    $config_content .= "\$username = '$username';\n";
    $config_content .= "\$password = '$generated_password';\n";
    $config_content .= "\$dbname = '$new_dbname';\n";

    if (file_put_contents($config_file_path, $config_content) === FALSE) {
        die('Ошибка записи в конфигурационный файл');
    }

    // Запись данных о новом GDPS в базу данных gdps_system
    $stmt = $connection->prepare("INSERT INTO gdps_list (user_id, gdps_name, db_name, password, created_at) VALUES (?, ?, ?, ?, NOW())");
    if (!$stmt) {
        die('Ошибка подготовки запроса: ' . $connection->error);
    }
    $stmt->bind_param('isss', $user_id, $gdps_name, $new_dbname, $generated_password);
    
    if ($stmt->execute()) {
        // Перенаправление на create_gdps.php после успешного создания GDPS
        header('Location: m_create_gdps.php?success=1');
        exit();
    } else {
        echo 'Ошибка: ' . $stmt->error;
    }
    
    $stmt->close();
    $connection->close();
} else 
    // Если форма не отправлена, отображаем форму создания GDPS
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Создать GDPS</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #121212; /* Сделан фон темнее */
            margin: 0;
            padding: 0;
            color: #fff;
        }
        .container {
            max-width: 800px;
            margin: 50px auto;
            padding: 20px;
            background: #333;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.2);
        }
        h1 {
            color: #fff;
            text-align: center;
        }
        label {
            display: block;
            margin: 10px 0 5px;
            font-weight: bold;
            color: #ddd;
        }
        input[type="text"] {
            width: 100%;
            padding: 10px;
            margin: 5px 0 20px;
            border: 1px solid #444;
            border-radius: 4px;
            background-color: #555;
            color: #fff;
        }
        button {
            display: block;
            width: 100%;
            padding: 10px;
            background-color: #4CAF50;
            color: #fff;
            border: none;
            border-radius: 4px;
            font-size: 16px;
            cursor: pointer;
        }
        button:hover {
            background-color: #45a049;
        }
        a {
            display: inline-block;
            padding: 10px 20px;
            color: #fff;
            background-color: #2196F3;
            border-radius: 4px;
            text-decoration: none;
            text-align: center;
            margin-top: 20px;
            display: block;
        }
        a:hover {
            background-color: #0b79d0;
        }
        .progress-container {
            width: 100%;
            background-color: #555;
            border-radius: 4px;
            overflow: hidden;
            margin-top: 20px;
        }
        .progress-bar {
            height: 25px;
            line-height: 25px;
            text-align: center;
            background-color: #4CAF50;
            color: #fff;
            width: 0;
            transition: width 0.5s;
        }
        .loader {
            display: none;
            margin: 20px auto;
            width: 50px;
            height: 50px;
            background-image: url('loading.png');
            background-size: cover;
            background-repeat: no-repeat;
            animation: rotate 1s linear infinite;
        }
        @keyframes rotate {
            from {
                transform: rotate(0deg);
            }
            to {
                transform: rotate(360deg);
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Создать GDPS</h1>

        <?php if (isset($_GET['success']) && $_GET['success'] == '1'): ?>
            <p>Ваш ГДПС был успешно создан!</p>
            <a href="../panel/m_panel.php">Вернуться в панель</a>
        <?php else: ?>
            <form action="m_create_gdps.php" method="post">
                <label for="gdps_name">Название GDPS:</label>
                <input type="text" id="gdps_name" name="gdps_name" required>
                <button type="submit">Создать GDPS</button>
                            <a href="../panel/m_panel.php">Вернуться в панель</a>
            </form>
        <?php endif; ?>

        <div id="progress-container" class="progress-container" style="display: none;">
            <div id="progress-bar" class="progress-bar"></div>
        </div>

        <div id="loader" class="loader"></div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var form = document.querySelector('form');
            var progressContainer = document.getElementById('progress-container');
            var progressBar = document.getElementById('progress-bar');
            var loader = document.getElementById('loader');
            var gdpsNameInput = document.getElementById('gdps_name');

            form.addEventListener('submit', function() {
                form.style.display = 'none';
                progressContainer.style.display = 'block';
                loader.style.display = 'block';

                // Имитация прогресса для примера
                var width = 0;
                var interval = setInterval(function() {
                    if (width >= 100) {
                        clearInterval(interval);
                        // Перенаправление на панель после завершения создания
                        setTimeout(function() {
                            window.location.href = 'm_create_gdps.php?success=1';
                        }, 1000);
                    } else {
                        width += 10;
                        progressBar.style.width = width + '%';
                        progressBar.textContent = width + '%';
                    }
                }, 500);
            });

            // Ограничение символов в поле ввода
            gdpsNameInput.addEventListener('input', function() {
                this.value = this.value.replace(/[^a-zA-Z0-9]/g, '');
            });
        });
    </script>
</body>
</html>