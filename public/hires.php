<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
require_once '../config/db.php';

// Fetch all hires, JOIN with generators for name
$stmt = $pdo->query("SELECT h.*, g.name AS generator_name FROM hires h JOIN generators g ON h.generator_id = g.id ORDER BY h.hire_date DESC");
$hires = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Hires</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="bg-dark text-light">
<div class="container mt-5">
    <h2>Generator Hires</h2>
    <a href="hire_generator.php" class="btn btn-info mb-3">New Hire</a>
    <a href="dashboard.php" class="btn btn-secondary mb-3">Dashboard</a>
    <table class="table table-bordered table-hover table-dark">
        <thead>
            <tr>
                <th>#</th>
                <th>Generator</th>
                <th>Customer</th>
                <th>Phone</th>
                <th>Hire Date</th>
                <th>Return Date</th>
                <th>Status</th>
                <th>Notes</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($hires as $hire): ?>
            <tr>
                <td><?= $hire['id'] ?></td>
                <td><?= htmlspecialchars($hire['generator_name']) ?></td>
                <td><?= htmlspecialchars($hire['customer_name']) ?></td>
                <td><?= htmlspecialchars($hire['customer_phone']) ?></td>
                <td><?= htmlspecialchars($hire['hire_date']) ?></td>
                <td><?= htmlspecialchars($hire['return_date']) ?></td>
                <td>
                    <?php
                        if ($hire['status'] === 'ongoing') echo '<span class="badge bg-warning text-dark">Ongoing</span>';
                        elseif ($hire['status'] === 'returned') echo '<span class="badge bg-success">Returned</span>';
                        else echo '<span class="badge bg-danger">Cancelled</span>';
                    ?>
                </td>
                <td><?= htmlspecialchars($hire['notes']) ?></td>
                <td>
                    <?php if ($hire['status'] === 'ongoing'): ?>
                        <form action="../app/controllers/return_hire_process.php" method="post" style="display:inline;">
                            <input type="hidden" name="hire_id" value="<?= $hire['id'] ?>">
                            <button type="submit" class="btn btn-success btn-sm">Mark Returned</button>
                        </form>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
</body>
</html>