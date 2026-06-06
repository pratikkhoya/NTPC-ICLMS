<?php
session_start();
include __DIR__ . '/../../config/db.php';

if(!isset($_SESSION['user_id'])){
    header("Location: ../../login.php");
    exit();
}

$id = $_GET['id'];

$result = mysqli_query($conn, "SELECT * FROM contractors WHERE id='$id'");
$row = mysqli_fetch_assoc($result);

if(isset($_POST['update'])){

    $contractor_name = $_POST['contractor_name'];
    $assigned_mine = $_POST['assigned_mine'];
    $contract_start = $_POST['contract_start'];
    $contract_end = $_POST['contract_end'];
    $progress_percent = $_POST['progress_percent'];
    $penalties = $_POST['penalties'];
    $equipment_count = $_POST['equipment_count'];
    $status = $_POST['status'];

    $sql = "UPDATE contractors SET
            contractor_name='$contractor_name',
            assigned_mine='$assigned_mine',
            contract_start='$contract_start',
            contract_end='$contract_end',
            progress_percent='$progress_percent',
            penalties='$penalties',
            equipment_count='$equipment_count',
            status='$status'
            WHERE id='$id'";

    mysqli_query($conn, $sql);

    header("Location: view_contractors.php");
    exit();
}

$mines = mysqli_query($conn, "SELECT mine_name FROM mines");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Contractor</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<?php include '../../includes/sidebar.php'; ?>

<div style="margin-left:260px; padding:20px;">

    <h3>Edit Contractor</h3>

    <form method="POST">

        <div class="mb-3">
            <label>Contractor Name</label>
            <input type="text"
                   name="contractor_name"
                   class="form-control"
                   value="<?= $row['contractor_name']; ?>"
                   required>
        </div>

        <div class="mb-3">
            <label>Assigned Mine</label>
            <select name="assigned_mine" class="form-control" required>

                <?php while($mine = mysqli_fetch_assoc($mines)) { ?>

                    <option value="<?= $mine['mine_name']; ?>"
                        <?= ($mine['mine_name'] == $row['assigned_mine']) ? 'selected' : ''; ?>>
                        <?= $mine['mine_name']; ?>
                    </option>

                <?php } ?>

            </select>
        </div>

        <div class="mb-3">
            <label>Contract Start</label>
            <input type="date"
                   name="contract_start"
                   class="form-control"
                   value="<?= $row['contract_start']; ?>">
        </div>

        <div class="mb-3">
            <label>Contract End</label>
            <input type="date"
                   name="contract_end"
                   class="form-control"
                   value="<?= $row['contract_end']; ?>">
        </div>

        <div class="mb-3">
            <label>Progress (%)</label>
            <input type="number"
                   name="progress_percent"
                   class="form-control"
                   value="<?= $row['progress_percent']; ?>">
        </div>

        <div class="mb-3">
            <label>Penalties</label>
            <input type="number"
                   step="0.01"
                   name="penalties"
                   class="form-control"
                   value="<?= $row['penalties']; ?>">
        </div>

        <div class="mb-3">
            <label>Equipment Count</label>
            <input type="number"
                   name="equipment_count"
                   class="form-control"
                   value="<?= $row['equipment_count']; ?>">
        </div>

        <div class="mb-3">
            <label>Status</label>
            <select name="status" class="form-control">

                <option value="Active" <?= ($row['status']=='Active') ? 'selected' : ''; ?>>
                    Active
                </option>

                <option value="Completed" <?= ($row['status']=='Completed') ? 'selected' : ''; ?>>
                    Completed
                </option>

                <option value="On Hold" <?= ($row['status']=='On Hold') ? 'selected' : ''; ?>>
                    On Hold
                </option>

                <option value="Terminated" <?= ($row['status']=='Terminated') ? 'selected' : ''; ?>>
                    Terminated
                </option>

            </select>
        </div>

        <button type="submit" name="update" class="btn btn-success">
            Update Contractor
        </button>

        <a href="view_contractors.php" class="btn btn-secondary">
            Back
        </a>

    </form>

</div>

</body>
</html>