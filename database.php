<?php
$servername = "localhost";
$username = "root";      // default XAMPP username
$password = "";          // default XAMPP password is empty
$dbname = "lifeline_db"; // database name — you can change it

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}
?>
