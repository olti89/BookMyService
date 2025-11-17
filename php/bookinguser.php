<?php
session_start(); // SHTO KËTË LART

require 'dbconnect.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Merr të dhënat nga POST me sanitizim
    $name = htmlspecialchars(strip_tags($_POST["name"] ?? ''));
    $phone = htmlspecialchars(strip_tags($_POST["phone"] ?? ''));
    $category = htmlspecialchars(strip_tags($_POST["category"] ?? ''));
    $provider = htmlspecialchars(strip_tags($_POST["provider"] ?? ''));
    $date = htmlspecialchars(strip_tags($_POST["date"] ?? ''));
    $time = htmlspecialchars(strip_tags($_POST["time"] ?? ''));
    $details = htmlspecialchars(strip_tags($_POST["details"] ?? ''));

    // VALIDIMI
    if (empty($name) || empty($phone) || empty($category) || empty($provider) || empty($date) || empty($time) || empty($details)) {
        die("Gabim: Të gjitha fushat janë të detyrueshme.");
    }

    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
        die("Gabim: Formati i datës nuk është i vlefshëm (YYYY-MM-DD).");
    }

    // Përgatit dhe ekzekuton insert-in
    $stmt = $conn->prepare("INSERT INTO bookings (name, phone, category, provider, preferred_date, preferred_time, details) VALUES (?, ?, ?, ?, ?, ?, ?)");
    if (!$stmt) {
        die("Gabim në përgatitjen e deklaratës: " . $conn->error);
    }

    $stmt->bind_param("sssssss", $name, $phone, $category, $provider, $date, $time, $details);

    if ($stmt->execute()) {
        $_SESSION['phone'] = $phone; // RUAN PËRDORUESIN NË SESSION
        echo "<script>alert('Rezervimi u regjistrua me sukses!'); window.location.href='mybookings.php';</script>";
    } else {
        echo "Gabim gjatë ruajtjes: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
} else {
    echo "Kërkesë jo e vlefshme.";
}
?>
