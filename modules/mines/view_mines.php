<?php
session_start();
include __DIR__ . '/../../config/db.php';

if(!isset($_SESSION['user_id'])){
    header("Location: ../../login.php");
    exit();
}

$result = mysqli_query($conn, "SELECT * FROM mines ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Mines</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <?php include '../../includes/sidebar.php'; ?>

<div style="margin-left:260px; padding:20px;">

<div class="container mt-5">

    <h3>Mines List</h3>

    <a href="add_mine.php" class="btn btn-success mb-3">Add Mine</a>

    <table class="table table-bordered">

        <tr>
            <th>ID</th>
            <th>Mine Name</th>
            <th>State</th>
            <th>District</th>
            <th>Target</th>
            <th>Action</th>
        </tr>

        <?php while($row = mysqli_fetch_assoc($result)) { ?>

        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= $row['mine_name'] ?></td>
            <td><?= $row['state'] ?></td>
            <td><?= $row['district'] ?></td>
            <td><?= $row['production_target'] ?></td>

            <td>
               <a href="edit_mine.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                <a href="delete_mine.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm">Delete</a>
            </td>
        </tr>

        <?php } ?>

    </table>

</div>
</div>

</body>
</html>