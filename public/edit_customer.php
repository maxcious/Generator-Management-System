<?php
session_start();
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }
require_once '../config/db.php';

if (!isset($_GET['id'])) {
    $_SESSION['error'] = "No customer specified.";
    header("Location: customers.php");
    exit();
}
$id = intval($_GET['id']);
$stmt = $pdo->prepare("SELECT * FROM customers WHERE id = ?");
$stmt->execute([$id]);
$customer = $stmt->fetch();

if (!$customer) {
    $_SESSION['error'] = "Customer not found.";
    header("Location: customers.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);
    $update = $pdo->prepare("UPDATE customers SET name=?, email=?, phone=?, address=? WHERE id=?");
    if ($update->execute([$name, $email, $phone, $address, $id])) {
        $_SESSION['success'] = "Customer updated successfully!";
        header("Location: customers.php");
        exit();
    } else {
        $error = "Error updating customer.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Customer</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="bg-dark text-light">
<div class="container mt-5">
    <h2>Edit Customer</h2>
    <?php if (!empty($error)): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>
    <form method="post">
        <div class="mb-3"><label class="form-label">Full Name</label><input type="text" name="name" class="form-control" value="<?= htmlspecialchars($customer['name']) ?>" required></div>
        <div class="mb-3"><label class="form-label">Email</label><input type="email" name="email" class="form-control" value="<?= htmlspecialchars($customer['email']) ?>"></div>
        <div class="mb-3"><label class="form-label">Phone</label><input type="text" name="phone" class="form-control" value="<?= htmlspecialchars($customer['phone']) ?>"></div>
        <div class="mb-3"><label class="form-label">Address</label><textarea name="address" class="form-control"><?= htmlspecialchars($customer['address']) ?></textarea></div>
        <button type="submit" class="btn btn-info">Update Customer</button>
        <a href="customers.php" class="btn btn-secondary">Cancel</a>
    </form>
</div>
</body>
</html>