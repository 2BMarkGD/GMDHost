<?php
include "../../incl/lib/connection.php";
include_once "../../config/security.php";
require "../../incl/lib/generatePass.php";
require_once "../../incl/lib/exploitPatch.php";
include_once "../../incl/lib/defuse-crypto.phar";

use Defuse\Crypto\KeyProtectedByPassword;
use Defuse\Crypto\Crypto;
use Defuse\Crypto\Key;

$userName = ExploitPatch::remove($_POST["userName"]);
$oldpass = $_POST["oldpassword"];
$newpass = $_POST["newpassword"];
$salt = "";

if ($userName != "" AND $newpass != "" AND $oldpass != "") {
    $pass = GeneratePass::isValidUsrname($userName, $oldpass);
    if ($pass == 1) {
        // Создание хэша пароля
        $passhash = password_hash($newpass, PASSWORD_DEFAULT);
        $query = $db->prepare("UPDATE accounts SET password=:password, salt=:salt WHERE userName=:userName");
        $query->execute([':password' => $passhash, ':userName' => $userName, ':salt' => $salt]);
        GeneratePass::assignGJP2($accid, $pass);
        echo "<p class='success'>Password changed successfully. <a href='..'>Go back to tools</a></p>";

        // Дешифровка сохранения
        $query = $db->prepare("SELECT accountID FROM accounts WHERE userName=:userName");
        $query->execute([':userName' => $userName]);
        $accountID = $query->fetchColumn();
        $saveData = file_get_contents("../../data/accounts/$accountID");

        if (file_exists("../../data/accounts/keys/$accountID")) {
            $protected_key_encoded = file_get_contents("../../data/accounts/keys/$accountID");
            if ($protected_key_encoded != "") {
                $protected_key = KeyProtectedByPassword::loadFromAsciiSafeString($protected_key_encoded);
                $user_key = $protected_key->unlockKey($oldpass);

                try {
                    $saveData = Crypto::decrypt($saveData, $user_key);
                } catch (Defuse\Crypto\Exception\WrongKeyOrModifiedCiphertextException $ex) {
                    exit("Unable to update save data encryption");
                }

                file_put_contents("../../data/accounts/$accountID", $saveData);
                file_put_contents("../../data/accounts/keys/$accountID", "");
            }
        }
    } else {
        echo "<p class='error'>Invalid old password or non-existent account. <a href='changePassword.php'>Try again</a></p>";
    }
} else {
    echo '<form action="changePassword.php" method="post" class="password-change-form">
            <label for="userName">Username:</label>
            <input type="text" name="userName" id="userName" class="input-field"><br>

            <label for="oldpassword">Old password:</label>
            <input type="password" name="oldpassword" id="oldpassword" class="input-field"><br>

            <label for="newpassword">New password:</label>
            <input type="password" name="newpassword" id="newpassword" class="input-field"><br>

            <input type="submit" value="Change" class="submit-button">
        </form>';
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Change Password</title>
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

        .password-change-form {
            background-color: #2c2c2c;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }

        .password-change-form label {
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
