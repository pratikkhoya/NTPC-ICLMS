<?php
session_start();
include __DIR__ . '/../../config/db.php';

if(!isset($_SESSION['user_id'])){
    header("Location: ../../login.php");
    exit();
}

if(isset($_GET['id'])){

    $id = $_GET['id'];

    mysqli_query($conn, "DELETE FROM production_logs WHERE id='$id'");
}

header("Location: view_production.php");
exit();
?>