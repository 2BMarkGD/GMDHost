<?php
session_start();
require '../config/config.php';

// Проверка авторизации пользователя
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

$currentUserId = $_SESSION['user_id'];

// Получение номера GDPS из параметра URL
$gdpsId = $_GET['gdps_id'] ?? null;

// Проверка существования GDPS и прав доступа
if ($gdpsId) {
    // Подключение к базе данных gdps_system
    $conn = new mysqli($host, $username, $password, $dbname, $port);

    // Проверка соединения с базой данных
    if ($conn->connect_error) {
        die("Ошибка соединения с базой данных: " . $conn->connect_error);
    }

    $query = "SELECT db_name, user_id FROM gdps_list WHERE id = ? LIMIT 1";
    $stmt = $conn->prepare($query);

    if ($stmt) {
        $stmt->bind_param('i', $gdpsId);
        if ($stmt->execute()) {
            $result = $stmt->get_result();

            if ($result->num_rows > 0) {
                $gdps = $result->fetch_assoc();

                // Проверка прав доступа для создателя
                if ($gdps['user_id'] !== $currentUserId) {
                    die("Ошибка: доступ запрещен. Только создатель GDPS имеет доступ.");
                } else {
                    $dbName = $gdps['db_name'];
                    $configFilePath = "../$dbName/config/dailyChests.php";

                    // Проверка существования файла конфигурации
                    if (file_exists($configFilePath)) {
                        include $configFilePath;

                        // Обработка формы для обновления конфигурации сундуков
                        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                            // Сохранение изменений
                            $chestsConfig = [
                                'chest1minOrbs' => $_POST['chest1minOrbs'],
                                'chest1maxOrbs' => $_POST['chest1maxOrbs'],
                                'chest1minDiamonds' => $_POST['chest1minDiamonds'],
                                'chest1maxDiamonds' => $_POST['chest1maxDiamonds'],
                                'chest1minKeys' => $_POST['chest1minKeys'],
                                'chest1maxKeys' => $_POST['chest1maxKeys'],
                                'chest1wait' => $_POST['chest1wait'],
                                'chest2minOrbs' => $_POST['chest2minOrbs'],
                                'chest2maxOrbs' => $_POST['chest2maxOrbs'],
                                'chest2minDiamonds' => $_POST['chest2minDiamonds'],
                                'chest2maxDiamonds' => $_POST['chest2maxDiamonds'],
                                'chest2minKeys' => $_POST['chest2minKeys'],
                                'chest2maxKeys' => $_POST['chest2maxKeys'],
                                'chest2wait' => $_POST['chest2wait']
                            ];

                            $configContent = "<?php\n";
                            foreach ($chestsConfig as $key => $value) {
                                $configContent .= "\$$key = " . var_export($value, true) . ";\n";
                            }
                            $configContent .= "?>";

                            if (file_put_contents($configFilePath, $configContent) !== false) {
                                echo "<p>Изменения сохранены.</p>";
                            } else {
                                echo "<p style='color: red;'>Ошибка сохранения изменений.</p>";
                            }
                        }

                    } else {
                        die("Ошибка: файл конфигурации сундуков не найден: $configFilePath");
                    }
                }
            } else {
                die("Ошибка: GDPS с указанным ID не найден.");
            }
        } else {
            die("Ошибка выполнения запроса к базе данных.");
        }
    } else {
        die("Ошибка подготовки запроса к базе данных.");
    }
} else {
    die("Ошибка: ID GDPS не указан в URL.");
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Форма</title>
    <link rel="stylesheet" href="style.css">
    <style>        body {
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
        }</style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Настройки сундуков</h1>
        </div>
        <form method="POST">
            <div class="form-group">
                <label>Малый сундук - Орбы:</label>
                <div class="input-group">
                    <span>От</span>
                    <input type="number" id="small-chest-orbs-from" name="chest1minOrbs" value="<?php echo isset($chest1minOrbs) ? htmlspecialchars($chest1minOrbs) : ''; ?>">
                    <span>До</span>
                    <input type="number" id="small-chest-orbs-to" name="chest1maxOrbs" value="<?php echo isset($chest1maxOrbs) ? htmlspecialchars($chest1maxOrbs) : ''; ?>">
                </div>
            </div>
            <div class="form-group">
                <label>Алмазы:</label>
                <div class="input-group">
                    <span>От</span>
                    <input type="number" id="small-chest-diamonds-from" name="chest1minDiamonds" value="<?php echo isset($chest1minDiamonds) ? htmlspecialchars($chest1minDiamonds) : ''; ?>">
                    <span>До</span>
                    <input type="number" id="small-chest-diamonds-to" name="chest1maxDiamonds" value="<?php echo isset($chest1maxDiamonds) ? htmlspecialchars($chest1maxDiamonds) : ''; ?>">
                </div>
            </div>
            <div class="form-group">
                <label>Ключи:</label>
                <div class="input-group">
                    <span>От</span>
                    <input type="number" id="small-chest-keys-from" name="chest1minKeys" value="<?php echo isset($chest1minKeys) ? htmlspecialchars($chest1minKeys) : ''; ?>">
                    <span>До</span>
                    <input type="number" id="small-chest-keys-to" name="chest1maxKeys" value="<?php echo isset($chest1maxKeys) ? htmlspecialchars($chest1maxKeys) : ''; ?>">
                </div>
            </div>
            <div class="form-group">
                <label>Таймаут в секундах:</label>
                <input type="number" id="small-chest-timeout" name="chest1wait" value="<?php echo isset($chest1wait) ? htmlspecialchars($chest1wait) : ''; ?>">
            </div>
            <div class="form-group">
                <label>Большой сундук - Орбы:</label>
                <div class="input-group">
                    <span>От</span>
                    <input type="number" id="large-chest-orbs-from" name="chest2minOrbs" value="<?php echo isset($chest2minOrbs) ? htmlspecialchars($chest2minOrbs) : ''; ?>">
                    <span>До</span>
                    <input type="number" id="large-chest-orbs-to" name="chest2maxOrbs" value="<?php echo isset($chest2maxOrbs) ? htmlspecialchars($chest2maxOrbs) : ''; ?>">
                </div>
            </div>
            <div class="form-group">
                <label>Алмазы:</label>
                <div class="input-group">
                    <span>От</span>
                    <input type="number" id="large-chest-diamonds-from" name="chest2minDiamonds" value="<?php echo isset($chest2minDiamonds) ? htmlspecialchars($chest2minDiamonds) : ''; ?>">
                    <span>До</span>
                    <input type="number" id="large-chest-diamonds-to" name="chest2maxDiamonds" value="<?php echo isset($chest2maxDiamonds) ? htmlspecialchars($chest2maxDiamonds) : ''; ?>">
                </div>
            </div>
            <div class="form-group">
                <label>Ключи:</label>
                <div class="input-group">
                    <span>От</span>
                    <input type="number" id="large-chest-keys-from" name="chest2minKeys" value="<?php echo isset($chest2minKeys) ? htmlspecialchars($chest2minKeys) : ''; ?>">
                    <span>До</span>
                    <input type="number" id="large-chest-keys-to" name="chest2maxKeys" value="<?php echo isset($chest2maxKeys) ? htmlspecialchars($chest2maxKeys) : ''; ?>">
                </div>
            </div>
            <div class="form-group">
                <label>Таймаут в секундах:</label>
                <input type="number" id="large-chest-timeout" name="chest2wait" value="<?php echo isset($chest2wait) ? htmlspecialchars($chest2wait) : ''; ?>">
            </div>
            <div class="form-group">
                <button type="submit">Сохранить изменения</button>
            </div>
        </form>
    </div>
</body>
</html>