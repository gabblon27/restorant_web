<?php
// Update these settings if your XAMPP MySQL username or password is different.
$host = "localhost";
$user = "root";
$password = "";
$database = "restaurant_db";

$conn = new mysqli($host, $user, $password, $database);
if ($conn->connect_error) {
    die("Database connection failed. Please check includes/db_connect.php and make sure MySQL is running.");
}
$conn->set_charset("utf8mb4");
?>