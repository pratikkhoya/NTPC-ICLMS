<?php
session_start();
include __DIR__ . '/../../config/db.php';

if(!isset($_SESSION['user_id'])){
    header("Location: ../../login.php");
    exit();
}

if(isset($_POST['submit'])){

    $contractor_name = $_POST['contractor_name'];
    $assigned_mine = $_POST['assigned_mine'];
    $contract_start = $_POST['contract_start'];
    $contract_end = $_POST['contract_end'];
    $progress_percent = $_POST['progress_percent'];
    $penalties = $_POST['penalties'];
    $equipment_count = $_POST['equipment_count'];
    $status = $_POST['status'];

    $sql = "INSERT INTO contractors
    (contractor_name, assigned_mine, contract_start, contract_end,
     progress_percent, penalties, equipment_count, status)
    VALUES
    ('$contractor_name', '$assigned_mine', '$contract_start',
     '$contract_end', '$progress_percent', '$penalties',
     '$equipment_count', '$status')";

    mysqli_query($conn, $sql);

    header("Location: view_contractors.php");
    exit();
}

$mines = mysqli_query($conn, "SELECT id, mine_name FROM mines");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Contractor</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<?php include '../../includes/sidebar.php'; ?>

<div style="margin-left:260px; padding:20px;">

    <h3>Add Contractor</h3>

    <form method="POST">

        <div class="mb-3">
            <label>Contractor Name</label>
            <input type="text"
                   name="contractor_name"
                   class="form-control"
                   required>
        </div>

        <div class="mb-3">
            <label>Select Mine</label>
            <select name="assigned_mine"
                    class="form-control"
                    required>

                <option value="">-- Select Mine --</option>

                <?php while($row = mysqli_fetch_assoc($mines)) { ?>

                    <option value="<?= $row['id'] ?>">
                        <?= $row['mine_name'] ?>
                    </option>

                <?php } ?>

            </select>
        </div>

        <div class="mb-3">
            <label>Contract Start</label>
            <input type="date"
                   name="contract_start"
                   class="form-control"
                   required>
        </div>

        <div class="mb-3">
            <label>Contract End</label>
            <input type="date"
                   name="contract_end"
                   class="form-control"
                   required>
        </div>

        <div class="mb-3">
            <label>Progress (%)</label>
            <input type="number"
                   name="progress_percent"
                   class="form-control"
                   min="0"
                   max="100">
        </div>

        <div class="mb-3">
            <label>Penalties</label>
            <input type="number"
                   step="0.01"
                   name="penalties"
                   class="form-control">
        </div>

        <div class="mb-3">
            <label>Equipment Count</label>
            <input type="number"
                   name="equipment_count"
                   class="form-control">
        </div>

        <div class="mb-3">
            <label>Status</label>
            <select name="status" class="form-control">
                <option value="Active">Active</option>
                <option value="Completed">Completed</option>
                <option value="On Hold">On Hold</option>
                <option value="Terminated">Terminated</option>
            </select>
        </div>

        <button type="submit"
                name="submit"
                class="btn btn-primary">
            Save Contractor
        </button>

        <a href="view_contractors.php"
           class="btn btn-secondary">
            Back
        </a>

    </form>

</div>

</body>
</html>