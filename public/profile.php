<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
require_once '../config/db.php';

$user_id = $_SESSION['user_id'];
$success = $_SESSION['success'] ?? '';
$error = $_SESSION['error'] ?? '';
unset($_SESSION['success'], $_SESSION['error']);

// Fetch user info
$stmt = $pdo->prepare("SELECT username, role, status, created_at FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

if (!$user) {
    echo "<p>User not found.</p>";
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Your Profile</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <style>
        body { background: #191c24; color: #fff; }
        .profile-container {
            max-width: 480px;
            margin: 48px auto;
            background: #23263a;
            border-radius: 18px;
            box-shadow: 0 0 30px #00ffe7bb;
            padding: 32px 28px;
        }
        .profile-header {
            font-size: 2rem;
            font-weight: bold;
            margin-bottom: 24px;
        }
        .form-label { color: #aefaf6; }
        .btn-info { background: #00ffe7; color: #191c24; font-weight: 700; }
        .btn-info:hover { background: #0fffc1; }
        .logout-link {
            color: #e66;
            background: #fff2;
            border-radius: 12px;
            padding: 8px 20px;
            margin-top: 20px;
            display: inline-block;
            text-decoration: none;
            transition: background 0.18s, color 0.15s;
        }
        .logout-link:hover { background: #f88; color: #fff; }
    </style>
</head>
<body>
    <div class="profile-container">
        <div class="profile-header">Your Profile</div>
        <?php if ($success): ?>
            <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form>
            <div class="mb-3">
                <label class="form-label">Username</label>
                <input class="form-control" value="<?= htmlspecialchars($user['username']) ?>" disabled>
            </div>
            <div class="mb-3">
                <label class="form-label">Role</label>
                <input class="form-control" value="<?= htmlspecialchars(ucfirst($user['role'])) ?>" disabled>
            </div>
            <div class="mb-3">
                <label class="form-label">Status</label>
                <input class="form-control" value="<?= htmlspecialchars(ucfirst($user['status'])) ?>" disabled>
            </div>
            <div class="mb-3">
                <label class="form-label">Date Joined</label>
                <input class="form-control" value="<?= htmlspecialchars($user['created_at']) ?>" disabled>
            </div>
            <a href="change_password.php" class="btn btn-secondary ms-2">Change Password</a>
            <a href="dashboard.php" class="btn btn-outline-light ms-2">Back to Dashboard</a>
        </form>
        <a href="logout.php" class="logout-link mt-3"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </div>
</body>
</html>