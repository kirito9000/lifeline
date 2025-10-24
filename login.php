<?php
// login.php
header('Content-Type: text/plain; charset=utf-8');
session_start();

// DB config — palitan ayon sa setup mo
$host = "localhost";
$user = "root";
$pass = "";
$db   = "lifeline";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    echo "connection_error";
    exit;
}

$username = isset($_POST['username']) ? trim($_POST['username']) : '';
$password = isset($_POST['password']) ? trim($_POST['password']) : '';

if (!$username || !$password) {
    echo "incomplete_fields";
    $conn->close();
    exit;
}

// Find user
$stmt = $conn->prepare("SELECT id, fullname, username, password, role FROM users WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

if (!$result || $result->num_rows === 0) {
    echo "invalid_credentials";
    $stmt->close();
    $conn->close();
    exit;
}

$user = $result->fetch_assoc();
$stmt->close();

// Verify password
if (!password_verify($password, $user['password'])) {
    echo "invalid_credentials";
    $conn->close();
    exit;
}

// Successful login: set session vars
$_SESSION['user_id'] = $user['id'];
$_SESSION['username'] = $user['username'];
$_SESSION['fullname'] = $user['fullname'];
// optional: role (admin/user)
$_SESSION['role'] = isset($user['role']) ? $user['role'] : 'user';

// Return success for AJAX
echo "success";
$conn->close();
exit;
?>
