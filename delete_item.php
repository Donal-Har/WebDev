<?php
// delete_item.php - Delete menu item (admin only)
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit();
}
include 'db_connection.php';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id > 0) {
    $conn->query("DELETE FROM menu_items WHERE id=$id");
}
header('Location: menu.html');
exit();
?>
