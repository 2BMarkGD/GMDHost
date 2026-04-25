<?php
$host = 'localhost';
$port = 3306;
$username = 'gdps-creator';
$password = 'Qiu7Yt';
$dbname = 'System';

$connection = new mysqli($host, $username, $password, $dbname, $port);

if ($connection->connect_errno) {
    die('Ошибка подключения: ' . $connection->connect_error);
}

$connection->set_charset('utf8mb4');
?>
