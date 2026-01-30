<?php
$servername = "localhost";
$username = "root";
$password = ""; // default XAMPP password
$dbname = "amazon_db"; // THIS must match your database name in phpMyAdmin exactly

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
