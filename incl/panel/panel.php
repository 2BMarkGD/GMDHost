<?php
session_start();
require '../config/config.php';  // Подключение к базе данных

// Проверка, авторизован ли пользователь
if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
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
 <link rel="stylesheet" href="panel.css">
    <style>
        /* Основные стили */
        body {
            overflow: hidden; /* Убираем прокрутку */
            margin: 0; /* Убираем стандартные отступы */
            padding: 0; /* Убираем стандартные отступы */
            background-color: #151515; /* Цвет фона страницы */
            background-image: url('bg.svg');
            background-size: cover; /* Масштабирует изображение, чтобы оно покрывало весь экран */
            background-position: center; /* Центрирует изображение */
            background-repeat: no-repeat; /* Не повторяет изображение */
            margin: 0;
            padding: 0;
        }

        .sidebar {
            position: fixed; /* Фиксированное положение */
            left: 0;
            top: 0;
            width: 200px; /* Ширина меню */
            height: 100%;
            background-color: #181818; /* Цвет фона меню */
            color: #e0e0e0; /* Цвет текста в меню */
            padding: 15px; /* Отступы внутри меню */
            box-sizing: border-box; /* Включает отступы и границы в ширину и высоту */
        }

        .main-content {
            margin-left: 225px; /* Отступ от левого меню на 25 пикселей больше ширины меню (200px + 25px) */
            padding: 15px; /* Внутренние отступы для контейнера */
        }

        .gdps-item {
            margin-bottom: 25px; /* Отступ между элементами */
            background-color: #252525; /* Цвет фона контейнера, немного ярче чем фон страницы */
            color: #e0e0e0; /* Цвет текста в контейнере */
            padding: 15px; /* Внутренние отступы для контейнера */
            border-radius: 8px; /* Скругление углов */
        }

        .logout-button {
            background
            border: none;
            padding: 10px 15px;
            border-radius: 5px;
            cursor: pointer;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.3); /* Тень для кнопки */
            outline: 2px solid #333; /* Тёмно-серая обводка */
            margin: 50px 0; /* Немного ниже остальных кнопок */
        }
        
        /* Стили для всех ссылок на странице */
a {
    color: var(--text-light) !important; /* Белый цвет текста */
    text-decoration: none !important; /* Убираем подчеркивание */
}

/* Стили для ссылок внутри .gdps-item, если это нужно */
.gdps-item a {
    color: var(--text-light) !important; /* Белый цвет текста */
    text-decoration: none !important; /* Убираем подчеркивание */
}

/* Если ссылки все еще имеют стили при наведении */
a:hover, .gdps-item a:hover {
    color: var(--primary-hover) !important; /* Цвет текста при наведении */
    text-decoration: none !important; /* Убираем подчеркивание при наведении */
}

.hidden-text {
    display: none;
}
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="menu-item" onclick="showTab('home')">Главная</div>
        <div class="menu-item" onclick="showTab('create-gdps')">Создать GDPS</div>
        <div class="menu-item" onclick="showTab('gdps')">GDPS</div>
        <button class="logout-button" onclick="confirmLogout()">Выйти</button>
    </div>
    
    <script>document.addEventListener('DOMContentLoaded', () => showTab('home'));</script>

    <div class="main-content">
        <div id="home" class="tab-content">
            <div class="container">
                <h1>Панель управления</h1>
                <p>Привет, <?= htmlspecialchars($user['username']) ?>!</p>
                <p>Зарегистрирован как: <?= htmlspecialchars($registrationType) ?></p>
            </div>
        </div>

        <div id="create-gdps" class="tab-content">
            <div class="container">
                 <style>
