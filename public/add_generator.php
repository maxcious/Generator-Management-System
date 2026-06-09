<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}
require_once '../config/db.php';

$fuel_types = ['Diesel', 'Petrol', 'Hybrid', 'Solar'];
$statuses = ['Available', 'Rented', 'Maintenance'];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Generator</title>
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
                <h3 class="card-title mb-4">Add Generator</h3>
                <form action="../app/controllers/add_generator_process.php" method="post" enctype="multipart/form-data" autocomplete="off">
                    <div class="mb-3">
                        <label class="form-label" for="name">Generator Name</label>
                        <input name="name" id="name" type="text" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="model">Model</label>
                        <input name="model" id="model" type="text" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="capacity">Capacity</label>
                        <input name="capacity" id="capacity" type="text" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="price">Price (Ksh)</label>
                        <input name="price" id="price" type="number" step="0.01" min="0" class="form-control" required placeholder="e.g. 120000.00">
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="fuel_type">Fuel Type</label>
                        <select name="fuel_type" id="fuel_type" class="form-select" required>
                            <?php foreach ($fuel_types as $fuel): ?>
                                <option value="<?= htmlspecialchars($fuel) ?>"><?= htmlspecialchars($fuel) ?></option>
                            <?php endforeach ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="status">Status</label>
                        <select name="status" id="status" class="form-select" required>
                            <?php foreach ($statuses as $status): ?>
                                <option value="<?= htmlspecialchars($status) ?>"><?= htmlspecialchars($status) ?></option>
                            <?php endforeach ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="image">Generator Image</label>
                        <input name="image" id="image" type="file" class="form-control" accept="image/*">
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Add Generator</button>
                </form>
                <a href="generators.php" class="btn btn-link mt-2">Back to Inventory</a>
            </div>
        </div>
    </div>
</body>
</html>