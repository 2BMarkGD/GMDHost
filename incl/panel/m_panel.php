<?php
session_start();
require '../config/config.php';  // Подключение к базе данных

// Проверка, авторизован ли пользователь
if (!isset($_SESSION['user_id'])) {
    header('Location: ../m_login.php');
    exit();
}

$user_id = $_SESSION['user_id'];

// Проверка подключения
if (!$connection) {
    die('Ошибка подключения: ' . $connection->connect_error);
}

// Получаем информацию о пользователе
$stmt = $connection->prepare("SELECT * FROM users WHERE id = ?");
if (!$stmt) {
    die('Ошибка подготовки запроса: ' . $connection->error);
}
$stmt->bind_param('i', $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();

// Получаем список GDPS пользователя
$stmt = $connection->prepare("SELECT * FROM gdps_list WHERE user_id = ?");
if (!$stmt) {
    die('Ошибка подготовки запроса: ' . $connection->error);
}
$stmt->bind_param('i', $user_id);
$stmt->execute();
$gdps_list = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

// Проверка количества GDPS
if (count($gdps_list) >= 2) {
    $canCreate = false;
    $errorMessage = "Вы не можете создать больше 2 GDPS.";
} else {
    $canCreate = true;
}

// Определяем способ регистрации
$registrationType = '';
switch ($user['Register_type']) {
    case 0:
        $registrationType = 'обычным способом';
        break;
    case 1:
        $registrationType = 'с помощью Telegram бота';
        break;
    case 2:
        $registrationType = 'с помощью Discord бота';
        break;
    default:
        $registrationType = 'неизвестным способом';
        break;
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Панель управления</title>
    <style>
                body {
            background-color: #121212; /* Темный фон */
            color: #ffffff;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            display: flex;
            flex-direction: column;
            align-items: center;
            margin: 0;
            padding: 0;
        }

        .container {
            background-color: #1e1e1e; /* Темный фон контейнера */
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.3);
            padding: 20px;
            width: 80%;
            max-width: 1200px;
            margin: 20px auto;
            position: relative;
        }

        h1 {
            font-size: 36px;
            font-weight: 600;
            color: #00c6ff; /* Цвет заголовка */
            margin-bottom: 20px;
            text-align: center;
        }

        .gdps-list {
            list-style-type: none;
            padding: 0;
        }

        .gdps-item {
            background: #333;
            padding: 15px;
            margin: 10px 0;
            border-radius: 8px;
            border: 1px solid #444;
        }

        .gdps-item h3 {
            margin: 0;
            font-size: 20px;
            color: #00c6ff; /* Цвет заголовка элемента GDPS */
        }

        .gdps-item p {
            margin: 5px 0;
        }

        button, .link-button {
            background-color: #0072ff; /* Цвет кнопки */
            color: #ffffff;
            border: none;
            padding: 10px 20px;
            text-align: center;
            text-decoration: none;
            display: inline-block;
            font-size: 16px;
            margin: 10px 0;
            cursor: pointer;
            border-radius: 30px;
            transition: background-color 0.3s;
        }

        button:hover, .link-button:hover {
            background-color: #005bb5; /* Цвет кнопки при наведении */
        }

        .link-button {
            background-color: #008CBA; /* Цвет кнопки запроса на удаление */
        }

        .link-button:hover {
            background-color: #005f6b; /* Цвет кнопки при наведении */
        }
        
                button, .delete-button {
            background-color: #0072ff; /* Цвет кнопки */
            color: #ffffff;
            border: none;
            padding: 10px 20px;
            text-align: center;
            text-decoration: none;
            display: inline-block;
            font-size: 16px;
            margin: 10px 0;
            cursor: pointer;
            border-radius: 30px;
            transition: background-color 0.3s;
        }

        button:hover, .delete-button:hover {
            background-color: #005bb5; /* Цвет кнопки при наведении */
        }

        .delete-button {
            background-color: #008CBA; /* Цвет кнопки запроса на удаление */
        }

        .delete-button:hover {
            background-color: #005f6b; /* Цвет кнопки при наведении */
        }

        .logout-button {
            background-color: #ff4c4c; /* Красный цвет для кнопки выхода */
        }

        .logout-button:hover {
            background-color: #ff1a1a; /* Цвет кнопки при наведении */
        }

        .error {
            color: red;
            font-weight: bold;
            text-align: center;
        }

        .actions {
            display: flex;
            flex-direction: column;
            align-items: center;
            margin-top: 20px;
        }

        .actions a {
            text-decoration: none;
            color: #ffffff;
            font-size: 16px;
            margin-top: 10px;
        }

        .actions a:hover {
            color: #00c6ff; /* Цвет ссылки при наведении */
        }

        .confirmation-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.7); /* Размытие фона */
            z-index: 9999;
            justify-content: center;
            align-items: center;
            backdrop-filter: blur(5px); /* Размытие фона */
        }

        .confirmation {
            background-color: #1e1e1e;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.3);
            text-align: center;
            color: #ffffff;
        }

        .confirmation p {
            margin: 0 0 20px;
        }

        .confirmation .logout-text {
            color: #ff4c4c; /* Красный цвет для текста выхода */
            font-weight: bold;
            font-size: 20px;
            margin-bottom: 20px;
        }

        .confirmation .cancel-text {
            color: #aaaaaa; /* Серый цвет для текста отмены */
            font-weight: bold;
            cursor: pointer;
            font-size: 16px;
        }
        
        .edit-button {
    background-color: #ff9800; /* Оранжевый цвет для кнопки редактирования */
    color: #ffffff;
    border: none;
    padding: 10px 20px;
    text-align: center;
    text-decoration: none;
    display: inline-block;
    font-size: 16px;
    margin: 10px 0;
    cursor: pointer;
    border-radius: 30px;
    transition: background-color 0.3s;
}

