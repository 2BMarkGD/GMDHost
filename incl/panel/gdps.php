<?php
// Файл create_gdps.php
session_start();

// Проверка, был ли отправлен POST запрос
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Здесь происходит создание GDPS
    // Если создание успешно
    $_SESSION['gdps_created'] = true;
    header('Location: ../GDPS_Create/create_gdps.php');
    exit();
}

// Проверка, был ли GDPS создан
$gdps_created = isset($_SESSION['gdps_created']) ? $_SESSION['gdps_created'] : false;
if ($gdps_created) {
    // Сбрасываем флаг после показа сообщения
    unset($_SESSION['gdps_created']);
}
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

        <?php if ($gdps_created): ?>
            <p>Ваш ГДПС был успешно создан!</p>
            <a href="panel.php">Вернуться в панель</a>
        <?php else: ?>
            <form action="gdps.php" method="post">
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

                var width = 0;
                var interval = setInterval(function() {
                    if (width >= 100) {
                        clearInterval(interval);
                        setTimeout(function() {
                            // Переход на ту же страницу, чтобы отобразить сообщение
                            window.location.href = 'gdps.php?success=1';
                        }, 1000);
                    } else {
                        width += 10;
                        progressBar.style.width = width + '%';
                        progressBar.textContent = width + '%';
                    }
                }, 500);
            });

            gdpsNameInput.addEventListener('input', function() {
                this.value = this.value.replace(/[^a-zA-Z0-9]/g, '');
            });
        });
    </script>
</body>
</html>