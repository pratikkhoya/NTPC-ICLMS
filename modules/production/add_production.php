<?php
session_start();
include __DIR__ . '/../../config/db.php';

if(!isset($_SESSION['user_id'])){
    header("Location: ../../login.php");
    exit();
}

/* =========================
   INSERT LOGIC
========================= */
if(isset($_POST['submit'])){

    $mine_id = $_POST['mine_id'];
    $production_date = $_POST['production_date'];
    $target_output = $_POST['target_output'];
    $actual_output = $_POST['actual_output'];
    $fuel_efficiency = $_POST['fuel_efficiency'];
    $delay_reason = $_POST['delay_reason'];

    $sql = "INSERT INTO production_logs
    (mine_id, production_date, target_output, actual_output, fuel_efficiency, delay_reason)
    VALUES
    ('$mine_id', '$production_date', '$target_output', '$actual_output', '$fuel_efficiency', '$delay_reason')";

    mysqli_query($conn, $sql);

    header("Location: view_production.php");
    exit();
}

/* =========================
   LOAD MINES FOR DROPDOWN
========================= */
$mines = mysqli_query($conn, "SELECT id, mine_name FROM mines");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Production</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<?php include '../../includes/sidebar.php'; ?>

<div style="margin-left:260px; padding:20px;">

    <h3>Add Production Record</h3>

    <form method="POST">

        <!-- MINE DROPDOWN -->
        <div class="mb-3">
            <label>Select Mine</label>
            <select name="mine_id" class="form-control" required>
                <option value="">-- Select Mine --</option>
                <?php while($row = mysqli_fetch_assoc($mines)) { ?>
                    <option value="<?= $row['id'] ?>">
                        <?= $row['mine_name'] ?>
                    </option>
                <?php } ?>
            </select>
        </div>

        <!-- DATE -->
        <div class="mb-3">
            <label>Production Date</label>
            <input type="date" name="production_date" class="form-control" required>
        </div>

        <!-- TARGET -->
        <div class="mb-3">
            <label>Target Output</label>
            <input type="number" name="target_output" class="form-control" required>
        </div>

        <!-- ACTUAL -->
        <div class="mb-3">
            <label>Actual Output</label>
            <input type="number" name="actual_output" class="form-control" required>
        </div>

        <!-- FUEL EFFICIENCY -->
        <div class="mb-3">
            <label>Fuel Efficiency (%)</label>
            <input type="number" step="0.01" name="fuel_efficiency" class="form-control">
        </div>

        <!-- DELAY REASON -->
        <div class="mb-3">
            <label>Delay Reason</label>
            <textarea name="delay_reason" class="form-control"></textarea>
        </div>

        <button type="submit" name="submit" class="btn btn-primary">
            Save Production
        </button>

        <a href="view_production.php" class="btn btn-secondary">Back</a>

    </form>

</div>

</body>
</html> b