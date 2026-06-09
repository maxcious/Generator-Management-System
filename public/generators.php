<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
require_once '../config/db.php';

$typeFilter = $_GET['fuel_type'] ?? '';
$capacityFilter = $_GET['capacity'] ?? '';
$statusFilter = $_GET['status'] ?? '';

$sql = "SELECT * FROM generators WHERE 1";
$params = [];

if ($typeFilter) {
    $sql .= " AND fuel_type = ?";
    $params[] = $typeFilter;
}
if ($capacityFilter) {
    $sql .= " AND capacity = ?";
    $params[] = $capacityFilter;
}
if ($statusFilter) {
    $sql .= " AND status = ?";
    $params[] = $statusFilter;
}

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$generators = $stmt->fetchAll();

$fuelTypes = $pdo->query("SELECT DISTINCT fuel_type FROM generators")->fetchAll(PDO::FETCH_COLUMN);
$capacities = $pdo->query("SELECT DISTINCT capacity FROM generators")->fetchAll(PDO::FETCH_COLUMN);
$statuses = ['Available', 'Rented', 'Maintenance'];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Generator Inventory</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .card-img-top { height: 200px; object-fit: cover; }
        .badge-status-Available { background: #d1fae5; color: #166534; }
        .badge-status-Rented { background: #fef9c3; color: #b45309; }
        .badge-status-Maintenance { background: #fee2e2; color: #b91c1c; }
        .card-title { font-size: 1.2rem; font-weight: 600; }
        .filters-row { gap: 1rem; }
        .add-btn { float: right; }
        .card-actions { gap: 0.5rem; display: flex; }
    </style>
</head>
<body class="bg-light">
    <div class="container py-4">
        <div class="d-flex align-items-center mb-4">
            <h2 class="mb-0">Generator Inventory</h2>
            <?php if ($_SESSION['role'] === 'admin'): ?>
                <a href="add_generator.php" class="btn btn-primary add-btn ms-auto"><b>＋</b> Add Generator</a>
            <?php endif; ?>
        </div>
        <form method="get" class="mb-4">
            <div class="row filters-row">
                <div class="col-md-3">
                    <label>Generator Type</label>
                    <select name="fuel_type" class="form-select">
                        <option value="">All Types</option>
                        <?php foreach ($fuelTypes as $type): ?>
                            <option value="<?= htmlspecialchars($type) ?>" <?= $type == $typeFilter ? 'selected' : '' ?>><?= htmlspecialchars($type) ?></option>
                        <?php endforeach ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label>Capacity</label>
                    <select name="capacity" class="form-select">
                        <option value="">Any Capacity</option>
                        <?php foreach ($capacities as $cap): ?>
                            <option value="<?= htmlspecialchars($cap) ?>" <?= $cap == $capacityFilter ? 'selected' : '' ?>><?= htmlspecialchars($cap) ?></option>
                        <?php endforeach ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label>Status</label>
                    <select name="status" class="form-select">
                        <option value="">All Statuses</option>
                        <?php foreach ($statuses as $status): ?>
                            <option value="<?= $status ?>" <?= $status == $statusFilter ? 'selected' : '' ?>><?= $status ?></option>
                        <?php endforeach ?>
                    </select>
                </div>
                <div class="col-md-3 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100">Apply Filters</button>
                </div>
            </div>
        </form>
        <div class="row">
            <?php foreach ($generators as $gen): ?>
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <?php if (!empty($gen['image'])): ?>
                        <img src="uploads/<?= htmlspecialchars($gen['image']) ?>" class="card-img-top" alt="Generator Image">
                    <?php else: ?>
                        <img src="https://via.placeholder.com/400x200?text=No+Image" class="card-img-top" alt="No Image">
                    <?php endif; ?>
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-2">
                            <span class="card-title"><?= htmlspecialchars($gen['capacity']) ?> <?= htmlspecialchars($gen['fuel_type']) ?> Generator</span>
                            <span class="badge ms-auto badge-status-<?= htmlspecialchars($gen['status']) ?>">
                                <?= htmlspecialchars($gen['status']) ?>
                            </span>
                        </div>
                        <div class="text-muted mb-2">Model: <?= htmlspecialchars($gen['model']) ?></div>
                        <div class="text-muted mb-2">Price: Ksh <?= number_format($gen['price'], 2) ?></div>
                        <div class="row small mb-2">
                            <div class="col-6">
                                <div>Capacity</div>
                                <div class="fw-bold"><?= htmlspecialchars($gen['capacity']) ?></div>
                            </div>
                            <div class="col-6">
                                <div>Fuel Type</div>
                                <div class="fw-bold"><?= htmlspecialchars($gen['fuel_type']) ?></div>
                            </div>
                        </div>
                        <?php if ($_SESSION['role'] === 'admin'): ?>
                        <div class="card-actions mt-3">
                            <a href="edit_generator.php?id=<?= $gen['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                            <form action="../app/controllers/delete_generator_process.php" method="post" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this generator?');">
                                <input type="hidden" name="id" value="<?= $gen['id'] ?>">
                                <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                            </form>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach ?>
            <?php if (empty($generators)): ?>
                <div class="col-12 text-center text-muted py-5">No generators found.</div>
            <?php endif ?>
        </div>
        <a href="dashboard.php" class="btn btn-link">Back to Dashboard</a>
    </div>
</body>
</html> 