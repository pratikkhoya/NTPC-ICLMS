<?php
session_start();
include __DIR__ . '/../../config/db.php';

if(!isset($_SESSION['user_id'])){
    header("Location: ../../login.php");
    exit();
}

$id = $_GET['id'];

// Fetch existing record
$result = mysqli_query($conn, "SELECT * FROM land_acquisition WHERE id=$id");
$data = mysqli_fetch_assoc($result);

// Update logic
if(isset($_POST['update'])){

    $mine_id = $_POST['mine_id'];
    $village = $_POST['village_name'];
    $owner = $_POST['land_owner'];
    $total = $_POST['total_land'];
    $acquired = $_POST['acquired_land'];
    $status = $_POST['acquisition_status'];
    $rr = $_POST['rr_completion_percent'];

    $sql = "UPDATE land_acquisition SET 
        mine_id='$mine_id',
        village_name='$village',
        land_owner='$owner',
        total_land='$total',
        acquired_land='$acquired',
        acquisition_status='$status',
        rr_completion_percent='$rr'
        WHERE id=$id";

    mysqli_query($conn, $sql);

    header("Location: view_land.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Land Record</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <?php include '../../includes/sidebar.php'; ?>

<div style="margin-left:260px; padding:20px;">

<div class="container mt-4">

    <h3>Edit Land Acquisition Record</h3>

    <form method="POST">

        <input type="number" name="mine_id"
               value="<?= $data['mine_id'] ?>"
               class="form-control mb-2" required>

        <input type="text" name="village_name"
               value="<?= $data['village_name'] ?>"
               class="form-control mb-2">

        <input type="text" name="land_owner"
               value="<?= $data['land_owner'] ?>"
               class="form-control mb-2">

        <input type="number" step="0.01" name="total_land"
               value="<?= $data['total_land'] ?>"
               class="form-control mb-2">

        <input type="number" step="0.01" name="acquired_land"
               value="<?= $data['acquired_land'] ?>"
               class="form-control mb-2">

        <select name="acquisition_status" class="form-control mb-2">
            <option value="pending" <?= $data['acquisition_status']=='pending'?'selected':'' ?>>Pending</option>
            <option value="in_progress" <?= $data['acquisition_status']=='in_progress'?'selected':'' ?>>In Progress</option>
            <option value="completed" <?= $data['acquisition_status']=='completed'?'selected':'' ?>>Completed</option>
            <option value="dispute" <?= $data['acquisition_status']=='dispute'?'selected':'' ?>>Dispute</option>
        </select>

        <input type="number" name="rr_completion_percent"
               value="<?= $data['rr_completion_percent'] ?>"
               class="form-control mb-2">

        <button class="btn btn-primary" name="update">Update Record</button>

        <a href="view_land.php" class="btn btn-secondary">Back</a>

    </form>

</div>
</div>

</body>
</html>