.edit-button:hover {
    background-color: #e68a00; /* Цвет при наведении */
}
    </style>
    <script>
    let countdownInterval;

    function startCountdown() {
        let countdown = 7;
        const countdownElement = document.getElementById('countdown');

        function updateCountdownText(seconds) {
            if (seconds > 5) {
                countdownElement.textContent = seconds + " секунд";
            } else if (seconds > 1) {
                countdownElement.textContent = seconds + " секунды";
            } else {
                countdownElement.textContent = seconds + " секунда";
            }
        }

        updateCountdownText(countdown);

        countdownInterval = setInterval(() => {
            countdown--;
            if (countdown > 0) {
                updateCountdownText(countdown);
            } else {
                countdownElement.textContent = "Перенаправление...";
                clearInterval(countdownInterval);
                setTimeout(() => {
                    window.location.href = '../m_logout.php'; // URL выхода
                }, 1000);
            }
        }, 1000);
    }

    function confirmLogout() {
        document.getElementById('confirmation-overlay').style.display = 'flex';
        document.getElementById('logout-button').disabled = true; // Блокировка кнопки выхода
        startCountdown(); // Запуск таймера
    }

    function cancelLogout() {
        document.getElementById('confirmation-overlay').style.display = 'none';
        document.getElementById('logout-button').disabled = false; // Разблокировка кнопки
        clearInterval(countdownInterval); // Очистка таймера
    }
</script>

<div id="confirmation-overlay" class="confirmation-overlay">
    <div class="confirmation">
        <p class="logout-text">Вы уверены, что хотите выйти? Вы будете перенаправлены через <span id="countdown">7 секунд</span>.</p>
        <p class="cancel-text" onclick="cancelLogout();">Отмена</p>
    </div>
</div>
</head>
<body>
    <div class="container">
        <h1>Панель управления</h1>
        <p>Привет, <?= htmlspecialchars($user['username']) ?>!</p>
        <p>Зарегистрирован как: <?= htmlspecialchars($registrationType) ?></p>

        <?php if ($gdps_list): ?>
            <h2>Ваши GDPS</h2>
            <div class="gdps-list">
                <?php foreach ($gdps_list as $gdps): ?>
                    <div class="gdps-item">
                        <h3><?= htmlspecialchars($gdps['gdps_name']) ?></h3>
                        <p>Логин пользователя: <?= htmlspecialchars($gdps['db_name']) ?></p>
                        <p>Пароль для доступа: <?= htmlspecialchars($gdps['password']) ?></p>
                        <p>База данных: <?= htmlspecialchars($gdps['db_name']) ?></p>
                        <p>Адрес GDPS: <a href="/<?= htmlspecialchars($gdps['db_name']) ?>" target="_blank" style="color: #00c6ff;">https://gd.2bmarkgd.eu/<?= htmlspecialchars($gdps['db_name']) ?></a></p>
                        <p>Дата создания: <?= htmlspecialchars($gdps['created_at']) ?></p>
                        <a href="m_edit_chests.php?gdps_id=<?= htmlspecialchars($gdps['id']) ?>" class="edit-button">Редактировать сундуки</a>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p>У вас пока нет созданных GDPS.</p>
        <?php endif; ?>

        <div class="actions">
            <a href="../GDPS_Create/m_create_gdps.php" class="link-button" <?= $canCreate ? '' : 'style="pointer-events: none; opacity: 0.5;"' ?>>Создать GDPS</a>
            <?php if (isset($errorMessage)): ?>
                <p class="error"><?= htmlspecialchars($errorMessage) ?></p>
            <?php endif; ?>

            <!-- Кнопки будут отображаться только если у пользователя есть хотя бы один GDPS -->
            <?php if (!empty($gdps_list)): ?>
                <a href="../pma" class="delete-button">База данных</a>
                <a href="delete_gdps.php" class="delete-button">Подать заявку на удаление GDPS</a>
            <?php endif; ?>

            <button id="logout-button" class="logout-button" onclick="confirmLogout();">Выйти</button>
        </div>
    </div>

    <div id="confirmation-overlay" class="confirmation-overlay">
        <div class="confirmation">
            <p class="logout-text">Вы уверены, что хотите выйти? Вы будете перенаправлены через <span id="countdown">7 секунд</span>.</p>
            <p class="cancel-text" onclick="cancelLogout();">Отмена</p>
        </div>
    </div>
</body>
</html>