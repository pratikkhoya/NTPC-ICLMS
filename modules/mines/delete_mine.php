<?php
session_start();
include __DIR__ . '/../../config/db.php';

if(!isset($_SESSION['user_id'])){
    header("Location: ../../login.php");
    exit();
}

$id = $_GET['id'];

// Delete related records first
mysqli_query($conn, "DELETE FROM land_acquisition WHERE mine_id='$id'");
mysqli_query($conn, "DELETE FROM environmental_clearances WHERE mine_id='$id'");
mysqli_query($conn, "DELETE FROM production_logs WHERE mine_id='$id'");

// Delete mine
mysqli_query($conn, "DELETE FROM mines WHERE id='$id'");

header("Location: view_mines.php");
exit();
?>