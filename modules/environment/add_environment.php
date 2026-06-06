<?php
session_start();
include '../../config/db.php';

if(!isset($_SESSION['user_id'])){
    header("Location: ../../login.php");
    exit();
}

// INSERT LOGIC
if(isset($_POST['submit'])){

    $mine_id = $_POST['mine_id'];
    $clearance_type = $_POST['clearance_type'];
    $status = $_POST['status'];
    $approval_authority = $_POST['approval_authority'];
    $submission_date = $_POST['submission_date'];
    $approval_date = $_POST['approval_date'];
    $remarks = $_POST['remarks'];

    $query = "INSERT INTO environmental_clearances 
    (mine_id, clearance_type, status, approval_authority, submission_date, approval_date, remarks)
    VALUES 
    ('$mine_id', '$clearance_type', '$status', '$approval_authority', '$submission_date', '$approval_date', '$remarks')";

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
    <title>Add Environmental Clearance</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<?php include '../../includes/sidebar.php'; ?>

<div style="margin-left:260px; padding:20px;">

    <h3>Add Environmental Clearance</h3>

    <form method="POST">

        <!-- CHANGED: Mine ID dropdown -->
        <div class="mb-3">
            <label>Select Mine</label>
            <select name="mine_id" class="form-control" required>
                <option value="">-- Select Mine --</option>

                <?php
                $result = mysqli_query($conn, "SELECT id, mine_name FROM mines");

                while($row = mysqli_fetch_assoc($result)){
                    echo "<option value='".$row['id']."'>".$row['mine_name']."</option>";
                }
                ?>

            </select>
        </div>

        <div class="mb-3">
            <label>Clearance Type</label>
            <select name="clearance_type" class="form-control" required>
                <option value="Forest Clearance">Forest Clearance</option>
                <option value="Environmental Clearance">Environmental Clearance</option>
                <option value="Pollution Clearance">Pollution Clearance</option>
                <option value="Mining Permission">Mining Permission</option>
            </select>
        </div>

        <div class="mb-3">
            <label>Status</label>
            <select name="status" class="form-control">
                <option value="pending">Pending</option>
                <option value="approved">Approved</option>
                <option value="rejected">Rejected</option>
            </select>
        </div>

        <div class="mb-3">
            <label>Approval Authority</label>
            <input type="text" name="approval_authority" class="form-control">
        </div>

        <div class="mb-3">
            <label>Submission Date</label>
            <input type="date" name="submission_date" class="form-control">
        </div>

        <div class="mb-3">
            <label>Approval Date</label>
            <input type="date" name="approval_date" class="form-control">
        </div>

        <div class="mb-3">
            <label>Remarks</label>
            <textarea name="remarks" class="form-control"></textarea>
        </div>

        <button type="submit" name="submit" class="btn btn-success">
            Save Clearance
        </button>

    </form>

</div>

</body>
</html>