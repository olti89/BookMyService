<?php
session_start();
require 'dbconnect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        echo "Ju lutemi plotësoni të gjitha fushat.";
        exit();
    }

    function tryLogin($conn, $table, $idField, $nameField, $email, $password) {
        $stmt = $conn->prepare("SELECT $idField, $nameField, email, phone, password FROM $table WHERE email = ?");
        if (!$stmt) {
            die("Prepare failed: " . $conn->error);
        }
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows === 1) {
            $stmt->bind_result($id, $name, $emailFromDb, $phone, $hashedPassword);
            $stmt->fetch();

            if (password_verify($password, $hashedPassword)) {
                // Vendos sesionin me email dhe telefon nga DB
                $_SESSION['user_id'] = $id;
                $_SESSION['user_name'] = $name;
                $_SESSION['user_email'] = $emailFromDb;
                $_SESSION['phone'] = $phone;  // **Kjo është ndryshimi kryesor**
                $_SESSION['role'] = ($table === "users") ? "user" : "provider";
                return true;
            }
        }

        $stmt->close();
        return false;
    }

    if (tryLogin($conn, "users", "id", "name", $email, $password)) {
        header("Location: ../user.html");
        exit();
    }

    if (tryLogin($conn, "providers", "id", "full_name", $email, $password)) {
        header("Location: ../provideruser.html");
        exit();
    }

    echo "Email ose fjalëkalim i pasaktë.";
    $conn->close();
} else {
    echo "Kërkesë e pavlefshme.";
}
?>
