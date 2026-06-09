<?php
session_start();
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }
require_once '../config/db.php';

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $generator_id = $_POST['generator_id'];
    $customer_name = trim($_POST['customer_name']);
    $customer_email = trim($_POST['customer_email']);
    $customer_phone = trim($_POST['customer_phone']);
    $quantity = intval($_POST['quantity']);
    $price_per_unit = floatval($_POST['price_per_unit']);
    $sale_date = $_POST['sale_date'];
    $notes = trim($_POST['notes']);
    $total_amount = $quantity * $price_per_unit;

    // 1. Check if customer exists (by email or phone)
    $stmt = $pdo->prepare("SELECT id FROM customers WHERE email = ? OR phone = ? LIMIT 1");
    $stmt->execute([$customer_email, $customer_phone]);
    $customer = $stmt->fetch();
    if ($customer) {
        $customer_id = $customer['id'];
    } else {
        // 2. Insert new customer
        $stmt = $pdo->prepare("INSERT INTO customers (name, email, phone) VALUES (?, ?, ?)");
        $stmt->execute([$customer_name, $customer_email, $customer_phone]);
        $customer_id = $pdo->lastInsertId();
    }

    // 3. Insert sale using customer_id
    $stmt = $pdo->prepare("INSERT INTO sales (generator_id, customer_id, customer_name, quantity, price_per_unit, total_amount, sale_date, notes) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    if ($stmt->execute([$generator_id, $customer_id, $customer_name, $quantity, $price_per_unit, $total_amount, $sale_date, $notes])) {
        $message = "Sale recorded successfully!";
    } else {
        $message = "Failed to record sale.";
    }
}

$generators = $pdo->query("SELECT id, name FROM generators")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Sale</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="bg-dark text-light">
<div class="container mt-5">
    <h2>Add New Sale</h2>
    <?php if ($message): ?>
        <div class="alert alert-info"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>
    <form method="post">
        <div class="mb-3">
            <label for="generator_id" class="form-label">Generator</label>
            <select name="generator_id" id="generator_id" class="form-select" required>
                <option value="">Select Generator</option>
                <?php foreach ($generators as $gen): ?>
                    <option value="<?= $gen['id'] ?>"><?= htmlspecialchars($gen['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Customer Name</label>
            <input type="text" name="customer_name" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Customer Email</label>
            <input type="email" name="customer_email" class="form-control">
        </div>
        <div class="mb-3">
            <label class="form-label">Customer Phone</label>
            <input type="text" name="customer_phone" class="form-control">
        </div>
        <div class="mb-3">
            <label class="form-label">Quantity</label>
            <input type="number" name="quantity" class="form-control" min="1" value="1" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Price per Unit</label>
            <input type="number" step="0.01" name="price_per_unit" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Sale Date</label>
            <input type="date" name="sale_date" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Notes</label>
            <textarea name="notes" class="form-control"></textarea>
        </div>
        <button type="submit" class="btn btn-info">Add Sale</button>
        <a href="sales.php" class="btn btn-secondary">View Sales</a>
    </form>
</div>
</body>
</html>