<?php
session_start();
require '../config/config.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $connection->prepare("SELECT * FROM gdps_list WHERE id = ?");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $gdps = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    echo json_encode($gdps);
}
?>