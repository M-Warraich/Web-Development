<?php
// Database connection for RX Supermarket.
$servername = "localhost";
$db_username = "root";
$db_password = "";
$database = "rx_supermarket";

$conn = mysqli_connect($servername, $db_username, $db_password, $database);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
mysqli_set_charset($conn, "utf8mb4");
