<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}
require_once '../config/db.php';

$id = $_GET['id'] ?? null;
if (!$id) {
    header("Location: users.php");
    exit();
}

$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$id]);
$user = $stmt->fetch();
if (!$user) {
    echo "User not found.";
    exit();
}

$error = $_SESSION['error'] ?? '';
unset($_SESSION['error']);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit User</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .edit-card { max-width: 400px; margin: 40px auto; }
    </style>
</head>
<body class="bg-light">
    <div class="container">
        <div class="card edit-card shadow">
            <div class="card-body">
                <h3 class="card-title mb-4">Edit User</h3>
                <?php if ($error): ?>
                    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
                <?php endif; ?>
                <form action="../app/controllers/edit_user_process.php" method="post" autocomplete="off">
                    <input type="hidden" name="id" value="<?= htmlspecialchars($user['id']) ?>">
                    <div class="mb-3">
                        <label class="form-label" for="username">Username</label>
                        <input name="username" id="username" type="text" class="form-control" required value="<?= htmlspecialchars($user['username']) ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="password">New Password (leave blank to keep current)</label>
                        <input name="password" id="password" type="password" class="form-control" autocomplete="new-password">
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="role">Role</label>
                        <select name="role" id="role" class="form-select" required>
                            <option value="user" <?= $user['role'] === 'user' ? 'selected' : '' ?>>User</option>
                            <option value="admin" <?= $user['role'] === 'admin' ? 'selected' : '' ?>>Admin</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="status">Status</label>
                        <select name="status" id="status" class="form-select" required>
                            <option value="pending" <?= $user['status'] === 'pending' ? 'selected' : '' ?>>Pending</option>
                            <option value="approved" <?= $user['status'] === 'approved' ? 'selected' : '' ?>>Approved</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Update User</button>
                </form>
                <a href="users.php" class="btn btn-link mt-2">Back to User List</a>
            </div>
        </div>
    </div>
</body>
</html>