<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cron Job Status</title>
    <style>
        body {
            background-color: #1e1e1e;
            color: #ffffff;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .container {
            background-color: #2c2c2c;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            width: 500px;
            max-width: 100%;
            text-align: center;
        }
        h1 {
            color: #ffffff;
            margin-bottom: 20px;
        }
        p {
            color: #ffffff;
            font-size: 18px;
        }
        .status {
            margin-top: 20px;
            padding: 10px;
            border-radius: 5px;
            background-color: #28a745;
            color: #ffffff;
        }
        .error {
            background-color: #dc3545;
        }
        .log {
            font-size: 14px;
            color: #cccccc;
            margin-top: 20px;
            text-align: left;
        }
        .log pre {
            white-space: pre-wrap;
            word-break: break-all;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Cron Job Status</h1>
        <?php
        chdir(dirname(__FILE__));
        if(function_exists("set_time_limit")) set_time_limit(0);

        // Log start
        echo '<p class="status">Starting cron job...</p>';
        
        include "fixcps.php";
        echo '<p class="status">fixcps.php executed.</p>';
        ob_flush();
        flush();

        include "autoban.php";
        echo '<p class="status">autoban.php executed.</p>';
        ob_flush();
        flush();

        include "friendsLeaderboard.php";
        echo '<p class="status">friendsLeaderboard.php executed.</p>';
        ob_flush();
        flush();

        include "removeBlankLevels.php";
        echo '<p class="status">removeBlankLevels.php executed.</p>';
        ob_flush();
        flush();

        include "songsCount.php";
        echo '<p class="status">songsCount.php executed.</p>';
        ob_flush();
        flush();

        include "fixnames.php";
        echo '<p class="status">fixnames.php executed.</p>';
        ob_flush();
        flush();

        echo '<p class="status">CRON job completed successfully.</p>';

        // Log end
        file_put_contents("../logs/cronlastrun.txt", time());

        // Read log file
        $logContent = file_get_contents("../logs/cronlastrun.txt");
        ?>
        <div class="log">
            <p><strong>Last Cron Job Run:</strong></p>
            <pre><?php echo date('Y-m-d H:i:s', (int) $logContent); ?></pre>
        </div>
    </div>
</body>
</html>
