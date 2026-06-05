<?php
// database settings
$host = "localhost";
$username = "root";
$password = "";
$database = "school_system";

// connect to database
$conn = mysqli_connect($host, $username, $password, $database);

// check connection
if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

// set character set
mysqli_set_charset($conn, "utf8mb4");
?>