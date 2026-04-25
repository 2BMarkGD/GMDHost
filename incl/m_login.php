<?php
session_start();
require 'config/config.php';  // Подключение к базе данных

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $recaptchaResponse = $_POST['g-recaptcha-response'];

    // Проверка reCAPTCHA v2
    $recaptchaSecret = '6Ld6zEEqAAAAAPIHnwajCpaJRjnKtVNQ_kKCkZUV';
    $recaptchaURL = "https://www.google.com/recaptcha/api/siteverify";
    $recaptchaData = [
        'secret' => $recaptchaSecret,
        'response' => $recaptchaResponse
    ];

    $options = [
        'http' => [
            'header'  => "Content-type: application/x-www-form-urlencoded\r\n",
            'method'  => 'POST',
            'content' => http_build_query($recaptchaData),
        ],
    ];

    $context  = stream_context_create($options);
    $recaptchaResponseJson = file_get_contents($recaptchaURL, false, $context);

    if ($recaptchaResponseJson === FALSE) {
        $error = 'Ошибка: Не удалось выполнить запрос к reCAPTCHA API.';
    } else {
        $recaptchaData = json_decode($recaptchaResponseJson);

        if (!$recaptchaData->success) {
            $error = 'Ошибка: Проверка reCAPTCHA не удалась. Попробуйте снова.';
            // Вывести отладочную информацию
            error_log("reCAPTCHA ошибка: " . print_r($recaptchaData, true));
        } else {
            // Подготовка и выполнение запроса
            $stmt = $connection->prepare("SELECT id, password FROM users WHERE username = ?");
            if (!$stmt) {
                die('Ошибка подготовки запроса: ' . $connection->error);
            }
            $stmt->bind_param('s', $username);
            $stmt->execute();
            $stmt->bind_result($user_id, $hashed_password);
            $stmt->fetch();
            $stmt->close();

            if ($user_id && password_verify($password, $hashed_password)) {
                // Устанавливаем сессию
                $_SESSION['user_id'] = $user_id;
                header('Location: panel/m_panel.php'); // Редирект после успешного входа
                exit();
            } else {
                $error = "Неверное имя пользователя или пароль";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Вход</title>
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
        }

        .container {
            background-color: #1e1e1e;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.3);
            padding: 20px;
            width: 100%;
            max-width: 400px;
            text-align: center;
            display: flex;
            flex-direction: column;
            align-items: center;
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

        .error {
            color: red;
            font-weight: bold;
            margin-bottom: 20px;
        }

        .recaptcha-container {
            display: flex;
            justify-content: center;
            width: 100%;
            margin-top: 20px;
        }

        .g-recaptcha {
            display: inline-block;
            margin: 0 auto;
        }
    </style>
    <script>
        // Счётчик символов для username и password
        document.getElementById('username').addEventListener('input', function () {
            document.getElementById('username-count').textContent = `Осталось символов: ${27 - this.value.length}`;
        });

        document.getElementById('password').addEventListener('input', function () {
            document.getElementById('password-count').textContent = `Осталось символов: ${27 - this.value.length}`;
        });
    </script>
</head>
<body>
    <div class="container">
        <h1>Вход</h1>
        <?php if (!empty($error)): ?>
            <p class="error"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>
        <form id="login-form" method="post">
            <label for="username">Имя пользователя:</label>
            <input type="text" id="username" name="username" maxlength="27" required>
            <span id="username-count"></span>
            <br>
            <label for="password">Пароль:</label>
            <input type="password" id="password" name="password" maxlength="27" required>
            <span id="password-count"></span>
            <br>
            <div class="recaptcha-container">
                <div class="g-recaptcha" data-sitekey="6Ld6zEEqAAAAAFisdhuB0u-ElB0rub_5jdyFppSr"></div>
            </div>
            <button type="submit">Войти</button>
                <a href="mobile.php">
    <button type="button">Назад</button>
</a>
        </form>
    </div>
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
</body>
</html>