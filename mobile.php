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
            background-color: #121212; /* Сделан фон темнее */
            color: #ffffff;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            margin: 0;
            padding: 0;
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

        .partner-section {
            text-align: center;
            padding: 20px;
            max-width: 600px;
            width: 100%;
            margin: 20px auto;
        }

        .partner-section .partner-content {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }

        .partner-section h2 {
            font-size: 24px;
            font-weight: 500;
            color: #ffffff;
            margin-bottom: 10px;
        }

        .partner-section .partner-name {
            font-size: 20px;
            font-weight: 400;
            color: #ffffff;
            margin-bottom: 10px;
        }

        .partner-section img {
            height: 100px; /* Увеличение размера логотипа в 2 раза */
            width: auto;
            margin-bottom: 10px;
        }

        .partner-section a {
            color: #00c6ff;
            text-decoration: none;
            font-weight: bold;
            font-size: 18px;
            transition: color 0.3s;
        }

        .partner-section a:hover {
            color: #0072ff;
        }
    </style>
</head>
<body>

    <div class="header">
        <h1>GMDhost</h1>
        <div class="auth-links">
            <a href="incl/m_login.php">Войти</a>
            <a href="incl/m_register.php">Регистрация</a>
        </div>
                <div class="auth-links">
            <a href="donate.php">Задонатить</a>
    </div>
    </div>

    <div class="partner-section">

        <div class="partner-content">
            <img src="" alt="">
            <div class="partner-name"></div>
            <a href="" target="_blank"></a>
        </div>
    </div>

</body>
</html>