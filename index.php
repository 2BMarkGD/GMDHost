<?php
session_start();
require 'incl/config/config.php'; // Подключение к серверу MySQL без выбора базы данных
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Главная страница</title>
    <style>
        body {
            background-color: #121212;
            color: #ffffff;
            overflow: hidden; /* Убираем прокрутку */
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background-image: url('bg.svg');
            background-size: cover; /* Масштабирует изображение, чтобы оно покрывало весь экран */
            background-position: center; /* Центрирует изображение */
            background-repeat: no-repeat; /* Не повторяет изображение */
            margin: 0;
            padding: 0;
        }
        
        .container {
    max-width: 800px;
    margin: 50px auto;
    padding: 20px;
    background: #333;
    border-radius: 8px;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.2);
}

        .header {
            text-align: center;
            margin-bottom: 50px;
            width: 100%;
        }

        .header h1 {
            font-size: 48px;
            font-weight: 600;
            margin-bottom: 20px;
            background: linear-gradient(90deg, #00c6ff, #0072ff);
            -webkit-background-clip: text;
            color: transparent;
        }

        .auth-links {
            display: flex;
            gap: 20px;
            justify-content: center;
            margin-top: 20px;
        }

        .auth-links a {
            background-color: #0072ff;
            color: #ffffff;
            padding: 15px 30px;
            border: none;
            border-radius: 30px;
            font-size: 18px;
            text-transform: uppercase;
            cursor: pointer;
            transition: transform 0.3s, box-shadow 0.3s;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .auth-links a:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 114, 255, 0.4);
        }

        .button-container {
            display: flex;
            justify-content: center;
            gap: 30px;
            margin-top: 50px;
        }

        .button-container a {
            display: inline-block;
            text-align: center;
            text-decoration: none;
            color: #ffffff;
        }

        .button-container img {
            width: 75%; /* Уменьшение ширины изображения до 75% */
            height: 70%; /* Уменьшение высоты изображения до 75% */
            border-radius: 15px;
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .button-container img:hover {
            transform: translateY(-10px);
            box-shadow: 0 10px 20px rgba(0, 114, 255, 0.4);
        }

        .button-label {
            margin-top: 10px;
            font-size: 18px;
        }
    </style>
</head>
<body>
    <div class="container">
    <div class="header">
        <h1>GMDhost</h1>
        <div class="auth-links">
            <a href="incl/login.php">Войти</a>
            <a href="incl/register.php">Регистрация</a>

        </div>
    </div>
    
            <div class="auth-links"><a href="donate.php">Задонатить</a></div>
                <div class="header">
                    <h1>Мои социальные сети</h1>

    <div class="button-container">
        <a href="https://discord.gg/MqKFfrWm">
            <img src="discord.png" alt="Картинка 1">
            <div class="button-label">Discord</div>
        </a>
        <a href="https://twitter.com/ZydMRErKKy97Dd8">
            <img src="twitter.png" alt="Картинка 2">
            <div class="button-label">Twitter</div>
        </a>
        <a href="https://www.youtube.com/@2BMarkGD">
            <img src="youtube.png" alt="Картинка 3">
            <div class="button-label">YouTube</div>
        </a>
    </div>

</body>
</html>