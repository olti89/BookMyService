<?php
session_start();
require 'dbconnect.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'provider') {
    die("Access denied. Please log in as a provider.");
}

$provider_id = $_SESSION['user_id'];

// Cancel offer if cancel button clicked
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cancel_offer_id'])) {
    $cancel_offer_id = $_POST['cancel_offer_id'];

    $cancel_stmt = $conn->prepare("UPDATE offers SET status = 'cancelled' WHERE id = ? AND provider_id = ?");
    $cancel_stmt->bind_param("ii", $cancel_offer_id, $provider_id);
    $cancel_stmt->execute();
    $cancel_stmt->close();
}

$stmt = $conn->prepare("SELECT id, title, description, price, created_at FROM offers WHERE provider_id = ? AND status = 'active' ORDER BY created_at DESC");
$stmt->bind_param("i", $provider_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>My Active Offers</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #f4f6f8;
      padding: 30px;
    }

    h2 {
      color: #333;
      text-align: center;
    }

    ul {
      list-style: none;
      padding: 0;
      max-width: 800px;
      margin: 0 auto;
    }

    li {
      background-color: #fff;
      border: 1px solid #ddd;
      padding: 20px;
      border-radius: 10px;
      margin-bottom: 20px;
      box-shadow: 0 2px 4px rgba(0,0,0,0.05);
    }

    h3 {
      margin-top: 0;
      color: #007BFF;
    }

    p {
      color: #444;
    }

    small {
      display: block;
      margin-top: 10px;
      color: #888;
    }

    form {
      margin-top: 15px;
    }

    button.cancel {
      background-color: #dc3545;
      color: white;
      border: none;
      padding: 10px 15px;
      font-size: 14px;
      border-radius: 6px;
      cursor: pointer;
    }

    button.cancel:hover {
      background-color: #c82333;
    }

    .back-button {
  display: block;
  width: fit-content;
  margin: 0 auto 30px auto;
  padding: 12px 25px;
  background-color: #007BFF;
  color: white;
  text-decoration: none;
  font-size: 16px;
  border-radius: 8px;
  font-weight: bold;
  transition: background-color 0.3s ease;
}

.back-button:hover {
  background-color: #0056b3;
}

  </style>
</head>
<body>

  <h2>My Active Offers</h2>

  <?php if ($result->num_rows > 0): ?>
    <ul>
      <?php while ($offer = $result->fetch_assoc()): ?>
        <li>
          <h3><?= htmlspecialchars($offer['title']) ?></h3>
          <p><?= nl2br(htmlspecialchars($offer['description'])) ?></p>
          <p><strong>Price:</strong> €<?= number_format($offer['price'], 2) ?></p>
          <small><strong>Created:</strong> <?= $offer['created_at'] ?></small>

          <form method="POST" onsubmit="return confirm('Are you sure you want to cancel this offer?');">
            <input type="hidden" name="cancel_offer_id" value="<?= $offer['id'] ?>">
            <button type="submit" class="cancel">Cancel Offer</button>
          </form>
        </li>
      <?php endwhile; ?>
    </ul>
  <?php else: ?>
    <p style="text-align: center;">No active offers found.</p>
  <?php endif; ?>

  <a href="../provideruser.html" class="back-button">⬅ Back to Add a Offer</a>


</body>
</html>

<?php
$stmt->close();
$conn->close();
?>
