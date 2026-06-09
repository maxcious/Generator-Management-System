<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
require_once '../config/db.php';

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $generator_id = $_POST['generator_id'];
    $customer_name = trim($_POST['customer_name']);
    $customer_email = trim($_POST['customer_email']);
    $customer_phone = trim($_POST['customer_phone']);
    $hire_date = $_POST['hire_date'];
    $due_date = $_POST['due_date'];
    $notes = trim($_POST['notes']);
    $status = 'ongoing';

    // 1. Look up customer by email or phone
    $stmt = $pdo->prepare("SELECT id FROM customers WHERE (email = ? AND email != '') OR (phone = ? AND phone != '') LIMIT 1");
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

    // 3. Add hire record linked to customer
    $stmt = $pdo->prepare("INSERT INTO hires (generator_id, customer_id, hire_date, due_date, notes, status) VALUES (?, ?, ?, ?, ?, ?)");
    if ($stmt->execute([$generator_id, $customer_id, $hire_date, $due_date, $notes, $status])) {
        $message = "Hire recorded successfully!";
    } else {
        $message = "Failed to record hire.";
    }
}

$generators = $pdo->query("SELECT id, name FROM generators")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Hire Generator</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="bg-dark text-light">
<div class="container mt-5">
    <h2>Hire a Generator</h2>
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
            <label class="form-label">Hire Date</label>
            <input type="date" name="hire_date" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Due Date</label>
            <input type="date" name="due_date" class="form-control">
        </div>
        <div class="mb-3">
            <label class="form-label">Notes</label>
            <textarea name="notes" class="form-control"></textarea>
        </div>
        <button type="submit" class="btn btn-info">Add Hire</button>
        <a href="hires.php" class="btn btn-secondary">View Hires</a>
    </form>
</div>
</body>
</html>