<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
require_once '../config/db.php';

$sales = $pdo->query("SELECT s.*, g.name AS generator_name FROM sales s JOIN generators g ON s.generator_id = g.id ORDER BY s.sale_date DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Sales History</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="bg-dark text-light">
<div class="container mt-5">
    <h2>Sales History</h2>
    <a href="add_sale.php" class="btn btn-info mb-3">Add New Sale</a>
    <table class="table table-dark table-bordered">
        <thead>
            <tr>
                <th>Date</th>
                <th>Generator</th>
                <th>Customer</th>
                <th>Qty</th>
                <th>Unit Price</th>
                <th>Total</th>
                <th>Notes</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($sales as $sale): ?>
                <tr>
                    <td><?= htmlspecialchars($sale['sale_date']) ?></td>
                    <td><?= htmlspecialchars($sale['generator_name']) ?></td>
                    <td><?= htmlspecialchars($sale['customer_name']) ?></td>
                    <td><?= $sale['quantity'] ?></td>
                    <td><?= number_format($sale['price_per_unit'], 2) ?></td>
                    <td><?= number_format($sale['total_amount'], 2) ?></td>
                    <td><?= htmlspecialchars($sale['notes']) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <a href="dashboard.php" class="btn btn-secondary">Back to Dashboard</a>
</div>
</body>
</html>