
<?php
session_start();
include __DIR__ . '/../../config/db.php';

if(!isset($_SESSION['user_id'])){
    header("Location: ../../login.php");
    exit();
}

$result = mysqli_query($conn, "SELECT * FROM contractors ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Contractors</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<?php include '../../includes/sidebar.php'; ?>

<div style="margin-left:260px; padding:20px;">

<div class="container mt-4">

    <h3>Contractor Management</h3>

    <a href="add_contractor.php" class="btn btn-success mb-3">
        Add Contractor
    </a>

    <table class="table table-bordered">

        <tr>
            <th>ID</th>
            <th>Contractor</th>
            <th>Assigned Mine</th>
            <th>Contract Start</th>
            <th>Contract End</th>
            <th>Progress</th>
            <th>Penalties</th>
            <th>Equipment</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>

        <?php while($row = mysqli_fetch_assoc($result)) { ?>

        <tr>

            <td><?= $row['id'] ?></td>

            <td><?= $row['contractor_name'] ?></td>

            <td><?= $row['assigned_mine'] ?></td>

            <td><?= $row['contract_start'] ?></td>

            <td><?= $row['contract_end'] ?></td>

            <!-- PROGRESS BAR -->
            <td style="min-width:150px;">
                <div class="progress">
                    <div class="progress-bar bg-primary"
                         role="progressbar"
                         style="width: <?= $row['progress_percent'] ?>%">
                        <?= $row['progress_percent'] ?>%
                    </div>
                </div>
            </td>

            <td><?= $row['penalties'] ?></td>

            <td><?= $row['equipment_count'] ?></td>

            <!-- STATUS BADGE -->
            <td>

                <?php
                if($row['status'] == 'Active'){
                    echo '<span class="badge bg-success">Active</span>';
                }
                elseif($row['status'] == 'Completed'){
                    echo '<span class="badge bg-primary">Completed</span>';
                }
                elseif($row['status'] == 'On Hold'){
                    echo '<span class="badge bg-warning text-dark">On Hold</span>';
                }
                else{
                    echo '<span class="badge bg-danger">Terminated</span>';
                }
                ?>

            </td>

            <!-- ACTIONS -->
            <td>

                <a href="edit_contractor.php?id=<?= $row['id'] ?>"
                   class="btn btn-warning btn-sm">
                    Edit
                </a>

                <a href="delete_contractor.php?id=<?= $row['id'] ?>"
                   class="btn btn-danger btn-sm"
                   onclick="return confirm('Delete this contractor?')">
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
```
