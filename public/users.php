<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}
require_once '../config/db.php';

$stmt = $pdo->query("SELECT * FROM users ORDER BY id ASC");
$users = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <title>User Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .table-actions { gap: 0.5rem; display: flex; flex-wrap: wrap; }
    </style>
</head>
<body class="bg-light">
    <div class="container py-4">
        <h2>User Management</h2>
        <a href="dashboard.php" class="btn btn-link mb-3">Back to Dashboard</a>
        <table class="table table-bordered table-hover bg-white">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Username</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($users as $user): ?>
                <tr>
                    <td><?= htmlspecialchars($user['id']) ?></td>
                    <td><?= htmlspecialchars($user['username']) ?></td>
                    <td><?= htmlspecialchars($user['role']) ?></td>
                    <td>
                        <?php if ($user['status'] === "pending"): ?>
                            <span class="text-warning">Pending</span>
                        <?php else: ?>
                            <span class="text-success">Approved</span>
                        <?php endif; ?>
                    </td>
                    <td class="table-actions">
                        <a href="edit_user.php?id=<?= $user['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                        <?php if ($user['status'] === 'pending'): ?>
                            <form action="../app/controllers/approve_user_process.php" method="post" style="display:inline;">
                                <input type="hidden" name="id" value="<?= $user['id'] ?>">
                                <button type="submit" class="btn btn-success btn-sm">Approve</button>
                            </form>
                        <?php endif; ?>
                        <?php if ($user['role'] !== 'admin'): ?>
                            <form action="../app/controllers/make_admin_process.php" method="post" style="display:inline;">
                                <input type="hidden" name="id" value="<?= $user['id'] ?>">
                                <button type="submit" class="btn btn-primary btn-sm">Make Admin</button>
                            </form>
                        <?php elseif ($user['id'] != $_SESSION['user_id']): ?>
                            <form action="../app/controllers/make_user_process.php" method="post" style="display:inline;">
                                <input type="hidden" name="id" value="<?= $user['id'] ?>">
                                <button type="submit" class="btn btn-secondary btn-sm">Make User</button>
                            </form>
                        <?php endif; ?>
                        <?php if ($user['id'] != $_SESSION['user_id']): ?>
                            <form action="../app/controllers/delete_user_process.php" method="post" style="display:inline;" onsubmit="return confirm('Delete user?');">
                                <input type="hidden" name="id" value="<?= $user['id'] ?>">
                                <button type="submit" class="btn btn-danger btn-sm">Delete</button>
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