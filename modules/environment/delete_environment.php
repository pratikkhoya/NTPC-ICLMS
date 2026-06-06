<?php
session_start();
include '../../config/db.php';

if(!isset($_SESSION['user_id'])){
    header("Location: ../../login.php");
    exit();
}

// GET ID
$id = $_GET['id'];

// DELETE QUERY
$query = "DELETE FROM environmental_clearances WHERE id = '$id'";

if(mysqli_query($conn, $query)){
    header("Location: view_environment.php");
    exit();
} else {
    echo "Error deleting record: " . mysqli_error($conn);
}
?>