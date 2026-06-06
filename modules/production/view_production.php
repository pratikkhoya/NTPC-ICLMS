<?php
session_start();
include __DIR__ . '/../../config/db.php';

if(!isset($_SESSION['user_id'])){
    header("Location: ../../login.php");
    exit();
}

/* =========================
   FETCH DATA WITH JOIN
========================= */
$query = "
SELECT 
    p.*,
    m.mine_name
FROM production_logs p
JOIN mines m ON p.mine_id = m.id
ORDER BY p.production_date DESC
";

$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Production</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<?php include '../../includes/sidebar.php'; ?>

<div style="margin-left:260px; padding:20px;">

<div class="container mt-4">

    <h3>Production Logs</h3>

    <a href="add_production.php" class="btn btn-success mb-3">Add Record</a>

    <table class="table table-bordered">

        <tr>
            <th>ID</th>
            <th>Mine</th>
            <th>Date</th>
            <th>Target</th>
            <th>Actual</th>
            <th>Efficiency %</th>
            <th>Fuel Efficiency</th>
            <th>Delay Reason</th>
        </tr>

        <?php while($row = mysqli_fetch_assoc($result)) { 

            // calculate efficiency safely
            $target = $row['target_output'];
            $actual = $row['actual_output'];

            $efficiency = 0;
            if($target > 0){
                $efficiency = round(($actual / $target) * 100, 2);
            }
        ?>

        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= $row['mine_name'] ?></td>
            <td><?= $row['production_date'] ?></td>
            <td><?= $row['target_output'] ?></td>
            <td><?= $row['actual_output'] ?></td>

            <td><?= $efficiency ?>%</td>

            <td><?= $row['fuel_efficiency'] ?></td>
<td>
    <?php if(!empty($row['delay_reason'])) { ?>
        <?= $row['delay_reason'] ?>
    <?php } else { ?>
        No Delay
    <?php } ?>
</td>

<td>
    <a href="edit_production.php?id=<?= $row['id'] ?>"
       class="btn btn-warning btn-sm">
        Edit
    </a>

    <a href="delete_production.php?id=<?= $row['id'] ?>"
       class="btn btn-danger btn-sm"
       onclick="return confirm('Delete this production record?')">
        Delete
    </a>
</td>
        </tr>

        <?php } ?>

    </table>

</div>
</div>

</body>
</html>