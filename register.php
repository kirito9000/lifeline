<?php
// Database connection
$host = "localhost";
$user = "root";
$pass = ""; // palitan kung meron kang password
$db   = "lifeline"; // pangalan ng database mo

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("connection_error");
}

// Get POST data
$fullname = trim($_POST['fullname']);
$username = trim($_POST['username']);
$password = trim($_POST['password']);

if (!$fullname || !$username || !$password) {
    echo "incomplete_fields";
    exit;
}

// Check if username already exists
$stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    echo "username_taken";
    exit;
}

// Insert new user
$hashedPassword = password_hash($password, PASSWORD_DEFAULT); // mas safe
$stmt = $conn->prepare("INSERT INTO users (fullname, username, password) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $fullname, $username, $hashedPassword);

if ($stmt->execute()) {
    echo "success"; // ✅ dito lalabas sa JS alert
} else {
    echo "db_error";
}

$stmt->close();
$conn->close();
?>
