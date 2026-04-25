<?php
include "../incl/lib/connection.php"; // Подключаем файл с подключением к базе данных

// Получаем общее количество уровней
$queryLevels = $db->query("SELECT COUNT(*) as count FROM levels");
$totalLevels = $queryLevels->fetchColumn();

// Получаем количество комментариев под аккаунтами
$queryAccComments = $db->query("SELECT COUNT(*) as count FROM acccomments");
$totalAccComments = $queryAccComments->fetchColumn();

// Получаем количество комментариев под уровнями
$queryComments = $db->query("SELECT COUNT(*) as count FROM comments");
$totalComments = $queryComments->fetchColumn();

// Получаем количество пользователей
$queryUsers = $db->query("SELECT COUNT(*) as count FROM users");
$totalUsers = $queryUsers->fetchColumn();

// Получаем количество песен
$querySongs = $db->query("SELECT COUNT(*) as count FROM songs");
$totalSongs = $querySongs->fetchColumn();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Инструменты управления</title>
    <style>
        body {
            background-color: #1e1e1e;
            color: #ffffff;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 20px;
        }

        h1 {
            font-size: 36px;
            font-weight: 600;
            margin-bottom: 20px;
            background: linear-gradient(90deg, #00c6ff, #0072ff);
            -webkit-background-clip: text;
            color: transparent;
        }

        ul {
            list-style: none;
            padding: 0;
        }

        ul li {
            margin-bottom: 10px;
        }

        a {
            color: #ffffff;
            text-decoration: none;
            background-color: #0072ff;
            padding: 10px 20px;
            border-radius: 20px;
            display: inline-block;
            transition: background-color 0.3s, transform 0.3s;
        }

        a:hover {
            background-color: #00c6ff;
            transform: translateY(-3px);
        }

        .dashboard-link {
            display: inline-block;
            margin-bottom: 40px;
            padding: 15px 30px;
            font-size: 18px;
            background-color: #28a745;
            border-radius: 30px;
            text-transform: uppercase;
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .dashboard-link:hover {
            background-color: #218838;
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 200, 83, 0.4);
        }

        .metric-item {
            margin-bottom: 10px;
            font-size: 18px;
            color: #ffffff;
        }

        .metric-label {
            font-weight: bold;
            color: #00c6ff;
        }

        .metric-value {
            color: #ffffff;
        }
    </style>
</head>
<body>

<a href="../dashboard" class="dashboard-link">Check out the dashboard beta here</a>

<h1>Account management tools:</h1>
<ul>
    <?php
    function listdir($dir) {
        $dirstring = "";
        $files = scandir($dir);
        foreach ($files as $file) {
            if (pathinfo($file, PATHINFO_EXTENSION) == "php" AND $file != "index.php") {
                $dirstring .= "<li><a href='$dir/$file'>$file</a></li>";
            }
        }
        return $dirstring;
    }

    echo listdir("account");
    ?>
</ul>

<h1>Upload related tools:</h1>
<ul>
    <?php
    echo listdir(".");
    ?>
</ul>

<h1>The cron job (fixing CPs, autoban, etc.)</h1>
<ul>
    <li><a href='cron/cron.php'>cron.php</a></li>
</ul>

<h1>Songs tools:</h1>
<ul>
    <?php
    echo listdir("songs");
    ?>
</ul>

<h1>GDPS Info:</h1>
<p class="metric-item"><span class="metric-label">Всего аккаунтов:</span> <span class="metric-value"><?php echo $totalUsers; ?></span></p>
<p class="metric-item"><span class="metric-label">Количество комментариев под аккаунтом:</span> <span class="metric-value"><?php echo $totalAccComments; ?></span></p>
<p class="metric-item"><span class="metric-label">Количество уровней:</span> <span class="metric-value"><?php echo $totalLevels; ?></span></p>
<p class="metric-item"><span class="metric-label">Количество комментариев под уровнем:</span> <span class="metric-value"><?php echo $totalComments; ?></span></p>
<p class="metric-item"><span class="metric-label">Количество песен на GDPS:</span> <span class="metric-value"><?php echo $totalSongs; ?></span></p>

</body>
</html>
