<?php
session_start();
require 'config/config.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $stmt = $connection->prepare("SELECT id, password FROM users WHERE username = ?");
    if (!$stmt) {
        die('Ошибка: ' . $connection->error);
    }

    $stmt->bind_param('s', $username);
    $stmt->execute();
    $stmt->bind_result($user_id, $hashed_password);
    $stmt->fetch();
    $stmt->close();

    if ($user_id && password_verify($password, $hashed_password)) {
        $_SESSION['user_id'] = $user_id;
        header('Location: panel/panel.php');
        exit();
    } else {
        $error = "Неверное имя пользователя или пароль";
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Вход</title>

<style>
body {
    background-color: #121212;
    color: #ffffff;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
    margin: 0;
    background-image: url('bg.svg');
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
}

.container {
    background-color: #1e1e1e;
    border-radius: 8px;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.3);
    padding: 20px;
    width: 100%;
    max-width: 400px;
    text-align: center;
}

h1 {
    font-size: 32px;
    color: #00c6ff;
    margin-bottom: 20px;
}

label {
    display: block;
    margin: 10px 0 5px;
    text-align: left;
}

input {
    background-color: #333;
    border: 1px solid #444;
    border-radius: 4px;
    color: #ffffff;
    padding: 10px;
    width: 100%;
    margin-bottom: 10px;
    font-size: 16px;
}

.counter {
    font-size: 12px;
    color: #aaa;
    text-align: right;
    margin-bottom: 10px;
}

button {
    background-color: #0072ff;
    color: #ffffff;
    border: none;
    padding: 10px;
    font-size: 16px;
    cursor: pointer;
    border-radius: 30px;
    width: 100%;
    transition: 0.3s;
}

button:hover {
    background-color: #005bb5;
}

.error {
    color: red;
    font-weight: bold;
    margin-bottom: 15px;
}
</style>
</head>

<body>

<div class="container">
<h1>Вход</h1>

<?php if (!empty($error)): ?>
<p class="error"><?= htmlspecialchars($error) ?></p>
<?php endif; ?>

<form method="post">

<label for="username">Имя пользователя:</label>
<input type="text" id="username" name="username" maxlength="27" required>
<div id="username-count" class="counter"></div>

<label for="password">Пароль:</label>
<input type="password" id="password" name="password" maxlength="27" required>
<div id="password-count" class="counter"></div>

<button type="submit">Войти</button>

</form>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {

    const username = document.getElementById('username');
    const password = document.getElementById('password');

    const userCount = document.getElementById('username-count');
    const passCount = document.getElementById('password-count');

    username.addEventListener('input', () => {
        userCount.textContent = `Осталось символов: ${27 - username.value.length}`;
    });

    password.addEventListener('input', () => {
        passCount.textContent = `Осталось символов: ${27 - password.value.length}`;
    });

});
</script>

</body>
</html>
