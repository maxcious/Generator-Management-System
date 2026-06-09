<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../../public/login.php");
    exit();
}
require_once '../../config/db.php';

$name = $_POST['name'];
$model = $_POST['model'];
$capacity = $_POST['capacity'];
$price = $_POST['price'];
$fuel_type = $_POST['fuel_type'];
$status = $_POST['status'];
$image_filename = null;

if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
    $upload_dir = '../../public/uploads/';
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }
    $tmp_name = $_FILES['image']['tmp_name'];
    $original_name = basename($_FILES['image']['name']);
    $ext = strtolower(pathinfo($original_name, PATHINFO_EXTENSION));
    $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    if (in_array($ext, $allowed)) {
        $unique_name = uniqid('gen_', true) . '.' . $ext;
        $target_path = $upload_dir . $unique_name;
        if (move_uploaded_file($tmp_name, $target_path)) {
            $image_filename = $unique_name;
        }
    }
}

$stmt = $pdo->prepare("INSERT INTO generators (name, model, capacity, price, fuel_type, status, image) VALUES (?, ?, ?, ?, ?, ?, ?)");
try {
    $stmt->execute([$name, $model, $capacity, $price, $fuel_type, $status, $image_filename]);
    header("Location: ../../public/generators.php");
    exit();
} catch (PDOException $e) {
    echo "Database error: " . $e->getMessage();
}
?>