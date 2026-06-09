<?php
session_start();
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }
require_once '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $id = intval($_POST['id']);
    $stmt = $pdo->prepare("DELETE FROM customers WHERE id = ?");
    if ($stmt->execute([$id])) {
        $_SESSION['success'] = "Customer deleted.";
    } else {
        $_SESSION['error'] = "Error deleting customer.";
    }
}

header("Location: customers.php");
exit();
?>