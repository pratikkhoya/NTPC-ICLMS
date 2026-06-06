<?php

$host = "sql313.infinityfree.com";
$user = "if0_42117201";
$password = "ntpc12345";
$database = "if0_42117201_terradb";

$conn = mysqli_connect($host, $user, $password, $database);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

?>