<?php
include "../../incl/lib/connection.php";
require "../../incl/lib/generatePass.php";
require "../../incl/lib/Captcha.php";
require_once "../../incl/lib/exploitPatch.php";

// Получение данных и обработка запроса
if(!empty($_POST["userName"]) && !empty($_POST["password"])) {
    $userName = ExploitPatch::remove($_POST["userName"]);
    $password = ExploitPatch::remove($_POST["password"]);

    if(!Captcha::validateCaptcha()) {
        exit("Invalid captcha response");
    }

    $pass = GeneratePass::isValidUsrname($userName, $password);
    if ($pass == -2) {
        $query = $db->prepare("UPDATE accounts SET isActive = 1 WHERE userName LIKE :userName");
        $query->execute(['userName' => $userName]);
        echo "<p class='success'>Account has been successfully activated.</p>";
    } elseif ($pass == 1) {
        echo "<p class='info'>Account is already activated.</p>";
    } else {
        echo "<p class='error'>Invalid password or non-existent account. <a href='activateAccount.php'>Try again</a></p>";
    }
} else {
    echo '<form method="post" class="activation-form">
            <label for="userName">Username:</label>
            <input type="text" name="userName" id="userName" class="input-field"><br>
            
            <label for="password">Password:</label>
            <input type="password" name="password" id="password" class="input-field"><br>';
            
    Captcha::displayCaptcha();

    echo '<input type="submit" value="Activate" class="submit-button"></form>';
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Account Activation</title>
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

        .activation-form {
            background-color: #2c2c2c;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }

        .activation-form label {
            font-size: 18px;
            margin-bottom: 10px;
            display: block;
        }

        .input-field {
            width: 100%;
            padding: 10px;
            margin-bottom: 20px;
            border: 1px solid #444;
            border-radius: 5px;
            background-color: #3c3c3c;
            color: #ffffff;
        }

        .submit-button {
            width: 100%;
            padding: 15px;
            background-color: #0072ff;
            border: none;
            border-radius: 5px;
            color: #ffffff;
            font-size: 18px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .submit-button:hover {
            background-color: #0056d6;
        }

        .success, .info, .error {
            margin-top: 20px;
            padding: 10px;
            border-radius: 5px;
            text-align: center;
        }

        .success {
            background-color: #28a745;
            color: #ffffff;
        }

        .info {
            background-color: #17a2b8;
            color: #ffffff;
        }

        .error {
            background-color: #dc3545;
            color: #ffffff;
        }

        a {
            color: #00c6ff;
            text-decoration: none;
            transition: color 0.3s;
        }

        a:hover {
            color: #0072ff;
        }
    </style>
</head>
<body>
</body>
</html>
