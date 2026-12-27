
<?php
require_once "includes/auth.php";
requireStudent();

require_once "config/database.php";

$userId = $_SESSION["user_id"];

$stmt = $pdo->prepare(
    "SELECT
        COUNT(*) AS total,
        SUM(status = 'Pending') AS pending,
        SUM(status = 'Resolved') AS resolved
     FROM complaints
     WHERE user_id = ?"
);

$stmt->execute([$userId]);
$stats = $stmt->fetch();

$total = $stats["total"] ?? 0;
$pending = $stats["pending"] ?? 0;
$resolved = $stats["resolved"] ?? 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>LabCare Student Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { background: #f0f4f8; font-family: Arial, sans-serif; }
.navbar { background: #102a43; }
.card { border: none; border-radius: 12px; }
.stat-number { font-size: 30px; font-weight: bold; color: #0f766e; }
</style>
</head>

<body>

<nav class="navbar navbar-dark px-4 py-3">
    <span class="navbar-brand fw-bold">LabCare</span>
    <a href="logout.php" class="btn btn-outline-light btn-sm">
        Logout
    </a>
</nav>

<div class="container py-5">

    <h3>Welcome, <?= htmlspecialchars($_SESSION["name"]) ?>!</h3>

    <p class="text-secondary">
        Student Dashboard - Laboratory Equipment Management
    </p>

    <div class="row g-3 mt-3">

        <div class="col-md-4">
            <div class="card shadow-sm p-4">
                <h6>Total Complaints</h6>
                <div class="stat-number"><?= (int)$total ?></div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm p-4">
                <h6>Pending Complaints</h6>
                <div class="stat-number"><?= (int)$pending ?></div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm p-4">
                <h6>Resolved Complaints</h6>
                <div class="stat-number"><?= (int)$resolved ?></div>
            </div>
        </div>

    </div>

    <div class="card shadow-sm p-4 mt-4">
        <h5>Quick Actions</h5>
        <p class="text-secondary">
            Report damaged laboratory equipment and track repair progress.
        </p>

        <a href="report.php" class="btn btn-success">
            Report an Issue
        </a>

        <a href="complaints.php" class="btn btn-outline-primary mt-2">
            View My Complaints
        </a>
    </div>

</div>

</body>
</html>
