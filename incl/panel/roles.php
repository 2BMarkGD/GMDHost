<?php
// Подключение к базе данных
require '../config/config.php';

// Проверка, что пользователь авторизован
session_start();
if (!isset($_SESSION['user_id'])) {
    die("Доступ запрещен. Пожалуйста, войдите в систему.");
}

$userID = $_SESSION['user_id'];

// Функция для получения информации о базе данных GDPS для текущего пользователя
function getGDPSDetails($userID) {
    global $connection;
    $sql = "SELECT db_name, password FROM gdps_list WHERE user_id = ?";
    $stmt = $connection->prepare($sql);
    $stmt->bind_param("i", $userID);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_assoc() ?? null;
}

$gdpsDetails = getGDPSDetails($userID);
if (!$gdpsDetails) {
    die("Информация о базе данных GDPS для текущего пользователя не найдена.");
}

// Получение данных из результата
$dbName = $gdpsDetails['db_name'];
$dbUser = $dbName; // Предполагаем, что имя пользователя такое же, как и имя базы данных
$dbPassword = $gdpsDetails['password']; // Пароль извлекается из таблицы
$dbHost = '127.0.0.1'; // Хост базы данных, если он фиксирован

// Подключение к базе данных GDPS
$gdpsConnection = new mysqli($dbHost, $dbUser, $dbPassword, $dbName);
if ($gdpsConnection->connect_error) {
    die("Ошибка подключения к базе данных GDPS: " . $gdpsConnection->connect_error);
}

// Проверка, отправлена ли форма
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $roleID = intval($_POST['roleID']);
    $accountID = intval($_POST['accountID']);

    // Проверка корректности данных
    if (empty($roleID) || empty($accountID)) {
        die("Пожалуйста, укажите все необходимые данные.");
    }

    // Вставка данных в таблицу roleassign
    $sql = "INSERT INTO roleassign (roleID, accountID) VALUES (?, ?)";
    $stmt = $gdpsConnection->prepare($sql);
    $stmt->bind_param("ii", $roleID, $accountID);

    if ($stmt->execute()) {
        echo "Роль успешно назначена.";
    } else {
        echo "Ошибка: " . $stmt->error;
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Назначение роли</title>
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
            position: relative;
        }
        h1 {
            text-align: center;
        }
        select, input[type="text"] {
            width: 100%;
            padding: 10px;
            border: 1px solid #333;
            border-radius: 4px;
            background-color: #2c2c2c;
            color: #e0e0e0;
            margin-bottom: 10px;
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
            display: block;
            margin: 20px auto;
            opacity: 0;
            visibility: hidden;
        }
        button.visible {
            opacity: 1;
            visibility: visible;
        }
        button.hidden {
            opacity: 0;
            visibility: hidden;
        }
        button:hover {
            background-color: #3700b3;
        }
        button:active {
            transform: scale(0.98);
        }
        .modal {
            display: none;
            position: fixed;
            z-index: 1;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background-color: rgba(0,0,0,0.5);
            padding-top: 60px;
        }
        .modal-content {
            background-color: #1f1f1f;
            margin: 5% auto;
            padding: 20px;
            border: 1px solid #888;
            width: 80%;
            max-width: 500px;
            border-radius: 8px;
        }
        .close {
            color: #e0e0e0;
            float: right;
            font-size: 28px;
            font-weight: bold;
        }
        .close:hover,
        .close:focus {
            color: #ffffff;
            text-decoration: none;
            cursor: pointer;
        }
        .os-list label {
            display: block;
            margin: 10px 0;
            color: #e0e0e0;
        }
        input[type="hidden"] {
            display: none;
        }
    </style>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var roleSelect = document.getElementById('roleID');
            var accountIDInput = document.getElementById('accountID');
            var submitButton = document.querySelector('button[type="submit"]');

            function updateButtonVisibility() {
                if (roleSelect.value && accountIDInput.value) {
                    submitButton.classList.add('visible');
                    submitButton.classList.remove('hidden');
                } else {
                    submitButton.classList.add('hidden');
                    submitButton.classList.remove('visible');
                }
            }

            roleSelect.addEventListener('change', updateButtonVisibility);
            accountIDInput.addEventListener('input', updateButtonVisibility);

            // Функция для фильтрации ввода только цифр
            accountIDInput.addEventListener('input', function(e) {
                this.value = this.value.replace(/\D/g, ''); // Удаляет все нецифровые символы
            });

            updateButtonVisibility(); // Проверка при загрузке страницы
        });
    </script>
</head>
<body>
    <div class="container">
        <h1>Назначение роли</h1>
        <form method="POST">
            <label for="roleID">Выберите роль:</label>
            <select id="roleID" name="roleID">
                <option value="">Выберите роль</option>
                <option value="1">Admin <img src="mod/admin.png" alt="Admin"></option>
                <option value="2">Elder Moderator <img src="mod/elder.png" alt="Elder Moderator"></option>
                <option value="3">Moderator <img src="mod/moderator.png" alt="Moderator"></option>
            </select>
            <br>
            <label for="accountID">Введите Account ID:</label>
            <input type="text" id="accountID" name="accountID" maxlength="25" title="Введите только цифры (до 25 символов)">
            <br>
            <button type="submit" class="hidden">Назначить роль</button>
        </form>
    </div>
</body>
</html>

<?php
// Закрытие соединения
$gdpsConnection->close();
$connection->close();
?>