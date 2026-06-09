<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../../public/login.php");
    exit();
}
require_once '../../config/db.php';

$generator_id = $_POST['generator_id'];
$customer_name = trim($_POST['customer_name']);
$customer_phone = trim($_POST['customer_phone']);
$hire_date = $_POST['hire_date'];
$return_date = $_POST['return_date'];
$notes = $_POST['notes'] ?? '';

if (strtotime($return_date) <= strtotime($hire_date)) {
    $_SESSION['error'] = "Return date must be after hire date.";
    header("Location: ../../public/hire_generator.php");
    exit();
}

// Insert into hires table
$stmt = $pdo->prepare("INSERT INTO hires (generator_id, customer_name, customer_phone, hire_date, return_date, notes) VALUES (?, ?, ?, ?, ?, ?)");
$stmt->execute([$generator_id, $customer_name, $customer_phone, $hire_date, $return_date, $notes]);

// Optionally: Update generator as hired
$pdo->prepare("UPDATE generators SET status = 'hired' WHERE id = ?")->execute([$generator_id]);

header("Location: ../../public/hires.php");
exit();
?>