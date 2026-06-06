<?php
session_start();
include __DIR__ . '/../../config/db.php';

if(!isset($_SESSION['user_id'])){
    header("Location: ../../login.php");
    exit();
}

if(isset($_POST['submit'])){

    $mine_id = $_POST['mine_id'];
    $village = $_POST['village_name'];
    $owner = $_POST['land_owner'];
    $total = $_POST['total_land'];
    $acquired = $_POST['acquired_land'];
    $status = $_POST['acquisition_status'];
    $rr = $_POST['rr_completion_percent'];

    $sql = "INSERT INTO land_acquisition 
    (mine_id, village_name, land_owner, total_land, acquired_land, acquisition_status, rr_completion_percent)
    VALUES
    ('$mine_id','$village','$owner','$total','$acquired','$status','$rr')";

    mysqli_query($conn, $sql);

    header("Location: view_land.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Land Record</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <?php include '../../includes/sidebar.php'; ?>

<div style="margin-left:260px; padding:20px;">

<div class="container mt-4">

    <h3>Add Land Acquisition Record</h3>

    <form method="POST">

        <!-- CHANGED PART ONLY: Mine ID → Dropdown -->
        <select name="mine_id" class="form-control mb-2" required>
            <option value="">-- Select Mine --</option>

            <?php
            $result = mysqli_query($conn, "SELECT id, mine_name FROM mines");

            while($row = mysqli_fetch_assoc($result)){
                echo "<option value='".$row['id']."'>".$row['mine_name']."</option>";
            }
            ?>

        </select>

        <input type="text" name="village_name" class="form-control mb-2" placeholder="Village Name">

        <input type="text" name="land_owner" class="form-control mb-2" placeholder="Land Owner">

        <input type="number" step="0.01" name="total_land" class="form-control mb-2" placeholder="Total Land">

        <input type="number" step="0.01" name="acquired_land" class="form-control mb-2" placeholder="Acquired Land">

        <select name="acquisition_status" class="form-control mb-2">
            <option value="pending">Pending</option>
            <option value="in_progress">In Progress</option>
            <option value="completed">Completed</option>
            <option value="dispute">Dispute</option>
        </select>

        <input type="number" name="rr_completion_percent" class="form-control mb-2" placeholder="R&R %">

        <button class="btn btn-primary" name="submit">Save</button>

        <a href="view_land.php" class="btn btn-secondary">Back</a>

    </form>

</div>
</div>

</body>
</html>