body {
    font-family: Arial, sans-serif;
    background-color: #121212;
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

/* Общие стили для всех кнопок-ссылок */
.link-button, .delete-button {
    display: inline-block;
    padding: 10px 20px;
    font-size: 16px;
    color: white; /* Белый цвет текста */
    text-align: center;
    text-decoration: none; /* Убираем подчеркивание */
    border-radius: 5px;
    transition: background-color 0.3s ease;
    margin: 5px; /* Отступ между кнопками */
}

/* Стиль для обычных кнопок */
.link-button {
    background-color: #4CAF50; /* Зеленый цвет */
}

.link-button:hover {
    background-color: #45a049; /* Темнее при наведении */
}

/* Стиль для кнопки удаления */
.delete-button {
    background-color: #f44336; /* Красный цвет */
}

.delete-button:hover {
    background-color: #e53935; /* Темнее при наведении */
}
/* Стиль для кнопок подтверждения выхода и отмены */
.confirm-logout-button {
    background-color: #FF0000; /* Красный цвет */
    border: none;
    color: #FFF;
    padding: 10px 20px;
    border-radius: 5px;
    cursor: pointer;
}

.cancel-text {
    color: #A9A9A9; /* Серый цвет */
    cursor: pointer;
    padding: 5px 10px;
}

.hidden-text {
    display: none;
}

.hidden-text {
    color: transparent;
    text-shadow: 0 0 0 rgba(0, 0, 0, 1);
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
                <h1>Создать GDPS</h1>

                <?php if ($gdps_created): ?>
                    <p>Ваш ГДПС был успешно создан!</p>
                <?php else: ?>
                    <form action="../GDPS_Create/create_gdps.php" method="post">
                        <label for="gdps_name">Название GDPS:</label>
                        <input type="text" id="gdps_name" name="gdps_name" required>
                        <button type="submit">Создать GDPS</button>
                    </form>
                <?php endif; ?>

                <div id="progress-container" class="progress-container" style="display: none;">
                    <div id="progress-bar" class="progress-bar"></div>
                </div>

                <div id="loader" class="loader"></div>
            </div>
        </div>

        <div id="gdps" class="tab-content">
            <?php if ($gdps_list && count($gdps_list) > 0): ?>
                <div class="container">
                    <h2>Ваши GDPS</h2>
                    <div class="gdps-list">
                        <?php foreach ($gdps_list as $gdps): ?>
                            <div class="gdps-item">
                                <div class="gdps-container">
                                    <h3><?= htmlspecialchars($gdps['gdps_name']) ?></h3>
                                    <p>Логин пользователя: <?= htmlspecialchars($gdps['db_name']) ?></p>
                                    
<p>Пароль для доступа: <span id="password-<?= htmlspecialchars($gdps['id']) ?>" class="hidden-text" data-password="<?= htmlspecialchars($gdps['password']) ?>">**********</span> <button onclick="togglePassword(<?= htmlspecialchars($gdps['id']) ?>)">Показать</button></p>

                                    <p>База данных: <?= htmlspecialchars($gdps['db_name']) ?></p>
<?php
// Пример строки с адресом GDPS
$gdps_address = "https://gd.2bmarkgd.eu/" . htmlspecialchars($gdps['db_name']);

// Извлечение только чисел из db_name
$db_number = preg_replace('/\D/', '', htmlspecialchars($gdps['db_name']));
?>
<p class="gdps-address">
    Адрес GDPS: https://gd.2bmarkgd.eu/gdps/<a href="<?= $gdps_address ?>" target="_blank"><?= $db_number ?></a>
</p>
                                    <div class="actions">
                                        <a href="delete.php?id=<?= htmlspecialchars($gdps['id']) ?>" class="delete-button">Запрос на удаление GDPS</a>
        <a href="panel.php?page=gdps" class="link-button">База данных</a>
                                        <!-- Кнопка настройки сундуков -->
        <a href="edit_chests.php?gdps_id=<?= htmlspecialchars($gdps['id']) ?>" class="link-button">Настройка сундуков</a>
                                                        <a href="https://gd.2bmarkgd.eu/download_link.php?gdpsid=<?= htmlspecialchars($gdps['id']) ?>" class="link-button">Изменить ссылки на скачивания</a>
                                                                                                        <a href="https://gd.2bmarkgd.eu/data.php?gdpsid=<?= htmlspecialchars($gdps['id']) ?>" class="link-button">Изменить отображение времени </a>
        <a href="role_edit.php?gdpsid=<?= htmlspecialchars($gdps['id']) ?>" class="link-button">Управление ролями </a>
                                                                                
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php else: ?>
                <div class="container">
                    <h2>Ваши GDPS</h2>
                    <p>У вас нет созданных GDPS. Вы можете создать новый GDPS во вкладке "Создать GDPS".</p>
                </div>
            <?php endif; ?>
        </div>

        <div id="settings" class="tab-content">
            <p>Настройки Сундуков будут вставлены здесь.</p>
        </div>

<!-- Обновите код кнопок в оверлее -->
<div id="confirmation-overlay" class="confirmation-overlay">
    <div class="confirmation">
        <p class="logout-text">Вы действительно хотите выйти?</p>
        <button id="confirm-logout" class="confirm-logout-button" onclick="logout()">Выйти</button>
        <span id="cancel-logout" class="cancel-text" onclick="cancelLogout()">Отмена</span>
    </div>
</div>

<script>
    function showTab(tabId) {
        // Скрыть все табы
        document.querySelectorAll('.tab-content').forEach(tab => tab.classList.remove('active'));
        document.querySelectorAll('.menu-item').forEach(item => item.classList.remove('active'));

        // Показать текущий таб
        document.getElementById(tabId).classList.add('active');
        document.querySelector(`.menu-item[onclick="showTab('${tabId}')"]`).classList.add('active');
    }

    function togglePassword(gdpsId) {
        const passwordSpan = document.getElementById(`password-${gdpsId}`);
        const toggleButton = passwordSpan.nextElementSibling;

        if (passwordSpan.classList.contains('hidden-text')) {
            // Показать пароль
            passwordSpan.classList.remove('hidden-text');
            // Извлечь пароль из data-атрибута
            passwordSpan.textContent = passwordSpan.getAttribute('data-password');
            toggleButton.textContent = 'Скрыть';
        } else {
            // Скрыть пароль
            passwordSpan.classList.add('hidden-text');
            passwordSpan.textContent = '**********';
            toggleButton.textContent = 'Показать';
        }
    }

    function confirmLogout() {
        // Показать оверлей
        document.getElementById('confirmation-overlay').style.display = 'flex';
        
        // Анимация скрытия основного контента
        document.querySelector('.main-content').classList.add('hidden');
    }

    function logout() {
        // Реализуйте логику выхода здесь, например, отправку запроса на сервер для завершения сеанса
        window.location.href = '../logout.php'; // Замените на URL для выхода
    }

    function cancelLogout() {
        // Скрыть оверлей
        document.getElementById('confirmation-overlay').style.display = 'none';
        
        // Показать основной контент
        document.querySelector('.main-content').classList.remove('hidden');
    }
</script>
</body>
</html>