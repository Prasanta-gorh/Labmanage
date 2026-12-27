
<?php
require_once "../includes/auth.php";
requireAdmin();

require_once "../config/database.php";

$message = "";
$messageType = "success";

// ADD EQUIPMENT
if (isset($_POST["add_equipment"])) {

    $name = trim($_POST["equipment_name"]);
    $lab = trim($_POST["lab_name"]);
    $quantity = $_POST["quantity"];
    $condition = $_POST["item_condition"];

    if ($name === "" || $lab === "" || !is_numeric($quantity) || $quantity < 0) {
        $message = "Please enter valid equipment details.";
        $messageType = "danger";
    } else {
        $stmt = $pdo->prepare(
            "INSERT INTO equipment
            (equipment_name, lab_name, quantity, item_condition)
            VALUES (?, ?, ?, ?)"
        );

        $stmt->execute([$name, $lab, (int)$quantity, $condition]);

        header("Location: equipment.php?added=1");
        exit;
    }
}

// UPDATE EQUIPMENT
if (isset($_POST["update_equipment"])) {

    $id = (int)$_POST["equipment_id"];
    $name = trim($_POST["equipment_name"]);
    $lab = trim($_POST["lab_name"]);
    $quantity = $_POST["quantity"];
    $condition = $_POST["item_condition"];

    if ($id <= 0 || $name === "" || $lab === "" ||
        !is_numeric($quantity) || $quantity < 0) {
        $message = "Please enter valid equipment details.";
        $messageType = "danger";
    } else {
        $stmt = $pdo->prepare(
            "UPDATE equipment
             SET equipment_name = ?, lab_name = ?,
                 quantity = ?, item_condition = ?
             WHERE id = ?"
        );

        $stmt->execute([
            $name, $lab, (int)$quantity, $condition, $id
        ]);

        header("Location: equipment.php?updated=1");
        exit;
    }
}

// DELETE EQUIPMENT
if (isset($_POST["delete_equipment"])) {

    $id = (int)$_POST["equipment_id"];

    $check = $pdo->prepare(
        "SELECT COUNT(*) FROM complaints WHERE equipment_id = ?"
    );
    $check->execute([$id]);

    if ($check->fetchColumn() > 0) {
        $message = "Cannot delete this equipment because complaints are linked to it.";
        $messageType = "danger";
    } else {
        $stmt = $pdo->prepare("DELETE FROM equipment WHERE id = ?");
        $stmt->execute([$id]);

        header("Location: equipment.php?deleted=1");
        exit;
    }
}

// SUCCESS MESSAGES
if (isset($_GET["added"])) {
    $message = "Equipment added successfully.";
}
if (isset($_GET["updated"])) {
    $message = "Equipment updated successfully.";
}
if (isset($_GET["deleted"])) {
    $message = "Equipment deleted successfully.";
}

// GET EQUIPMENT FOR EDITING
$editEquipment = null;

if (isset($_GET["edit"])) {
    $id = (int)$_GET["edit"];

    $stmt = $pdo->prepare("SELECT * FROM equipment WHERE id = ?");
    $stmt->execute([$id]);
    $editEquipment = $stmt->fetch();
}

// GET ALL EQUIPMENT
$stmt = $pdo->query("SELECT * FROM equipment ORDER BY id DESC");
$equipmentList = $stmt->fetchAll();

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Equipment Management - LabCare</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-dark px-3">
    <a class="navbar-brand" href="dashboard.php">LabCare Admin</a>
    <a href="../logout.php" class="btn btn-outline-light btn-sm">Logout</a>
</nav>

<div class="container py-4">

    <h2 class="mb-4">Equipment Management</h2>

    <?php if ($message !== ""): ?>
        <div class="alert alert-<?php echo e($messageType); ?>">
            <?php echo e($message); ?>
        </div>
    <?php endif; ?>

    <div class="card shadow-sm mb-4">
        <div class="card-header bg-primary text-white">
            <?php echo $editEquipment ? "Edit Equipment" : "Add New Equipment"; ?>
        </div>

        <div class="card-body">

            <form method="POST">

                <?php if ($editEquipment): ?>
                    <input type="hidden" name="equipment_id"
                           value="<?php echo e($editEquipment["id"]); ?>">
                <?php endif; ?>

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Equipment Name</label>
                        <input type="text" name="equipment_name"
                               class="form-control" required
                               value="<?php echo e($editEquipment["equipment_name"] ?? ""); ?>">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Lab Name</label>
                        <input type="text" name="lab_name"
                               class="form-control" required
                               value="<?php echo e($editEquipment["lab_name"] ?? ""); ?>">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Quantity</label>
                        <input type="number" name="quantity"
                               class="form-control" min="0" required
                               value="<?php echo e($editEquipment["quantity"] ?? ""); ?>">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Condition</label>
                        <select name="item_condition" class="form-select" required>
                            <?php
                            $conditions = ["Good", "Damaged", "Under Maintenance"];
                            $selected = $editEquipment["item_condition"] ?? "Good";

                            foreach ($conditions as $condition):
                            ?>
                                <option value="<?php echo e($condition); ?>"
                                    <?php echo $selected === $condition ? "selected" : ""; ?>>
                                    <?php echo e($condition); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                </div>

                <?php if ($editEquipment): ?>
                    <button type="submit" name="update_equipment"
                            class="btn btn-success">Update Equipment</button>
                    <a href="equipment.php" class="btn btn-secondary">Cancel</a>
                <?php else: ?>
                    <button type="submit" name="add_equipment"
                            class="btn btn-primary">Add Equipment</button>
                <?php endif; ?>

            </form>

        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-header bg-dark text-white">
            All Laboratory Equipment
        </div>

        <div class="card-body table-responsive">

            <table class="table table-bordered table-hover align-middle">

                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Equipment</th>
                        <th>Lab</th>
                        <th>Quantity</th>
                        <th>Condition</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                <?php foreach ($equipmentList as $item): ?>
                    <tr>
                        <td><?php echo e($item["id"]); ?></td>
                        <td><?php echo e($item["equipment_name"]); ?></td>
                        <td><?php echo e($item["lab_name"]); ?></td>
                        <td><?php echo e($item["quantity"]); ?></td>
                        <td><?php echo e($item["item_condition"]); ?></td>

                        <td>
                            <a href="equipment.php?edit=<?php echo e($item["id"]); ?>"
                               class="btn btn-warning btn-sm">Edit</a>

                            <form method="POST" class="d-inline"
                                  onsubmit="return confirm('Are you sure you want to delete this equipment?');">

                                <input type="hidden" name="equipment_id"
                                       value="<?php echo e($item["id"]); ?>">

                                <button type="submit" name="delete_equipment"
                                        class="btn btn-danger btn-sm">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>

                <?php if (count($equipmentList) === 0): ?>
                    <tr>
                        <td colspan="6" class="text-center">
                            No equipment found.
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
