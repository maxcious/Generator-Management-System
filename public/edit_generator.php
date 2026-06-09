<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}
require_once '../config/db.php';

$id = $_GET['id'] ?? null;
if (!$id) {
    header("Location: generators.php");
    exit();
}

$stmt = $pdo->prepare("SELECT * FROM generators WHERE id = ?");
$stmt->execute([$id]);
$gen = $stmt->fetch();
if (!$gen) {
    echo "Generator not found.";
    exit();
}

$fuel_types = ['Diesel', 'Petrol', 'Hybrid', 'Solar'];
$statuses = ['Available', 'Rented', 'Maintenance'];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Generator</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .form-label { font-weight: 500; }
        .card { max-width: 600px; margin: 40px auto; }
        .gen-img-preview { width: 100%; max-height: 200px; object-fit: cover; margin-bottom: 1rem; }
    </style>
</head>
<body class="bg-light">
    <div class="container">
        <div class="card shadow">
            <div class="card-body">
                <h3 class="card-title mb-4">Edit Generator</h3>
                <form action="../app/controllers/edit_generator_process.php" method="post" enctype="multipart/form-data" autocomplete="off">
                    <input type="hidden" name="id" value="<?= htmlspecialchars($gen['id']) ?>">
                    <div class="mb-3">
                        <label class="form-label" for="name">Generator Name</label>
                        <input name="name" id="name" type="text" class="form-control" value="<?= htmlspecialchars($gen['name']) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="model">Model</label>
                        <input name="model" id="model" type="text" class="form-control" value="<?= htmlspecialchars($gen['model']) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="capacity">Capacity</label>
                        <input name="capacity" id="capacity" type="text" class="form-control" value="<?= htmlspecialchars($gen['capacity']) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="price">Price (Ksh)</label>
                        <input name="price" id="price" type="number" step="0.01" min="0" class="form-control" value="<?= htmlspecialchars($gen['price']) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="fuel_type">Fuel Type</label>
                        <select name="fuel_type" id="fuel_type" class="form-select" required>
                            <?php foreach ($fuel_types as $fuel): ?>
                                <option value="<?= htmlspecialchars($fuel) ?>" <?= ($gen['fuel_type'] == $fuel) ? 'selected' : '' ?>><?= htmlspecialchars($fuel) ?></option>
                            <?php endforeach ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="status">Status</label>
                        <select name="status" id="status" class="form-select" required>
                            <?php foreach ($statuses as $status): ?>
                                <option value="<?= htmlspecialchars($status) ?>" <?= ($gen['status'] == $status) ? 'selected' : '' ?>><?= htmlspecialchars($status) ?></option>
                            <?php endforeach ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="image">Generator Image (leave blank to keep current)</label>
                        <?php if (!empty($gen['image'])): ?>
                            <img src="uploads/<?= htmlspecialchars($gen['image']) ?>" class="gen-img-preview" alt="Generator Image">
                        <?php endif; ?>
                        <input name="image" id="image" type="file" class="form-control" accept="image/*">
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Update Generator</button>
                </form>
                <a href="generators.php" class="btn btn-link mt-2">Back to Inventory</a>
            </div>
        </div>
    </div>
</body>
</html>