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
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="stylesheet" href="path/to/your/styles.css"> <!-- Подключаем файл стилей -->
    <style>
        .menubar {
            background-color: #1e2124;
            color: #d6ddde;
            padding: 10px;
            text-align: center;
        }
        .content {
            background-color: #36393e;
            color: #a7a8aa;
            padding: 20px;
            margin: 20px;
        }
        html, body {
            height: 100%;
            background-color: #36393e;
            margin: 0;
            font-family: Arial, sans-serif;
        }
        .container-box {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            height: 100%;
        }
        .buffer {
            margin: 20px;
        }
        .btn-primary {
            background-color: #212529;
            border-color: #212529;
            color: #d6ddde;
            padding: 10px 20px;
            border: none;
            cursor: pointer;
        }
        .btn-primary:hover {
            background-color: #47494e;
            border-color: #47494e;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        table, th, td {
            border: 1px solid #d6ddde;
        }
        th, td {
            padding: 10px;
            text-align: center;
        }
        th {
            background-color: #1e2124;
            color: #d6ddde;
        }
        tr:nth-child(even) {
            background-color: #4e545b;
        }
    </style>
</head>
<body>
    <div class="container-box">
        <div class="menubar">
            <h1>Dashboard</h1>
        </div>
        <div class="content">
            <table>
                <thead>
                    <tr>
                        <th>Metric</th>
                        <th>Count</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Total Levels</td>
                        <td><?php echo $totalLevels; ?></td>
                    </tr>
                    <tr>
                        <td>Account Comments</td>
                        <td><?php echo $totalAccComments; ?></td>
                    </tr>
                    <tr>
                        <td>Comments on Levels</td>
                        <td><?php echo $totalComments; ?></td>
                    </tr>
                    <tr>
                        <td>Total Users</td>
                        <td><?php echo $totalUsers; ?></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
