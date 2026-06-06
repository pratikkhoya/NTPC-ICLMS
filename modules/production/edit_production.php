<?php
session_start();
include __DIR__ . '/../../config/db.php';

if(!isset($_SESSION['user_id'])){
    header("Location: ../../login.php");
    exit();
}

$id = $_GET['id'];

/* =========================
   UPDATE RECORD
========================= */
if(isset($_POST['update'])){

    $mine_id = $_POST['mine_id'];
    $production_date = $_POST['production_date'];
    $target_output = $_POST['target_output'];
    $actual_output = $_POST['actual_output'];
    $fuel_efficiency = $_POST['fuel_efficiency'];
    $delay_reason = $_POST['delay_reason'];

    $sql = "UPDATE production_logs SET
            mine_id='$mine_id',
            production_date='$production_date',
            target_output='$target_output',
            actual_output='$actual_output',
            fuel_efficiency='$fuel_efficiency',
            delay_reason='$delay_reason'
            WHERE id='$id'";

    mysqli_query($conn, $sql);

    header("Location: view_production.php");
    exit();
}

/* =========================
   LOAD RECORD
========================= */
$result = mysqli_query($conn,
"SELECT * FROM production_logs WHERE id='$id'");

$row = mysqli_fetch_assoc($result);

/* =========================
   LOAD MINES
========================= */
$mines = mysqli_query($conn,
"SELECT id, mine_name FROM mines");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Production</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<?php include '../../includes/sidebar.php'; ?>

<div style="margin-left:260px; padding:20px;">

<div class="container mt-4">

    <h3>Edit Production Record</h3>

    <form method="POST">

        <div class="mb-3">
            <label>Mine</label>
            <select name="mine_id" class="form-control" required>

                <?php while($mine = mysqli_fetch_assoc($mines)){ ?>

                    <option value="<?= $mine['id']; ?>"
                    <?= ($mine['id'] == $row['mine_id']) ? 'selected' : ''; ?>>
                        <?= $mine['mine_name']; ?>
                    </option>

                <?php } ?>

            </select>
        </div>

        <div class="mb-3">
            <label>Production Date</label>
            <input type="date"
                   name="production_date"
                   class="form-control"
                   value="<?= $row['production_date']; ?>"
                   required>
        </div>

        <div class="mb-3">
            <label>Target Output</label>
            <input type="number"
                   name="target_output"
                   class="form-control"
                   value="<?= $row['target_output']; ?>"
                   required>
        </div>

        <div class="mb-3">
            <label>Actual Output</label>
            <input type="number"
                   name="actual_output"
                   class="form-control"
                   value="<?= $row['actual_output']; ?>"
                   required>
        </div>

        <div class="mb-3">
            <label>Fuel Efficiency</label>
            <input type="number"
                   step="0.01"
                   name="fuel_efficiency"
                   class="form-control"
                   value="<?= $row['fuel_efficiency']; ?>">
        </div>

        <div class="mb-3">
            <label>Delay Reason</label>
            <textarea name="delay_reason"
                      class="form-control"><?= $row['delay_reason']; ?></textarea>
        </div>

        <button type="submit"
                name="update"
                class="btn btn-primary">
            Update Record
        </button>

        <a href="view_production.php"
           class="btn btn-secondary">
            Back
        </a>

    </form>

</div>
</div>

</body>
</html>