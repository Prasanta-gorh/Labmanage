<?php

require_once "../includes/auth.php";
requireAdmin();

require_once "../config/database.php";

// Get total students
$stmt = $pdo->query(
    "SELECT COUNT(*) FROM users WHERE role = 'student'"
);
$totalStudents = $stmt->fetchColumn();

// Get total equipment
$stmt = $pdo->query(
    "SELECT COUNT(*) FROM equipment"
);
$totalEquipment = $stmt->fetchColumn();

// Get total complaints
$stmt = $pdo->query(
    "SELECT COUNT(*) FROM complaints"
);
$totalComplaints = $stmt->fetchColumn();

// Get pending complaints
$stmt = $pdo->query(
    "SELECT COUNT(*) FROM complaints WHERE status = 'Pending'"
);
$pendingComplaints = $stmt->fetchColumn();

// Get recent complaints
$stmt = $pdo->query("
    SELECT complaints.*, users.name,
           equipment.equipment_name
    FROM complaints
    JOIN users ON complaints.user_id = users.id
    JOIN equipment ON complaints.equipment_id = equipment.id
    ORDER BY complaints.created_at DESC
    LIMIT 5
");

$recentComplaints = $stmt->fetchAll();

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>LabCare Admin Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">


<div class="container mt-4">

    <h3>Admin Management</h3>

    <div class="d-flex flex-wrap gap-3 mt-3">

        <a href="complaints.php" class="btn btn-primary">
            Manage Complaints
        </a>

        <a href="equipment.php" class="btn btn-success">
            Manage Equipment
        </a>

        <a href="students.php" class="btn btn-info">
            Manage Students
        </a>

        <a href="../logout.php" class="btn btn-danger">
            Logout
        </a>

    </div>



<a href="report.php" class="btn btn-primary">
    Report Damaged Equipment
</a>

<a href="complaints.php" class="btn btn-success">
    My Complaints
</a>

<a href="logout.php" class="btn btn-danger">
    Logout
</a>



<nav class="navbar navbar-dark bg-dark px-4">

    <a class="navbar-brand" href="dashboard.php">
        LabCare Admin
    </a>

    <div class="text-white">
        Welcome, <?php echo htmlspecialchars($_SESSION['name']); ?>

        <a href="../logout.php" class="btn btn-danger btn-sm ms-3">
            Logout
        </a>
    </div>

</nav>

<div class="container mt-4">

    <h2>Admin Dashboard</h2>

    <p class="text-muted">
        Manage laboratory equipment and student complaints.
    </p>

    <div class="row mt-4">

        <div class="col-md-3 mb-3">
            <div class="card bg-primary text-white p-3">
                <h5>Total Students</h5>
                <h2><?php echo $totalStudents; ?></h2>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card bg-success text-white p-3">
                <h5>Total Equipment</h5>
                <h2><?php echo $totalEquipment; ?></h2>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card bg-warning text-dark p-3">
                <h5>Total Complaints</h5>
                <h2><?php echo $totalComplaints; ?></h2>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card bg-danger text-white p-3">
                <h5>Pending Complaints</h5>
                <h2><?php echo $pendingComplaints; ?></h2>
            </div>
        </div>

    </div>

    <div class="card mt-4">

        <div class="card-header">
            <h5>Recent Complaints</h5>
        </div>

        <div class="card-body table-responsive">

            <table class="table table-bordered table-striped">

                <thead>
                    <tr>
                        <th>Student</th>
                        <th>Equipment</th>
                        <th>Description</th>
                        <th>Status</th>
                        <th>Date</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if (count($recentComplaints) > 0): ?>

                        <?php foreach ($recentComplaints as $complaint): ?>

                            <tr>
                                <td>
                                    <?php echo htmlspecialchars($complaint['name']); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($complaint['equipment_name']); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($complaint['description']); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($complaint['status']); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($complaint['created_at']); ?>
                                </td>
                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="5" class="text-center">
                                No complaints found.
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

    <div class="mt-4">

        <a href="complaints.php" class="btn btn-primary">
            Manage Complaints
        </a>

        <a href="equipment.php" class="btn btn-success">
            Manage Equipment
        </a>

        <a href="students.php" class="btn btn-secondary">
            View Students
        </a>

    </div>

</div>

</body>
</html>