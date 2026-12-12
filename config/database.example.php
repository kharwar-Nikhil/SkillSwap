<?php

// Database Configuration
// Rename this file to database.php
// Update credentials according to your local setup

$host = "localhost";
$username = "root";
$password = "";
$database = "skillswap";

$conn = mysqli_connect(
    $host,
    $username,
    $password,
    $database
);

if (!$conn) {
    die("Database connection failed.");
}

?>