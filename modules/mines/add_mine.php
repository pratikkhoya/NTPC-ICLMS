<?php
session_start();
include __DIR__ . '/../../config/db.php';

if(!isset($_SESSION['user_id'])){
    header("Location: ../../login.php");
    exit();
}

if(isset($_POST['submit'])){

    $name = $_POST['mine_name'];
    $state = $_POST['state'];
    $district = $_POST['district'];
    $target = $_POST['production_target'];
    $current_output = $_POST['current_output'];

    $sql = "INSERT INTO mines (mine_name, state, district, production_target, current_output)
            VALUES ('$name', '$state', '$district', '$target', '$current_output')";

    mysqli_query($conn, $sql);

    header("Location: view_mines.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Mine</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <?php include '../../includes/sidebar.php'; ?>

<div style="margin-left:260px; padding:20px;">

<div class="container mt-5">

    <h3>Add New Mine</h3>

    <form method="POST">

        <input type="text" name="mine_name" class="form-control mb-2" placeholder="Mine Name" required>

        <input type="text" name="state" class="form-control mb-2" placeholder="State">

        <input type="text" name="district" class="form-control mb-2" placeholder="District">

        <input type="number" name="production_target" class="form-control mb-2" placeholder="Production Target">

        <input type="number" name="current_output" class="form-control mb-2" placeholder="Current Output">

        <button class="btn btn-primary" name="submit">Save</button>

        <a href="view_mines.php" class="btn btn-secondary">Back</a>

    </form>

</div>
</div>

</body>
</html>