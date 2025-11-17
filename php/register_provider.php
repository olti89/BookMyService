<?php
session_start();
require 'dbconnect.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Kontroll për mungesë të ndonjë fushe
    $required_fields = ['full_name', 'email', 'phone', 'company_name', 'description', 'birthday', 'gender', 'password', 'confirm_password'];
    foreach ($required_fields as $field) {
        if (empty($_POST[$field])) {
            echo "Fusha '$field' është e detyrueshme.";
            exit();
        }
    }

    // Merr të dhënat në mënyrë të sigurt
    $full_name     = trim($_POST['full_name']);
    $email         = trim($_POST['email']);
    $phone         = trim($_POST['phone']);
    $company_name  = trim($_POST['company_name']);
    $description   = trim($_POST['description']);
    $birthday      = $_POST['birthday'];
    $gender        = $_POST['gender'];
    $password      = $_POST['password'];
    $confirm       = $_POST['confirm_password'];

    // Kontroll nëse fjalëkalimet përputhen
    if ($password !== $confirm) {
        echo "Fjalëkalimet nuk përputhen.";
        exit();
    }

    // Kontroll nëse emaili ekziston
    $check = $conn->prepare("SELECT id FROM providers WHERE email = ?");
    $check->bind_param("s", $email);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        echo "Ky email është i regjistruar më parë.";
        $check->close();
        $conn->close();
        exit();
    }
    $check->close();

    // Enkripto fjalëkalimin
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Fut të dhënat në databazë
    $stmt = $conn->prepare("INSERT INTO providers (full_name, email, phone, company_name, description, password, birthday, gender) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    if (!$stmt) {
        echo "Gabim në përgatitjen e query-t: " . $conn->error;
        exit();
    }

    $stmt->bind_param("ssssssss", $full_name, $email, $phone, $company_name, $description, $hashed_password, $birthday, $gender);

    if ($stmt->execute()) {
        // Ruaj në sesion të dhënat kryesore
        $_SESSION['provider_id']    = $stmt->insert_id;
        $_SESSION['provider_name']  = $full_name;
        $_SESSION['provider_email'] = $email;

        // Redirekto
        header("Location: ../provideruser.html");
        exit();
    } else {
        echo "Gabim gjatë regjistrimit: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
} else {
    echo "Ky skript duhet të aksesohet përmes POST.";
}
?>
