
<?php

require_once "includes/auth.php";
requireStudent();

require_once "config/database.php";

$userId = $_SESSION["user_id"];

// Fetch complaints submitted by the logged-in student
$stmt = $pdo->prepare("
    SELECT
        complaints.id,
        complaints.description,
        complaints.status,
        complaints.created_at,
        equipment.equipment_name,
        equipment.lab_name
    FROM complaints
    INNER JOIN equipment
        ON complaints.equipment_id = equipment.id
    WHERE complaints.user_id = ?
    ORDER BY complaints.created_at DESC
");

$stmt->execute([$userId]);

$complaints = $stmt->fetchAll();

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>LabCare - My Complaints</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-dark px-4">

    <a class="navbar-brand" href="dashboard.php">
        LabCare
    </a>

    <div>
        <a href="dashboard.php" class="btn btn-secondary btn-sm">
            Dashboard
        </a>

        <a href="logout.php" class="btn btn-danger btn-sm">
            Logout
        </a>
    </div>

</nav>

<div class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h2>My Complaints</h2>

        <a href="report.php" class="btn btn-primary">
            + New Complaint
        </a>

    </div>

    <div class="card shadow-sm">

        <div class="card-body table-responsive">

            <table class="table table-bordered table-hover">

                <thead class="table-dark">

                    <tr>
                        <th>ID</th>
                        <th>Equipment</th>
                        <th>Laboratory</th>
                        <th>Description</th>
                        <th>Status</th>
                        <th>Date</th>
                    </tr>

                </thead>

                <tbody>

                    <?php if (count($complaints) > 0): ?>

                        <?php foreach ($complaints as $complaint): ?>

                            <tr>

                                <td>
                                    <?php echo (int)$complaint["id"]; ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars(
                                        $complaint["equipment_name"]
                                    ); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars(
                                        $complaint["lab_name"]
                                    ); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars(
                                        $complaint["description"]
                                    ); ?>
                                </td>

                                <td>

                                    <?php
                                    $status = $complaint["status"];

                                    if ($status === "Pending") {
                                        $badge = "bg-warning text-dark";
                                    } elseif ($status === "In Progress") {
                                        $badge = "bg-primary";
                                    } else {
                                        $badge = "bg-success";
                                    }
                                    ?>

                                    <span class="badge <?php echo $badge; ?>">
                                        <?php echo htmlspecialchars($status); ?>
                                    </span>

                                </td>

                                <td>
                                    <?php echo htmlspecialchars(
                                        $complaint["created_at"]
                                    ); ?>
                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="6" class="text-center">
                                You have not submitted any complaints yet.
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

</body>
</html>
