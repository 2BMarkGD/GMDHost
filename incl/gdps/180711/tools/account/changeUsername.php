<?php
include "../../incl/lib/connection.php";
require "../../incl/lib/generatePass.php";
require_once "../../incl/lib/exploitPatch.php";

$userName = ExploitPatch::remove($_POST["userName"]);
$newusr = ExploitPatch::remove($_POST["newusr"]);
$password = ExploitPatch::remove($_POST["password"]);

if ($userName != "" AND $newusr != "" AND $password != "") {
    $pass = GeneratePass::isValidUsrname($userName, $password);
    if ($pass == 1) {
        if (strlen($newusr) > 20) {
            exit("<p class='error'>Username too long - 20 characters max. <a href='changeUsername.php'>Try again</a></p>");
        }
        $query = $db->prepare("UPDATE accounts SET username=:newusr WHERE userName=:userName");	
        $query->execute([':newusr' => $newusr, ':userName' => $userName]);
        if ($query->rowCount() == 0) {
            echo "<p class='error'>Invalid password or nonexistent account. <a href='changeUsername.php'>Try again</a></p>";
        } else {
            echo "<p class='success'>Username changed successfully. <a href='..'>Go back to tools</a></p>";
        }
    } else {
        echo "<p class='error'>Invalid password or nonexistent account. <a href='changeUsername.php'>Try again</a></p>";
    }
} else {
    echo '<form action="changeUsername.php" method="post" class="username-change-form">
            <label for="userName">Old username:</label>
            <input type="text" name="userName" id="userName" class="input-field"><br>

            <label for="newusr">New username:</label>
            <input type="text" name="newusr" id="newusr" class="input-field"><br>

            <label for="password">Password:</label>
            <input type="password" name="password" id="password" class="input-field"><br>

            <input type="submit" value="Change" class="submit-button">
        </form>';
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Change Username</title>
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

        .username-change-form {
            background-color: #2c2c2c;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }

        .username-change-form label {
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

        .success, .error {
            margin-top: 20px;
            padding: 10px;
            border-radius: 5px;
            text-align: center;
        }

        .success {
            background-color: #28a745;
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
