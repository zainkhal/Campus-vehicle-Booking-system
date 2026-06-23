<?php
$servername = "localhost";
$username   = "root";
$password   = "";
$dbname     = "campus_vehicle_booking"; // your database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set charset (optional but recommended)
$conn->set_charset("utf8");

?>
