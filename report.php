
<?php
require_once "includes/auth.php";
requireStudent();

require_once "config/database.php";

$message = "";
$success = false;

// Get equipment list from database
$stmt = $pdo->query(
    "SELECT id, equipment_name, lab_name
     FROM equipment
     ORDER BY equipment_name"
);

$equipmentList = $stmt->fetchAll();

// Process complaint form
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $equipmentId = filter_input(
        INPUT_POST,
        "equipment_id",
        FILTER_VALIDATE_INT
    );

    $description = trim($_POST["description"] ?? "");

    if (!$equipmentId || empty($description)) {
        $message = "Please select equipment and enter a description.";
    } else {

        // Check whether selected equipment exists
        $check = $pdo->prepare(
            "SELECT id FROM equipment WHERE id = ?"
        );

        $check->execute([$equipmentId]);

        if (!$check->fetch()) {
            $message = "Invalid equipment selected.";
        } else {

            // Save complaint
            $stmt = $pdo->prepare(
                "INSERT INTO complaints
                 (user_id, equipment_id, description, status)
                 VALUES (?, ?, ?, 'Pending')"
            );

            $stmt->execute([
                $_SESSION["user_id"],
                $equipmentId,
                $description
            ]);

            $success = true;
            $message = "Your complaint has been submitted successfully.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>LabCare - Report Equipment Issue</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-dark px-4">
    <a class="navbar-brand" href="dashboard.php">LabCare</a>

    <a href="logout.php" class="btn btn-danger btn-sm">
        Logout
    </a>
</nav>

<div class="container mt-5">

    <div class="row justify-content-center">
        <div class="col-md-7">

            <div class="card shadow">

                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">Report Equipment Problem</h4>
                </div>

                <div class="card-body">

                    <?php if ($message !== ""): ?>
                        <div class="alert <?php echo $success ? 'alert-success' : 'alert-danger'; ?>">
                            <?php echo htmlspecialchars($message); ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST">

                        <div class="mb-3">
                            <label class="form-label">
                                Select Equipment
                            </label>

                            <select name="equipment_id"
                                    class="form-select" required>

                                <option value="">Choose Equipment</option>

                                <?php foreach ($equipmentList as $item): ?>

                                    <option value="<?php echo $item['id']; ?>">
                                        <?php echo htmlspecialchars(
                                            $item['equipment_name'] .
                                            " - " .
                                            $item['lab_name']
                                        ); ?>
                                    </option>

                                <?php endforeach; ?>

                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">
                                Describe the Problem
                            </label>

                            <textarea name="description"
                                      class="form-control"
                                      rows="5"
                                      maxlength="2000"
                                      placeholder="Describe the equipment problem..."
                                      required></textarea>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">
                            Submit Complaint
                        </button>

                    </form>

                    <a href="dashboard.php"
                       class="btn btn-secondary w-100 mt-3">
                        Back to Dashboard
                    </a>

                </div>
            </div>

        </div>
    </div>

</div>

</body>
</html>
