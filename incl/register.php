<?php
session_start();
require 'config/config.php';

// Подключение к базе
$connection = new mysqli($host, $username, $password, $dbname, $port);

if ($connection->connect_errno) {
    die('Ошибка подключения: ' . $connection->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // Honeypot (антибот)
    if (!empty($_POST['website'])) {
        die('Bot detected');
    }

    $user = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);

    // Проверка пользователя
    $stmt = $connection->prepare("SELECT id FROM users WHERE username = ?");
    $stmt->bind_param("s", $user);
    $stmt->execute();
    $stmt->store_result();

    // Проверка email
    $stmtEmail = $connection->prepare("SELECT id FROM users WHERE email = ?");
    $stmtEmail->bind_param("s", $email);
    $stmtEmail->execute();
    $stmtEmail->store_result();

    if ($stmt->num_rows > 0) {
        $message = 'Такой пользователь уже зарегистрирован.';
    } elseif ($stmtEmail->num_rows > 0) {
        $message = 'Эта почта уже используется.';
    } else {

        $stmtInsert = $connection->prepare(
            "INSERT INTO users (username, email, password) VALUES (?, ?, ?)"
        );
        $stmtInsert->bind_param("sss", $user, $email, $password);

        if ($stmtInsert->execute()) {
            header('Location: login.php');
            exit();
        } else {
            $message = 'Ошибка: ' . $connection->error;
        }

        $stmtInsert->close();
    }

    $stmt->close();
    $stmtEmail->close();
}

$connection->close();
?>

<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<title>Регистрация</title>

<style>
body {
    background: #121212;
    color: white;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
}
.container {
    background: #1e1e1e;
    padding: 20px;
    border-radius: 8px;
    width: 350px;
}
input {
    width: 100%;
    margin-bottom: 10px;
    padding: 10px;
}
button {
    width: 100%;
    padding: 10px;
}
.error { color: red; }
</style>

</head>
<body>

<div class="container">
<h2>Регистрация</h2>

<?php if (isset($message)): ?>
<p class="error"><?= htmlspecialchars($message) ?></p>
<?php endif; ?>

<form method="post">

<input type="text" name="username" placeholder="Имя" required>
<input type="email" name="email" placeholder="Email" required>
<input type="password" name="password" placeholder="Пароль" required>

<!-- Honeypot -->
<input type="text" name="website" style="display:none">

<button type="submit">Зарегистрироваться</button>

</form>
</div>

</body>
</html>
