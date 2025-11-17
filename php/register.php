<?php
session_start();
require 'dbconnect.php';

// Get POST data, sanitize if needed
$name = trim($_POST['name']);
$email = trim($_POST['email']);
$phone = trim($_POST['phone']);
$password = $_POST['password'];
$confirm_password = $_POST['confirm_password'];

// Basic validation
if (empty($name) || empty($email) || empty($phone) || empty($password) || empty($confirm_password)) {
    echo "Please fill in all fields.";
    exit();
}

if ($password !== $confirm_password) {
    echo "Passwords do not match.";
    exit();
}

// Hash the password securely
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// Check if email already exists
$check = $conn->prepare("SELECT id FROM users WHERE email = ?");
$check->bind_param("s", $email);
$check->execute();
$check->store_result();

if ($check->num_rows > 0) {
    echo "Ky email është tashmë i regjistruar. Ju lutem përdorni një tjetër.";
    $check->close();
    $conn->close();
    exit();
}
$check->close();

// Insert new user (default role 'user')
$stmt = $conn->prepare("INSERT INTO users (name, email, phone, password, role) VALUES (?, ?, ?, ?, 'user')");
$stmt->bind_param("ssss", $name, $email, $phone, $hashed_password);

if ($stmt->execute()) {
    // Set session variables
    $_SESSION['user_id'] = $stmt->insert_id;
    $_SESSION['user_name'] = $name;
    $_SESSION['user_email'] = $email;

    // Redirect to user dashboard or homepage
    header("Location: ../user.html");
    exit();
} else {
    echo "Gabim: " . $stmt->error;
}

$conn->close();
?>
