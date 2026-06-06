<?php
session_start();
include '../../config/db.php';

if(!isset($_SESSION['user_id'])){
    header("Location: ../../login.php");
    exit();
}

$result = mysqli_query($conn, "SELECT * FROM environmental_clearances ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Environmental Clearances</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<?php include '../../includes/sidebar.php'; ?>

<div style="margin-left:260px; padding:20px;">

    <h3>Environmental Clearance Module</h3>

    <a href="add_environment.php" class="btn btn-success mb-3">Add Clearance</a>

    <table class="table table-bordered">

        <tr>
            <th>ID</th>
            <th>Mine ID</th>
            <th>Type</th>
            <th>Status</th>
            <th>Authority</th>
            <th>Submission</th>
            <th>Approval</th>
            <th>Remarks</th>
            <th>Actions</th>
        </tr>

        <?php while($row = mysqli_fetch_assoc($result)) { ?>

        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= $row['mine_id'] ?></td>
            <td><?= $row['clearance_type'] ?></td>

            <td>
                <?php
                if($row['status'] == 'approved'){
                    echo "<span class='badge bg-success'>Approved</span>";
                } elseif($row['status'] == 'rejected'){
                    echo "<span class='badge bg-danger'>Rejected</span>";
                } else {
                    echo "<span class='badge bg-warning'>Pending</span>";
                }
                ?>
            </td>

            <td><?= $row['approval_authority'] ?></td>
            <td><?= $row['submission_date'] ?></td>
            <td><?= $row['approval_date'] ?></td>
            <td><?= $row['remarks'] ?></td>

            <td>
                <a href="edit_environment.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                <a href="delete_environment.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm">Delete</a>
            </td>
        </tr>

        <?php } ?>

    </table>

</div>

</body>
</html>