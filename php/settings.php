<?php
session_start();
require 'dbconnect.php';

// Kontrollo nëse telefoni ekziston në sesion
if (!isset($_SESSION['phone'])) {
    die("Akses i paautorizuar. Ju lutemi kyçuni.");
}

$phone = $_SESSION['phone'];
$success = '';
$error = '';

// Merr të dhënat e përdoruesit nga DB bazuar vetëm në phone
$sql = "SELECT id, name, email, phone FROM users WHERE phone = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $phone);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("Nuk u gjet përdoruesi.");
}

$user = $result->fetch_assoc();

// Përpunimi i formularit POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $newName = trim($_POST['name']);
    $newEmail = trim($_POST['email']);
    $newPhone = trim($_POST['phone']);
    $newPassword = $_POST['password'];
    $confirmPassword = $_POST['confirm_password'];

    if (!empty($newPassword)) {
        if (strlen($newPassword) < 6) {
            $error = "Fjalëkalimi duhet të ketë të paktën 6 karaktere.";
        } elseif ($newPassword !== $confirmPassword) {
            $error = "Fjalëkalimet nuk përputhen.";
        } else {
            $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
            $update = $conn->prepare("UPDATE users SET name = ?, email = ?, phone = ?, password = ? WHERE phone = ?");
            $update->bind_param("sssss", $newName, $newEmail, $newPhone, $hashedPassword, $phone);
        }
    } else {
        $update = $conn->prepare("UPDATE users SET name = ?, email = ?, phone = ? WHERE phone = ?");
        $update->bind_param("ssss", $newName, $newEmail, $newPhone, $phone);
    }

    if (empty($error) && $update->execute()) {
        $success = "Profili u përditësua me sukses ✅";

        // Përditëso sesionin me telefonin e ri (nëse ndryshoi)
        $_SESSION['phone'] = $newPhone;

        // Përditëso të dhënat për shfaqje
        $user['name'] = $newName;
        $user['email'] = $newEmail;
        $user['phone'] = $newPhone;

        // Përditëso variablin phone për query të ardhshëm
        $phone = $newPhone;
    } elseif (empty($error)) {
        $error = "Gabim gjatë përditësimit.";
    }
}
?>

<!DOCTYPE html>
<html lang="sq">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Settings | BookMyService</title>
  <link rel="stylesheet" href="../style.css" />
  <link rel="stylesheet" href="../settings.css">
  <style>
    .message { padding: 10px; margin: 10px 0; border-radius: 5px; }
    .success { background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
    .error { background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
  </style>
</head>
<body>
  <header class="navbar">
    <div class="logo">
      <a href="../user.html"><img src="/images/log.png" alt="BookMyService" /></a>
    </div>
    <nav class="menu">
      <a href="../user.html">Home</a>
      <a href="mybookings.php">My Bookings</a>
      <a href="settings.php">Settings</a>
      <a href="../index.html">Logout</a>
    </nav>
  </header>

  <main class="settings-section">
    <h2>Profile Settings ⚙️</h2>

    <?php if ($success): ?><div class="message success"><?= $success ?></div><?php endif; ?>
    <?php if ($error): ?><div class="message error"><?= $error ?></div><?php endif; ?>

    <form class="settings-form" method="POST" action="settings.php">
      <label>Full Name:</label>
      <input type="text" name="name" value="<?= htmlspecialchars($user['name']) ?>" required />

      <label>Email:</label>
      <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required />

      <label>Phone Number:</label>
      <input type="tel" name="phone" value="<?= htmlspecialchars($user['phone']) ?>" required />

      <label>Password:</label>
      <input type="password" name="password" placeholder="Enter new password (optional)" />

      <label>Confirm Password:</label>
      <input type="password" name="confirm_password" placeholder="Confirm new password" />

      <button type="submit">Save Changes</button>
    </form>
  </main>
</body>
</html>

<?php
$stmt->close();
$conn->close();
?>
