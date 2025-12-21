<?php

$host = "sql213.infinityfree.com";
$user = "if0_40714721";
$password = "osTUD8vTgVM";
$dbname = "if0_40714721_hospital_db";

$conn = mysqli_connect($host, $user, $password, $dbname);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
