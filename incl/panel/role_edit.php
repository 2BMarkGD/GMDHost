<?php
// Подключение к базе данных
require '../config/config.php';

// Проверка, что пользователь авторизован
session_start();
if (!isset($_SESSION['user_id'])) {
    die("Доступ запрещен. Пожалуйста, войдите в систему.");
}

$userID = $_SESSION['user_id'];

// Получение gdpsid из URL
$gdpsid = isset($_GET['gdpsid']) ? intval($_GET['gdpsid']) : 0;

// Функция для получения информации о базе данных GDPS для текущего пользователя
function getGDPSDetails($userID, $gdpsid) {
    global $connection;
    $sql = "SELECT db_name, password FROM gdps_list WHERE user_id = ? AND id = ?";
    $stmt = $connection->prepare($sql);
    $stmt->bind_param("ii", $userID, $gdpsid);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_assoc() ?? null;
}

$gdpsDetails = getGDPSDetails($userID, $gdpsid);
if (!$gdpsDetails) {
    die("Информация о базе данных GDPS для текущего пользователя не найдена или доступ к указанному GDPS запрещен.");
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

// Функция для выполнения запросов с обработкой ошибок
function executeQuery($connection, $sql, $params, $types = '') {
    $stmt = $connection->prepare($sql);
    if ($stmt === false) {
        die("Ошибка подготовки запроса: " . $connection->error);
    }
    
    if (!empty($params)) {
        $stmt->bind_param($types, ...$params);
    }
    
    if (!$stmt->execute()) {
        die("Ошибка выполнения запроса: " . $stmt->error);
    }
    
    return $stmt;
}

// Проверка, отправлена ли форма для назначения роли
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['assign_role'])) {
    $roleID = intval($_POST['roleID']);
    $accountID = intval($_POST['accountID']);

    // Проверка корректности данных
    if (empty($roleID) || empty($accountID)) {
        die("Пожалуйста, укажите все необходимые данные.");
    }

    // Вставка данных в таблицу roleassign
    $sql = "INSERT INTO roleassign (roleID, accountID) VALUES (?, ?)";
    executeQuery($gdpsConnection, $sql, [$roleID, $accountID], 'ii');
    echo "Роль успешно назначена.";
}

// Проверка, отправлена ли форма для изменения роли
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_role'])) {
    $newRoleID = intval($_POST['newRoleID']);
    $accountID = intval($_POST['updateAccountID']);

    // Проверка корректности данных
    if (empty($newRoleID) || empty($accountID)) {
        die("Пожалуйста, укажите все необходимые данные.");
    }

    // Обновление роли в таблице roleassign
    $sql = "UPDATE roleassign SET roleID = ? WHERE accountID = ?";
    executeQuery($gdpsConnection, $sql, [$newRoleID, $accountID], 'ii');
    echo "Роль успешно обновлена.";
}

// Проверка, отправлена ли форма для удаления роли
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['delete_role'])) {
    $accountID = intval($_POST['deleteAccountID']);

    // Проверка корректности данных
    if (empty($accountID)) {
        die("Пожалуйста, укажите все необходимые данные.");
    }

    // Удаление роли из таблицы roleassign
    $sql = "DELETE FROM roleassign WHERE accountID = ?";
    executeQuery($gdpsConnection, $sql, [$accountID], 'i');
    echo "Роль успешно удалена.";
}

// Функция для получения пользователей с ролями
function getUsersWithRoles() {
    global $gdpsConnection;
    $sql = "SELECT accountID, roleID FROM roleassign";
    
    $result = $gdpsConnection->query($sql);
    if (!$result) {
        die("Ошибка при выполнении запроса: " . $gdpsConnection->error);
    }

    return $result->fetch_all(MYSQLI_ASSOC);
}

// Функция для преобразования ID роли в текстовое представление
function getRoleName($roleID) {
    switch ($roleID) {
        case 1:
            return "Admin";
        case 2:
            return "Elder Moderator";
        case 3:
            return "Moderator";
        default:
            return "Unknown Role";
    }
}

$usersWithRoles = getUsersWithRoles();
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Управление ролями</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #1e1e1e;
            color: #e0e0e0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background-image: url('bg.svg');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }

        .container {
            width: 90%;
            max-width: 900px;
            padding: 20px;
            background: #2c2c2c;
            border-radius: 12px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.5);
            position: relative;
            overflow: hidden;
        }

        h1 {
            text-align: center;
            color: #ffffff;
            font-size: 2.5em;
            margin-bottom: 20px;
        }

        h2 {
            color: #e0e0e0;
            font-size: 1.8em;
            margin-bottom: 15px;
        }

        select, input[type="text"] {
            width: calc(100% - 22px);
            padding: 12px;
            border: 1px solid #444;
            border-radius: 6px;
            background-color: #333;
            color: #e0e0e0;
            margin-bottom: 15px;
            font-size: 1em;
        }

        button {
            background-color: #6200ea;
            color: #ffffff;
            border: none;
            padding: 14px 28px;
            font-size: 1.2em;
            cursor: pointer;
            border-radius: 8px;
            transition: background-color 0.3s ease, transform 0.2s ease;
            display: block;
            margin: 20px auto;
        }

        button:hover {
            background-color: #3700b3;
        }

        button:active {
            transform: scale(0.98);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        table, th, td {
            border: 1px solid #444;
        }

        th, td {
            padding: 12px;
            text-align: left;
            font-size: 1em;
        }

        th {
            background-color: #444;
            color: #ffffff;
        }

        tr:nth-child(even) {
            background-color: #333;
        }

        tr:nth-child(odd) {
            background-color: #2c2c2c;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Управление ролями</h1>

        <!-- Форма назначения роли -->
        <form method="POST" action="">
            <h2>Назначение роли</h2>
            <label for="roleID">Выберите роль:</label>
            <select id="roleID" name="roleID" required>
                <option value="">-- Выберите роль --</option>
                <option value="1">Admin</option>
                <option value="2">Elder Moderator</option>
                <option value="3">Moderator</option>
            </select>

            <label for="accountID">Введите ID аккаунта:</label>
            <input type="text" id="accountID" name="accountID" required>

            <button type="submit" name="assign_role">Назначить роль</button>
        </form>

        <!-- Форма обновления роли -->
        <form method="POST" action="">
            <h2>Обновление роли</h2>
            <label for="updateAccountID">Введите ID аккаунта:</label>
            <input type="text" id="updateAccountID" name="updateAccountID" required>

            <label for="newRoleID">Выберите новую роль:</label>
            <select id="newRoleID" name="newRoleID" required>
                <option value="">-- Выберите роль --</option>
                <option value="1">Admin</option>
                <option value="2">Elder Moderator</option>
                <option value="3">Moderator</option>
            </select>

            <button type="submit" name="update_role">Обновить роль</button>
        </form>

        <!-- Форма удаления роли -->
        <form method="POST" action="">
            <h2>Удаление роли</h2>
            <label for="deleteAccountID">Введите ID аккаунта:</label>
            <input type="text" id="deleteAccountID" name="deleteAccountID" required>

            <button type="submit" name="delete_role">Удалить роль</button>
        </form>

        <!-- Таблица с пользователями и их ролями -->
        <h2>Список пользователей и их роли</h2>
        <table>
            <thead>
                <tr>
                    <th>ID аккаунта</th>
                    <th>Роль</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($usersWithRoles as $userRole): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($userRole['accountID']); ?></td>
                        <td><?php echo htmlspecialchars(getRoleName($userRole['roleID'])); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>