<?php
$servername = "localhost";
$username = "root"; // default username for XAMPP
$password = "";     // leave blank unless you set one in phpMyAdmin
$dbname = "lifeline_db"; // name of your database

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}
?>
