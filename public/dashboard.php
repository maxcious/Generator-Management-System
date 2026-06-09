<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
require_once '../config/db.php';

// 1. Key numbers
$generatorCount = $pdo->query("SELECT COUNT(*) FROM generators")->fetchColumn();
$activeHires = $pdo->query("SELECT COUNT(*) FROM hires WHERE status = 'ongoing'")->fetchColumn();
$userCount = $pdo->query("SELECT COUNT(*) FROM users WHERE status = 'approved'")->fetchColumn();

// 2. Revenue data for last 6 months (if you have a sales table)
$revenueLabels = [];
$revenueData = [];
for ($i = 5; $i >= 0; $i--) {
    $label = date("M", strtotime("-$i month"));
    $revenueLabels[] = $label;
    $yearMonth = date("Y-m", strtotime("-$i month"));
    $stmt = $pdo->prepare("SELECT SUM(total_amount) FROM sales WHERE DATE_FORMAT(sale_date, '%Y-%m') = ?");
    $stmt->execute([$yearMonth]);
    $sum = $stmt->fetchColumn();
    $revenueData[] = $sum ? (float)$sum : 0;
}

// 3. Recent activity (latest 6 hires, using only your hires table fields)
$recentActivity = [];
$stmt = $pdo->query("SELECT * FROM hires ORDER BY created_at DESC LIMIT 6");
while ($row = $stmt->fetch()) {
    $txt = "Generator #" . htmlspecialchars($row['generator_id']) . " hired by " . htmlspecialchars($row['customer_name']);
    $ago = time() - strtotime($row['created_at']);
    if ($ago < 3600) $time = round($ago/60) . "m";
    elseif ($ago < 86400) $time = round($ago/3600) . "h";
    else $time = round($ago/86400) . "d";
    $recentActivity[] = [$txt, $time];
}

