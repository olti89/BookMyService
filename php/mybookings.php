<?php
session_start();
require 'dbconnect.php';

if (!isset($_SESSION['phone'])) {
    die("Akses i paautorizuar. Ju lutemi kyçuni.");
}

$userPhone = $_SESSION['phone'];
$bookingCanceled = false;

// Handle booking cancellation
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cancel_booking_id'])) {
    $cancelId = $_POST['cancel_booking_id'];

    $deleteSql = "DELETE FROM bookings WHERE id = ? AND phone = ?";
    $deleteStmt = $conn->prepare($deleteSql);
    $deleteStmt->bind_param("is", $cancelId, $userPhone);
    $deleteStmt->execute();
    $deleteStmt->close();

    $bookingCanceled = true;
}

// Fetch bookings
$sql = "SELECT id, name, phone, category, provider, preferred_date, preferred_time, details 
        FROM bookings 
        WHERE phone = ? 
        ORDER BY preferred_date DESC, preferred_time DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $userPhone);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="sq">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>My Bookings | BookMyService</title>
  <link rel="stylesheet" href="../style.css" />
  <link rel="stylesheet" href="../mybookings.css" />
  <style>
    .success-message {
      background-color: #d4edda;
      color: #155724;
      padding: 10px;
      margin: 15px;
      border: 1px solid #c3e6cb;
      border-radius: 5px;
    }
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

  <main class="bookings-section">
    <h2>My Bookings 📗</h2>

    <?php if ($bookingCanceled): ?>
      <div class="success-message">
        Rezervimi u anulua me sukses ✅
      </div>
    <?php endif; ?>

    <div class="booking-list">
      <?php if ($result->num_rows > 0): ?>
        <?php while ($row = $result->fetch_assoc()): ?>
          <div class="booking-card">
            <h3><?= htmlspecialchars($row['category']) ?> - <?= htmlspecialchars($row['provider']) ?></h3>
            <p><strong>Name:</strong> <?= htmlspecialchars($row['name']) ?></p>
            <p><strong>Phone:</strong> <?= htmlspecialchars($row['phone']) ?></p>
            <p><strong>Date:</strong> <?= htmlspecialchars($row['preferred_date']) ?></p>
            <p><strong>Time:</strong> <?= htmlspecialchars($row['preferred_time']) ?></p>
            <p><strong>Details:</strong> <?= nl2br(htmlspecialchars($row['details'])) ?></p>

            <form method="POST" onsubmit="return confirm('A jeni i sigurt që doni të anuloni këtë rezervim?');">
              <input type="hidden" name="cancel_booking_id" value="<?= $row['id'] ?>">
              <button type="submit">Cancel Booking</button>
            </form>
          </div>
        <?php endwhile; ?>
      <?php else: ?>
        <p>You have no bookings yet.</p>
      <?php endif; ?>
    </div>
  </main>
</body>
</html>

<?php
$stmt->close();
$conn->close();
?>
