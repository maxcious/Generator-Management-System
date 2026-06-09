<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
require_once '../config/db.php';

// Example metrics, adjust as needed
$gen_count = $pdo->query("SELECT COUNT(*) FROM generators")->fetchColumn();
$hired_count = $pdo->query("SELECT COUNT(*) FROM hires WHERE return_date IS NULL")->fetchColumn();
$overdue_count = 0; // Remove or update if you add due dates
$hires_month = $pdo->query("SELECT COUNT(*) FROM hires WHERE MONTH(hire_date) = MONTH(CURDATE()) AND YEAR(hire_date) = YEAR(CURDATE())")->fetchColumn();
$pop_gens = $pdo->query("
    SELECT g.name, COUNT(h.id) as hire_count 
    FROM generators g 
    LEFT JOIN hires h ON g.id = h.generator_id 
    GROUP BY g.id 
    ORDER BY hire_count DESC 
    LIMIT 5
")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Reports & Analytics</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <style>
        body { background: #191c24; color: #fff; }
        .container { margin-top: 40px; }
        .card { background: #23263a; border: none; border-radius: 12px; box-shadow: 0 0 24px #00ffe755; }
        .card-title { color: #00ffe7; }
        .table th, .table td { color: #fff; }
        h1, h2, h3 { color: #00ffe7; }

        @media print {
            body * { visibility: hidden !important; }
            #print-area, #print-area * { visibility: visible !important; }
            #print-area { position: absolute; left: 0; top: 0; width: 100%; background: #fff !important; color: #000 !important; }
            #print-btn, .btn, a.btn { display: none !important; }
        }
    </style>
    <script>
        function printReport() {
            window.print();
        }
    </script>
</head>
<body>
    <div class="container">
        <button id="print-btn" class="btn btn-success mb-3" onclick="printReport()">
            <i class="fas fa-print"></i> Print Report
        </button>
        <div id="print-area">
            <h1 class="mb-4">Reports & Analytics</h1>
            <div class="row g-4 mb-4">
                <div class="col-md-3">
                    <div class="card p-3">
                        <h3 class="card-title">Total Generators</h3>
                        <div class="display-5"><?= $gen_count ?></div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card p-3">
                        <h3 class="card-title">Hired Out</h3>
                        <div class="display-5"><?= $hired_count ?></div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card p-3">
                        <h3 class="card-title">Overdue Returns</h3>
                        <div class="display-5"><?= $overdue_count ?></div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card p-3">
                        <h3 class="card-title">Hires This Month</h3>
                        <div class="display-5"><?= $hires_month ?></div>
                    </div>
                </div>
            </div>
            <div class="mb-4">
                <h2>Top 5 Most Popular Generators</h2>
                <table class="table table-dark table-striped mt-2">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Generator Name</th>
                            <th>Times Hired</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($pop_gens as $i => $row): ?>
                            <tr>
                                <td><?= $i + 1 ?></td>
                                <td><?= htmlspecialchars($row['name']) ?></td>
                                <td><?= $row['hire_count'] ?></td>
                            </tr>
                        <?php endforeach ?>
                    </tbody>
                </table>
            </div>
        </div>
        <a href="dashboard.php" class="btn btn-outline-light">Back to Dashboard</a>
    </div>
    <!-- Font Awesome for print icon -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/js/all.min.js"></script>
</body>
</html>