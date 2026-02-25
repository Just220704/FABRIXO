<?php
session_start();
include 'connect.php';

if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit();
}

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $conn = connectdb();

    $conn->query("DELETE FROM users WHERE user_id = $id");

    header("Location: admin_manage_users.php");
    exit();
}
?>
