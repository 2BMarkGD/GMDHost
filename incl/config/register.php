<?php
session_start();
require 'config/config.php';  // Подключение к базе данных

// Создание подключения
$connection = new mysqli($host, $username, $password, $dbname, $port);

// Проверка подключения
if ($connection->connect_errno) {
    die('Ошибка подключения: ' . $connection->connect_error);
}

// Регистрация пользователя
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user = $connection->real_escape_string($_POST['username']);
    $email = $connection->real_escape_string($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);
    $recaptchaResponse = $_POST['g-recaptcha-response'];

    // Проверка reCAPTCHA v2
    $recaptchaSecret = '6Ld6zEEqAAAAAPIHnwajCpaJRjnKtVNQ_kKCkZUV';
    $recaptchaURL = "https://www.google.com/recaptcha/api/siteverify?secret=$recaptchaSecret&response=$recaptchaResponse";
    $recaptcha = file_get_contents($recaptchaURL);
    $recaptchaData = json_decode($recaptcha);

    if (!$recaptchaData->success) {
        $message = 'Ошибка: Проверка reCAPTCHA не удалась. Попробуйте снова.';
    } else {
        // Проверка на существующего пользователя по имени
        $checkUser = "SELECT * FROM users WHERE username = '$user'";
        $resultUser = $connection->query($checkUser);

        // Проверка на существующую почту
        $checkEmail = "SELECT * FROM users WHERE email = '$email'";
        $resultEmail = $connection->query($checkEmail);

        if ($resultUser->num_rows > 0) {
            $message = 'Такой пользователь уже зарегистрирован, выберите другое имя.';
        } elseif ($resultEmail->num_rows > 0) {
            $message = 'За этой почтой уже зарегистрирован аккаунт.';
        } else {
            // Запрос для вставки данных пользователя
            $sql = "INSERT INTO users (username, email, password) VALUES ('$user', '$email', '$password')";

            // Проверка выполнения запроса
            if ($connection->query($sql) === TRUE) {
                // Перенаправление на login.php после успешной регистрации
                header('Location: login.php');
                exit(); // Завершение скрипта после перенаправления
            } else {
                $message = 'Ошибка: ' . $connection->error;
            }
        }
    }
}

// Закрываем подключение
$connection->close();
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Регистрация</title>
    <style>
        body {
            background-color: #121212;
            color: #ffffff;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
                                    background-image: url('bg.svg');
            background-size: cover; /* Масштабирует изображение, чтобы оно покрывало весь экран */
            background-position: center; /* Центрирует изображение */
            background-repeat: no-repeat; /* Не повторяет изображение */
            margin: 0;
            padding: 0;
        }

        .container {
            background-color: #1e1e1e;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.3);
            padding: 20px;
            width: 100%;
            max-width: 400px;
            text-align: center;
        }

        h1 {
            font-size: 36px;
            font-weight: 600;
            color: #00c6ff;
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin: 10px 0 5px;
        }

        input {
            background-color: #333;
            border: 1px solid #444;
            border-radius: 4px;
            color: #ffffff;
            padding: 10px;
            width: 100%;
            margin-bottom: 15px;
            font-size: 16px;
        }

        button {
            background-color: #0072ff;
            color: #ffffff;
            border: none;
            padding: 10px 20px;
            font-size: 16px;
            cursor: pointer;
            border-radius: 30px;
            transition: background-color 0.3s;
        }

        button:hover {
            background-color: #005bb5;
        }

        .message {
            color: #00ff00;
            margin: 20px 0;
        }

        .error {
            color: red;
            margin: 20px 0;
        }

        .g-recaptcha {
            display: flex;
            justify-content: center;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Регистрация пользователя</h1>

        <?php if (isset($message)): ?>
            <p class="<?= strpos($message, 'Ошибка') !== false || strpos($message, 'зарегистрирован') !== false ? 'error' : 'message' ?>">
                <?= htmlspecialchars($message) ?>
            </p>
        <?php endif; ?>

        <form method="post">
            <label for="username">Имя пользователя:</label>
            <input type="text" id="username" name="username" maxlength="15" required>
            <br>

            <label for="email">Электронная почта:</label>
            <input type="email" id="email" name="email" maxlength="27" required>
            <br>

            <label for="password">Пароль:</label>
            <input type="password" id="password" name="password" maxlength="15" required>
            <br>

            <!-- reCAPTCHA v2 -->
            <div class="g-recaptcha" data-sitekey="6Ld6zEEqAAAAAFisdhuB0u-ElB0rub_5jdyFppSr"></div>
            <br>

            <button type="submit">Регистрация</button>
        </form>
    </div>

    <!-- Подключение скрипта reCAPTCHA v2 -->
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
</body>
</html>