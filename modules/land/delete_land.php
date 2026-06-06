<?php
session_start();
include __DIR__ . '/../../config/db.php';

if(!isset($_SESSION['user_id'])){
    header("Location: ../../login.php");
    exit();
}

$id = $_GET['id'];

mysqli_query($conn, "DELETE FROM land_acquisition WHERE id=$id");

header("Location: view_land.php");
exit();
?>