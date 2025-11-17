<?php
session_start();
require 'dbconnect.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'provider') {
    die("Access denied. Please log in as a provider.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $provider_id = $_SESSION['user_id'];  // provider's id from session
    $title = $_POST['title'] ?? '';
    $description = $_POST['description'] ?? '';
    $price = $_POST['price'] ?? 0;

    // Basic validation
    if (empty($title) || !is_numeric($price)) {
        echo "Please fill in all required fields correctly.";
        exit();
    }

    $stmt = $conn->prepare("INSERT INTO offers (provider_id, title, description, price) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("issd", $provider_id, $title, $description, $price);

    if ($stmt->execute()) {
        echo "Offer added successfully! <a href='activeoffers.php'>View My Active Offers</a>";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
} else {
    echo "Invalid request method.";
}
?>
