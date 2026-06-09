<?php
session_start();
$error = $_SESSION['error'] ?? '';
unset($_SESSION['error']);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .register-card { max-width: 400px; margin: 60px auto; }
    </style>
</head>
<body class="bg-light">
    <div class="container">
        <div class="card register-card shadow">
            <div class="card-body">
                <h3 class="card-title mb-4">Register</h3>
                <?php if ($error): ?>
                    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
                <?php endif; ?>
                <form action="../app/controllers/register_process.php" method="post" autocomplete="off">
                    <div class="mb-3">
                        <label class="form-label" for="username">Username</label>
                        <input name="username" id="username" type="text" class="form-control" required autofocus>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="password">Password</label>
                        <input name="password" id="password" type="password" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Register</button>
                </form>
                <a href="login.php" class="btn btn-link mt-2">Back to Login</a>
            </div>
        </div>
    </div>
</body>
</html>