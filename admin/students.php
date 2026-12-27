
<?php
require_once "../includes/auth.php";
requireAdmin();

require_once "../config/database.php";

// Get all registered students and their complaint counts
$sql = "SELECT
            u.id,
            u.name,
            u.email,
            u.created_at,
            COUNT(c.id) AS total_complaints
        FROM users u
        LEFT JOIN complaints c ON u.id = c.user_id
        WHERE u.role = 'student'
        GROUP BY u.id, u.name, u.email, u.created_at
        ORDER BY u.id DESC";

$stmt = $pdo->query($sql);
$students = $stmt->fetchAll();

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Student Management - LabCare</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-dark px-3">
    <a class="navbar-brand" href="dashboard.php">
        LabCare Admin
    </a>

    <a href="../logout.php" class="btn btn-outline-light btn-sm">
        Logout
    </a>
</nav>

<div class="container py-4">

    <h2 class="mb-2">Student Management</h2>
    <p class="text-muted">View all registered students and their complaint records.</p>

    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h6 class="text-muted">Total Registered Students</h6>
                    <h2><?php echo count($students); ?></h2>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm">

        <div class="card-header bg-primary text-white">
            Registered Students
        </div>

        <div class="card-body table-responsive">

            <table class="table table-bordered table-hover align-middle">

                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Student Name</th>
                        <th>Email</th>
                        <th>Total Complaints</th>
                        <th>Registration Date</th>
                    </tr>
                </thead>

                <tbody>

                <?php if (count($students) > 0): ?>

                    <?php foreach ($students as $student): ?>

                        <tr>
                            <td><?php echo e($student["id"]); ?></td>

                            <td><?php echo e($student["name"]); ?></td>

                            <td><?php echo e($student["email"]); ?></td>

                            <td>
                                <span class="badge bg-info text-dark">
                                    <?php echo e($student["total_complaints"]); ?>
                                </span>
                            </td>

                            <td>
                                <?php echo e($student["created_at"]); ?>
                            </td>
                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="5" class="text-center">
                            No students registered yet.
                        </td>
                    </tr>

                <?php endif; ?>

                </tbody>

            </table>

        </div>
    </div>

    <a href="dashboard.php" class="btn btn-secondary mt-3">
        Back to Admin Dashboard
    </a>

</div>

</body>
</html>
