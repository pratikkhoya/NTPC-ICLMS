<?php
session_start();
include '../../config/db.php';

if(!isset($_SESSION['user_id'])){
    header("Location: ../../login.php");
    exit();
}

// GET ID
$id = $_GET['id'];

// FETCH EXISTING DATA
$result = mysqli_query($conn, "
SELECT * FROM environmental_clearances 
WHERE id = '$id'
");

$data = mysqli_fetch_assoc($result);

// UPDATE LOGIC
if(isset($_POST['update'])){

    $mine_id = $_POST['mine_id'];
    $clearance_type = $_POST['clearance_type'];
    $status = $_POST['status'];
    $approval_authority = $_POST['approval_authority'];
    $submission_date = $_POST['submission_date'];
    $approval_date = $_POST['approval_date'];
    $remarks = $_POST['remarks'];

    $query = "
    UPDATE environmental_clearances SET
        mine_id = '$mine_id',
        clearance_type = '$clearance_type',
        status = '$status',
        approval_authority = '$approval_authority',
        submission_date = '$submission_date',
        approval_date = '$approval_date',
        remarks = '$remarks'
    WHERE id = '$id'
    ";

    if(mysqli_query($conn, $query)){
        header("Location: view_environment.php");
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Environmental Clearance</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<?php include '../../includes/sidebar.php'; ?>

<div style="margin-left:260px; padding:20px;">

    <h3>Edit Environmental Clearance</h3>

    <form method="POST">

        <div class="mb-3">
            <label>Mine ID</label>
            <input type="number" name="mine_id" class="form-control"
                   value="<?= $data['mine_id'] ?>" required>
        </div>

        <div class="mb-3">
            <label>Clearance Type</label>
            <select name="clearance_type" class="form-control">
                <option <?= $data['clearance_type']=="Forest Clearance"?"selected":"" ?>>
                    Forest Clearance
                </option>
                <option <?= $data['clearance_type']=="Environmental Clearance"?"selected":"" ?>>
                    Environmental Clearance
                </option>
                <option <?= $data['clearance_type']=="Pollution Clearance"?"selected":"" ?>>
                    Pollution Clearance
                </option>
                <option <?= $data['clearance_type']=="Mining Permission"?"selected":"" ?>>
                    Mining Permission
                </option>
            </select>
        </div>

        <div class="mb-3">
            <label>Status</label>
            <select name="status" class="form-control">
                <option value="pending" <?= $data['status']=="pending"?"selected":"" ?>>Pending</option>
                <option value="approved" <?= $data['status']=="approved"?"selected":"" ?>>Approved</option>
                <option value="rejected" <?= $data['status']=="rejected"?"selected":"" ?>>Rejected</option>
            </select>
        </div>

        <div class="mb-3">
            <label>Approval Authority</label>
            <input type="text" name="approval_authority" class="form-control"
                   value="<?= $data['approval_authority'] ?>">
        </div>

        <div class="mb-3">
            <label>Submission Date</label>
            <input type="date" name="submission_date" class="form-control"
                   value="<?= $data['submission_date'] ?>">
        </div>

        <div class="mb-3">
            <label>Approval Date</label>
            <input type="date" name="approval_date" class="form-control"
                   value="<?= $data['approval_date'] ?>">
        </div>

        <div class="mb-3">
            <label>Remarks</label>
            <textarea name="remarks" class="form-control"><?= $data['remarks'] ?></textarea>
        </div>

        <button type="submit" name="update" class="btn btn-primary">
            Update
        </button>

        <a href="view_environment.php" class="btn btn-secondary">
            Back
        </a>

    </form>

</div>

</body>
</html>