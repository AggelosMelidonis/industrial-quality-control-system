<?php
$host = "localhost";
$user = "root";
$password = "";
$database = "quality_control";

$conn = new mysqli($host, $user, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>