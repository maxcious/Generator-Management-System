<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
$success = $_SESSION['success'] ?? '';
$error = $_SESSION['error'] ?? '';
unset($_SESSION['success'], $_SESSION['error']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Change Password</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <style>
        body { background: #191c24; color: #fff; }
        .password-container {
            max-width: 400px;
            margin: 60px auto;
            background: #23263a;
            border-radius: 18px;
            box-shadow: 0 0 30px #00ffe7bb;
            padding: 32px 28px;
        }
        .form-label { color: #aefaf6; }
        .btn-info { background: #00ffe7; color: #191c24; font-weight: 700; }
        .btn-info:hover { background: #0fffc1; }
    </style>
</head>
<body>
    <div class="password-container">
        <h2 class="mb-4">Change Password</h2>
        <?php if ($success): ?>
            <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        <form action="../app/controllers/change_password_process.php" method="post">
            <div class="mb-3">
                <label for="current_password" class="form-label">Current Password</label>
                <input type="password" class="form-control" id="current_password" name="current_password" required>
            </div>
            <div class="mb-3">
                <label for="new_password" class="form-label">New Password</label>
                <input type="password" class="form-control" id="new_password" name="new_password" required minlength="6">
            </div>
            <div class="mb-3">
                <label for="confirm_password" class="form-label">Confirm New Password</label>
                <input type="password" class="form-control" id="confirm_password" name="confirm_password" required minlength="6">
            </div>
            <button type="submit" class="btn btn-info">Update Password</button>
            <a href="profile.php" class="btn btn-outline-light ms-2">Cancel</a>
        </form>
    </div>
</body>
</html>