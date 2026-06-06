<?php
session_start();
include __DIR__ . '/../../config/db.php';

if(!isset($_SESSION['user_id'])){
    header("Location: ../../login.php");
    exit();
}

// Get ID from URL
$id = $_GET['id'];

// Fetch existing data
$result = mysqli_query($conn, "SELECT * FROM mines WHERE id=$id");
$mine = mysqli_fetch_assoc($result);

// Update logic
if(isset($_POST['update'])){

    $name = $_POST['mine_name'];
    $state = $_POST['state'];
    $district = $_POST['district'];
    $target = $_POST['production_target'];

    $sql = "UPDATE mines SET 
            mine_name='$name',
            state='$state',
            district='$district',
            production_target='$target'
            WHERE id=$id";

    mysqli_query($conn, $sql);

    header("Location: view_mines.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Mine</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <?php include '../../includes/sidebar.php'; ?>

<div style="margin-left:260px; padding:20px;">

<div class="container mt-5">

    <h3>Edit Mine</h3>

    <form method="POST">

        <input type="text" name="mine_name"
               value="<?= $mine['mine_name'] ?>"
               class="form-control mb-2" required>

        <input type="text" name="state"
               value="<?= $mine['state'] ?>"
               class="form-control mb-2">

        <input type="text" name="district"
               value="<?= $mine['district'] ?>"
               class="form-control mb-2">

        <input type="number" name="production_target"
               value="<?= $mine['production_target'] ?>"
               class="form-control mb-2">

        <button class="btn btn-primary" name="update">Update Mine</button>

        <a href="view_mines.php" class="btn btn-secondary">Back</a>

    </form>

</div>
</div>

</body>
</html>