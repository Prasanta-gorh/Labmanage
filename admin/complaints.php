
<?php

require_once "../includes/auth.php";
requireAdmin();

require_once "../config/database.php";

$message = "";

// Update complaint status
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $complaintId = filter_input(
        INPUT_POST,
        "complaint_id",
        FILTER_VALIDATE_INT
    );

    $status = $_POST["status"] ?? "";

    $allowedStatuses = [
        "Pending",
        "In Progress",
        "Resolved"
    ];

    if (!$complaintId || !in_array($status, $allowedStatuses, true)) {
        $message = "Invalid complaint or status.";
    } else {

        $stmt = $pdo->prepare(
            "UPDATE complaints SET status = ?
             WHERE id = ?"
        );

        $stmt->execute([$status, $complaintId]);

        header("Location: complaints.php?updated=1");
        exit;
    }
}

// Fetch all complaints
$stmt = $pdo->query("
    SELECT
        complaints.id,
        complaints.description,
        complaints.status,
        complaints.created_at,
        users.name AS student_name,
        users.email,
        equipment.equipment_name,
        equipment.lab_name
    FROM complaints
    INNER JOIN users
        ON complaints.user_id = users.id
    INNER JOIN equipment
        ON complaints.equipment_id = equipment.id
    ORDER BY complaints.created_at DESC
");

$complaints = $stmt->fetchAll();

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>LabCare - Manage Complaints</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-dark px-4">

    <a class="navbar-brand" href="dashboard.php">
        LabCare Admin
    </a>

    <div>
        <a href="dashboard.php" class="btn btn-secondary btn-sm">
            Dashboard
        </a>

        <a href="../logout.php" class="btn btn-danger btn-sm">
            Logout
        </a>
    </div>

</nav>

<div class="container mt-4">

    <h2 class="mb-4">Manage Student Complaints</h2>

    <?php if (isset($_GET["updated"])): ?>
        <div class="alert alert-success">
            Complaint status updated successfully!
        </div>
    <?php endif; ?>

    <?php if ($message !== ""): ?>
        <div class="alert alert-danger">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php endif; ?>

    <div class="card shadow-sm">

        <div class="card-body table-responsive">

            <table class="table table-bordered table-hover">

                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Student</th>
                        <th>Equipment</th>
                        <th>Laboratory</th>
                        <th>Description</th>
                        <th>Status</th>
                        <th>Update Status</th>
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
                                    <?php echo htmlspecialchars($complaint["student_name"]); ?>
                                    <br>
                                    <small>
                                        <?php echo htmlspecialchars($complaint["email"]); ?>
                                    </small>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($complaint["equipment_name"]); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($complaint["lab_name"]); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($complaint["description"]); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($complaint["status"]); ?>
                                </td>

                                <td>

                                    <form method="POST">

                                        <input type="hidden"
                                               name="complaint_id"
                                               value="<?php echo (int)$complaint["id"]; ?>">

                                        <select name="status"
                                                class="form-select form-select-sm mb-2">

                                            <option value="Pending"
                                                <?php echo $complaint["status"] === "Pending" ? "selected" : ""; ?>>
                                                Pending
                                            </option>

                                            <option value="In Progress"
                                                <?php echo $complaint["status"] === "In Progress" ? "selected" : ""; ?>>
                                                In Progress
                                            </option>

                                            <option value="Resolved"
                                                <?php echo $complaint["status"] === "Resolved" ? "selected" : ""; ?>>
                                                Resolved
                                            </option>

                                        </select>

                                        <button type="submit"
                                                class="btn btn-primary btn-sm">
                                            Update
                                        </button>

                                    </form>

                                </td>

                                <td>
                                    <?php echo htmlspecialchars($complaint["created_at"]); ?>
                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="8" class="text-center">
                                No complaints found.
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
