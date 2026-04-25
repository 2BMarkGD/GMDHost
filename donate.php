<?php
session_start();
require 'config.php'; // Подключение к серверу MySQL без выбора базы данных
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no">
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
            touch-action: pan-x pan-y; /* Предотвращает масштабирование и прокрутку */
            overflow-x: hidden; /* Отключает горизонтальную прокрутку */
                                    background-image: url('bg.svg');
            background-size: cover; /* Масштабирует изображение, чтобы оно покрывало весь экран */
            background-position: center; /* Центрирует изображение */
            background-repeat: no-repeat; /* Не повторяет изображение */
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
            max-width: 1000px; /* Расширен максимальный размер контейнера */
            width: 100%;
            margin: 0 auto;
        }

        .partner-content {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            margin-bottom: 30px; /* Увеличен отступ между элементами */
            padding: 0 50px; /* Отступы с обеих сторон для центрирования */
        }

        .crypto-info {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            margin-bottom: 10px; /* Отступ между изображением и текстом */
            width: 100%;
            box-sizing: border-box; /* Учитывает padding и border в ширину элемента */
        }

        .crypto-image {
            max-width: 60px; /* Уменьшена максимальная ширина изображения */
            height: auto;
            margin-bottom: 10px; /* Отступ снизу изображения */
        }

        .qr-code {
            max-width: 250px; /* Максимальная ширина QR-кода */
            height: auto;
            margin-top: 20px; /* Отступ между текстом и QR-кодом */
            display: block;
            border-radius: 15px; /* Скругление углов QR-кода */
            border: 3px solid #cccccc; /* Серая обводка */
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.5); /* Тень для улучшения видимости */
        }

        .partner-info {
            text-align: center;
        }

        .partner-section h2 {
            font-size: 28px; /* Увеличен размер шрифта заголовка */
            font-weight: 500;
            color: #ffffff;
            margin-bottom: 10px;
        }

        .partner-section .partner-name {
            font-size: 22px; /* Увеличен размер шрифта названия */
            font-weight: 400;
            color: #ffffff;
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

        .address {
            font-size: 18px;
            color: #ffffff;
            margin-top: 10px;
            line-height: 1.5; /* Расстояние между строками для удобства чтения */
            word-break: break-word; /* Разрыв длинных слов */
            padding: 0 20px; /* Равномерные отступы по бокам */
            box-sizing: border-box; /* Учитывает padding и border в ширину элемента */
        }
    </style>
</head>
<body>

    <div class="header">
        <h1>Пожалуйста задонатьте мне</h1>
        <div class="auth-links">
            <a href="index.php">На главную</a>
        </div>
    </div>

    <div class="partner-section">
        <!-- TON -->
        <div class="partner-content">
            <div class="crypto-info">
                <img src="TON.png" alt="TON" class="crypto-image">
                <div class="partner-name">TON</div>
                <img src="TonQRCode.png" alt="TON QR Code" class="qr-code">
                <div class="address">
                    <div>TON адрес:</div>
                    <div>UQCilgK-HOpYfdVSO7dqsZD5Akmf75dr1RcS7a_IQvIrcf1a</div>
                </div>
            </div>
        </div>

        <!-- USDT TRC20 -->
        <div class="partner-content">
            <div class="crypto-info">
                <img src="USDT2.png" alt="USDT TRC20" class="crypto-image">
                <div class="partner-name">USDT TRC20</div>
                <img src="USDT(TRC20).png" alt="USDT TRC20 QR Code" class="qr-code">
                <div class="address">
                    <div>USDT (TRC20) адрес:</div>
                    <div>TTewFSVrqBwrefu71ouS9NEofkwEMyy3SH</div>
                </div>
            </div>
        </div>

        <!-- USDT TON -->
        <div class="partner-content">
            <div class="crypto-info">
                <img src="USDTTON.png" alt="USDT TON" class="crypto-image">
                <div class="partner-name">USDT TON</div>
                <img src="USDT(TON).png" alt="USDT TON QR Code" class="qr-code">
                <div class="address">
                    <div>USDT (TON) адрес:</div>
                    <div>UQCilgK-HOpYfdVSO7dqsZD5Akmf75dr1RcS7a_IQvIrcf1a</div>
                </div>
            </div>
        </div>

        <!-- BTC -->
        <div class="partner-content">
            <div class="crypto-info">
                <img src="BTCI.png" alt="BTC" class="crypto-image">
                <div class="partner-name">BTC</div>
                <img src="BTCQR.png" alt="BTC QR Code" class="qr-code">
                <div class="address">
                    <div>BTC адрес:</div>
                    <div>12UUM9rLhry4CsqDuVF5wHBHv7mySmAoYj</div>
                </div>
            </div>
        </div>
    </div>

</body>
</html>