// 4. Upcoming returns (next 6 due, not yet returned)
$upcomingReturns = [];
$stmt = $pdo->query("
    SELECT generator_id, return_date 
    FROM hires
    WHERE return_date IS NOT NULL AND status = 'ongoing'
    ORDER BY return_date ASC
    LIMIT 6
");
while ($row = $stmt->fetch()) {
    $gen = "Generator #" . htmlspecialchars($row['generator_id']);
    $date = date('M d', strtotime($row['return_date']));
    $upcomingReturns[] = [$gen, $date];
}

// Also show returned generators in a separate card (optional)
// $returned = [];
// $stmt = $pdo->query("SELECT generator_id, return_date FROM hires WHERE status = 'returned' ORDER BY return_date DESC LIMIT 6");
// while ($row = $stmt->fetch()) {
//     $gen = "Generator #" . htmlspecialchars($row['generator_id']);
//     $date = date('M d', strtotime($row['return_date']));
//     $returned[] = [$gen, $date];
// }

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard | Generator Inventory</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Google Fonts and Chart.js -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@700;400&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        :root {
            --card-bg: #fff;
            --card-shadow: 0 6px 24px 0 rgba(80,80,160,0.10);
            --primary: #364fc7;
            --accent-pink: #ffdde1;
            --accent-blue: #e0e7ff;
            --accent-mint: #e0fff7;
            --accent-green: #e2fff2;
            --accent-yellow: #f8ffd2;
            --text-main: #22223b;
            --text-muted: #767676;
        }
        body {
            background: linear-gradient(135deg,#f7faff 0%, #eef1fd 100%);
            font-family: 'Inter', Arial, sans-serif;
            margin: 0;
            color: var(--text-main);
        }
        .dashboard-container {
            max-width: 1200px;
            margin: 32px auto;
            padding: 0 18px 48px 18px;
        }
        .dash-header {
            margin-top: 36px;
        }
        .dash-header h1 {
            font-size: 2.5rem;
            margin: 0 0 10px 0;
            font-weight: 700;
        }
        .dash-header p {
            font-size: 1.2rem;
            color: var(--text-muted);
            margin-bottom: 32px;
        }
        .stat-cards {
            display: flex;
            gap: 28px;
            margin-bottom: 22px;
            flex-wrap: wrap;
        }
        .stat-card {
            background: var(--card-bg);
            border-radius: 16px;
            box-shadow: var(--card-shadow);
            flex: 1 1 190px;
            min-width: 190px;
            text-align: center;
            padding: 30px 0 18px 0;
            margin-bottom: 8px;
        }
        .stat-card .label {
            text-transform: uppercase;
            font-size: .92rem;
            color: var(--text-muted);
            letter-spacing: .05em;
            margin-bottom: 10px;
        }
        .stat-card .value {
            font-size: 2.5rem;
            font-weight: bold;
            color: var(--primary);
        }
        .action-buttons {
            display: flex;
            gap: 20px;
            margin-bottom: 32px;
            flex-wrap: wrap;
        }
        .action-btn {
            flex: 1 1 150px;
            min-width: 130px;
            background: var(--accent-blue);
            color: var(--primary);
            font-weight: 600;
            border-radius: 12px;
            text-align: center;
            padding: 18px 0;
            font-size: 1.15rem;
            text-decoration: none;
            box-shadow: 0 2px 10px #c4c4ee1c;
            transition: background 0.16s, color 0.16s;
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        .action-btn i {
            font-size: 1.6rem;
            margin-bottom: 5px;
        }
        .action-btn.sales { background: linear-gradient(135deg,#ffe0e5 0%,#f3c8ff 100%); color: #d7263d; }
        .action-btn.inventory { background: var(--accent-blue); color: #3f37c9; }
        .action-btn.hires { background: var(--accent-mint); color: #197278; }
        .action-btn.customers { background: var(--accent-green); color: #228b22; }
        .action-btn.reports { background: var(--accent-yellow); color: #4b5e2e; }
        .action-btn.profile { background: #e4e9f7; color: #364fc7; }
        .action-btn:hover { filter: brightness(1.04); box-shadow: 0 4px 22px #c4c4ee38; }

        .dash-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 28px;
            margin-top: 20px;
        }
        .dash-card {
            background: var(--card-bg);
            border-radius: 16px;
            box-shadow: var(--card-shadow);
            padding: 24px 28px 24px 28px;
            min-height: 230px;
        }
        .dash-card h3 {
            font-size: 1.16rem;
            color: var(--text-main);
            margin-bottom: 14px;
            font-weight: 700;
        }
        .recent-activity-list, .upcoming-returns-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        .recent-activity-list li, .upcoming-returns-list li {
            font-size: 1rem;
            color: var(--text-main);
            margin-bottom: 8px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .recent-activity-list li span.time {
            color: var(--text-muted);
            font-size: .95em;
            margin-left: 10px;
            font-weight: 400;
        }
        .upcoming-returns-list li span.date {
            color: var(--primary);
            font-size: .98em;
            margin-left: 10px;
            font-weight: 700;
        }
        @media (max-width: 900px) {
            .stat-cards, .action-buttons { flex-direction: column; gap: 12px; }
            .dash-grid { grid-template-columns: 1fr; gap: 22px; }
        }
    </style>
</head>
<body>
<div class="dashboard-container">
    <div class="dash-header">
        <h1>Welcome To TINMAX Generators</h1>
        <p>Manage generator hire and sales</p>
    </div>
    <div class="stat-cards">
        <div class="stat-card">
            <div class="label">Generators</div>
            <div class="value"><?= $generatorCount ?></div>
        </div>
        <div class="stat-card">
            <div class="label">Active Hires</div>
            <div class="value"><?= $activeHires ?></div>
        </div>
        <div class="stat-card">
            <div class="label">Approved Users</div>
            <div class="value"><?= $userCount ?></div>
        </div>
    </div>
    <div class="action-buttons">
        <a href="sales.php" class="action-btn sales">
            <i class="fas fa-shopping-cart"></i> Sales
        </a>
        <a href="generators.php" class="action-btn inventory">
            <i class="fas fa-boxes"></i> Manage Inventory
        </a>
        <a href="hires.php" class="action-btn hires">
            <i class="fas fa-handshake"></i> Manage Hires
        </a>
        <a href="customers.php" class="action-btn customers">
            <i class="fas fa-user-friends"></i> Customers
        </a>
        <a href="reports.php" class="action-btn reports">
            <i class="fas fa-chart-line"></i> Reports & Analytics
        </a>
        <a href="users.php" class="action-btn users">
            <i class="fas fa-user-friends"></i> User Management
        </a>
        <a href="profile.php" class="action-btn profile">
            <i class="fas fa-user"></i> Profile
        </a>
    </div>

    <div class="dash-grid">
        <div class="dash-card">
            <h3>Revenue</h3>
            <canvas id="revenueChart" height="70"></canvas>
        </div>
        <div class="dash-card">
            <h3>Recent Activity</h3>
            <ul class="recent-activity-list">
                <?php foreach($recentActivity as $activity): ?>
                <li><?= htmlspecialchars($activity[0]) ?> <span class="time"><?= htmlspecialchars($activity[1]) ?></span></li>
                <?php endforeach; ?>
            </ul>
        </div>
        <div class="dash-card">
            <h3>Upcoming Returns</h3>
            <ul class="upcoming-returns-list">
                <?php foreach($upcomingReturns as $ret): ?>
                <li><?= htmlspecialchars($ret[0]) ?> <span class="date"><?= htmlspecialchars($ret[1]) ?></span></li>
                <?php endforeach; ?>
            </ul>
        </div>
        <div class="dash-card">
            <h3>Upcoming Returns</h3>
            <ul class="upcoming-returns-list">
                <?php foreach($upcomingReturns as $ret): ?>
                <li><?= htmlspecialchars($ret[0]) ?> <span class="date"><?= htmlspecialchars($ret[1]) ?></span></li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
</div>
<script>
const ctx = document.getElementById('revenueChart').getContext('2d');
const revenueChart = new Chart(ctx, {
    type: 'line',
    data: {
        labels: <?= json_encode($revenueLabels) ?>,
        datasets: [{
            data: <?= json_encode($revenueData) ?>,
            label: 'Revenue',
            borderColor: '#6c47ff',
            backgroundColor: 'rgba(108,71,255,0.08)',
            tension: 0.41,
            fill: true,
            pointRadius: 4,
            pointBackgroundColor: "#6c47ff"
        }]
    },
    options: {
        plugins: { legend: { display: false } },
        scales: {
            y: {
                beginAtZero: true,
                ticks: { callback: v => '$'+(v/1000)+'k' }
            }
        }
    }
});
</script>
</body>
</html>