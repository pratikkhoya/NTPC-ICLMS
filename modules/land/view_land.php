<?php
session_start();
include __DIR__ . '/../../config/db.php';

if(!isset($_SESSION['user_id'])){
    header("Location: ../../login.php");
    exit();
}

$result = mysqli_query($conn, "SELECT * FROM land_acquisition ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Land Acquisition</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <?php include '../../includes/sidebar.php'; ?>

<div style="margin-left:260px; padding:20px;">

<div class="container mt-4">

    <h3>Land Acquisition Tracker</h3>

    <a href="add_land.php" class="btn btn-success mb-3">Add Record</a>

    <table class="table table-bordered">

        <tr>
            <th>ID</th>
            <th>Mine ID</th>
            <th>Village</th>
            <th>Owner</th>
            <th>Total Land</th>
            <th>Acquired</th>
            <th>Status</th>
            <th>R&R %</th>
            <th>Land Progress</th>
            <th>Actions</th>
        </tr>

        <?php while($row = mysqli_fetch_assoc($result)) { ?>

        <?php
            // LAND PROGRESS CALCULATION
            $percent = 0;

            if($row['total_land'] > 0){
                $percent = ($row['acquired_land'] / $row['total_land']) * 100;
                $percent = round($percent);
            }
        ?>

        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= $row['mine_id'] ?></td>
            <td><?= $row['village_name'] ?></td>
            <td><?= $row['land_owner'] ?></td>
            <td><?= $row['total_land'] ?></td>
            <td><?= $row['acquired_land'] ?></td>
            <td><?= $row['acquisition_status'] ?></td>

            <!-- R&R PROGRESS BAR -->
            <td>
                <div class="progress">
                    <div class="progress-bar bg-success"
                         role="progressbar"
                         style="width: <?= $row['rr_completion_percent'] ?>%">
                        <?= $row['rr_completion_percent'] ?>%
                    </div>
                </div>
            </td>

            <!-- LAND PROGRESS BAR -->
            <td>
                <div class="progress">
                    <div class="progress-bar bg-primary"
                         role="progressbar"
                         style="width: <?= $percent ?>%">
                        <?= $percent ?>%
                    </div>
                </div>
            </td>

            <!-- ACTIONS -->
            <td>
                <a href="edit_land.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                <a href="delete_land.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm">Delete</a>
            </td>
        </tr>

        <?php } ?>

    </table>

</div>
</div>

</body>
</html>