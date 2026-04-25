<?php
// Подключение к базе данных
$host = '127.0.0.1';
$port = 3306;
$username = 'root';
$password = 'Q92G3Exu!';
$dbname = 'gdps_system';

$connection = new mysqli($host, $username, $password, $dbname, $port);

if ($connection->connect_errno) {
    die('Ошибка подключения: ' . $connection->connect_error);
}

$connection->set_charset('utf8mb4');

// Получение gdpsid из URL
$gdpsid = isset($_GET['gdpsid']) ? intval($_GET['gdpsid']) : 0;

if ($gdpsid <= 0) {
    die('Некорректный ID GDPS.');
}

// Получение ID пользователя из сеанса
session_start();
$user_id = isset($_SESSION['user_id']) ? intval($_SESSION['user_id']) : 0;

if ($user_id <= 0) {
    die('Пользователь не авторизован.');
}

// Проверка существования GDPS и соответствие пользователю
$sql = "SELECT user_id FROM gdps_list WHERE id = ?";
$stmt = $connection->prepare($sql);
$stmt->bind_param('i', $gdpsid);
$stmt->execute();
$result = $stmt->get_result();
$gdps = $result->fetch_assoc();

if (!$gdps) {
    die('GDPS не найден.');
}

$gdps_user_id = $gdps['user_id'];

if ($user_id !== $gdps_user_id) {
    die('У вас нет прав на управлением этого GDPS.');
}

$connection->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Выбор ОС</title>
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
        input[type="text"] {
            width: 100%;
            padding: 10px;
            border: 1px solid #333;
            border-radius: 4px;
            background-color: #2c2c2c;
            color: #e0e0e0;
            margin-bottom: 10px;
        }
        input[type="hidden"] {
            display: none;
        }
    </style>
    <script>
        function showModal() {
            document.getElementById('osModal').style.display = 'block';
        }

        function closeModal() {
            document.getElementById('osModal').style.display = 'none';
        }

        function showFields() {
            var os = document.querySelector('input[name="os"]:checked');
            var osFields = document.getElementById('osFields');
            osFields.innerHTML = '';
            if (os) {
                var selectedOS = os.value.toLowerCase();
                var osInput = document.createElement('input');
                osInput.type = 'text';
                osInput.name = selectedOS + '_link';
                osInput.placeholder = 'Введите ссылку для ' + os.value;
                osInput.addEventListener('input', validateLink);

                var osWarnInput = document.createElement('input');
                osWarnInput.type = 'hidden';
                osWarnInput.name = selectedOS + '_warn';
                osWarnInput.value = '1';

                osFields.appendChild(osInput);
                var warnNote = document.createElement('p');
                warnNote.textContent = 'Этот сообщение предупреждает, что GMDhost не несет ответственность за неоригинальную ссылку.';
                osFields.appendChild(warnNote);
                osFields.appendChild(osWarnInput);
            }
        }

        function validateLink() {
            var osInput = document.querySelector('input[name$="_link"]');
            var submitButton = document.querySelector('button[type="submit"]');
            var urlPattern = /^(https?:\/\/)/;

            if (osInput && urlPattern.test(osInput.value)) {
                submitButton.classList.remove('hidden');
            } else {
                submitButton.classList.add('hidden');
            }
        }

        function addGdpsidToForm() {
            var form = document.querySelector('form');
            var gdpsid = '<?php echo htmlspecialchars($gdpsid, ENT_QUOTES, 'UTF-8'); ?>';
            form.action = 'create_files.php?gdpsid=' + gdpsid;
        }
    </script>
</head>
<body onload="addGdpsidToForm()">
    <div class="container">
        <h1>Выберите ОС:</h1>
        <button onclick="showModal()">Выбрать ОС</button>
        <form method="post">
            <input type="hidden" name="gdpsid" value="<?php echo htmlspecialchars($gdpsid, ENT_QUOTES, 'UTF-8'); ?>">
            <div id="osFields"></div>
            <div class="form-actions">
                <button type="submit" class="hidden">Сохранить ссылку</button>
            </div>
        </form>
    </div>

    <!-- Модальное окно -->
    <div id="osModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal()">&times;</span>
            <h2>Выберите ОС</h2>
            <div class="os-list">
                <label><input type="radio" name="os" value="Windows" onclick="showFields()"> Windows</label>
                <label><input type="radio" name="os" value="Linux" onclick="showFields()"> Linux</label>
                <label><input type="radio" name="os" value="MacOS" onclick="showFields()"> MacOS</label>
                <label><input type="radio" name="os" value="Android" onclick="showFields()"> Android</label>
                <label><input type="radio" name="os" value="IOS" onclick="showFields()"> iOS</label>
            </div>
        </div>
    </div>
</body>
</html>
