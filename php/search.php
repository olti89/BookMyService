<?php
require 'dbconnect.php';

// Merr termat e kërkimit nga GET
$search = isset($_GET['query']) ? trim($_GET['query']) : '';

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Search Results - BookMyService</title>
    <link rel="stylesheet" href="../stylesearch.css">
</head>
<body>

<header class="navbar">
    <div class="logo">
    </div>
</header>

<section class="services-section" id="results">
    <h2>Search Results for "<?php echo htmlspecialchars($search); ?>"</h2>
    <div class="service-cards">

    <?php
    if ($search) {
        // Kërko në databazë (emri tabelës mund të jetë 'services' 
        $stmt = $conn->prepare("SELECT * FROM services WHERE title LIKE ? OR description LIKE ?");
        $like = "%$search%";
        $stmt->bind_param("ss", $like, $like);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo '<div class="card">';
                echo '<img src="' . htmlspecialchars($row['image']) . '" alt="Service Image">';
                echo '<h3>' . htmlspecialchars($row['title']) . '</h3>';
                echo '<p>' . htmlspecialchars($row['description']) . '</p>';
                echo '<a href="../bookinguser.html" class="btn">Book Now</a>';
                echo '</div>';
            }
        } else {
            echo '<p>No results found for your search.</p>';
        }
    } else {
        echo '<p>Please enter a search term.</p>';
    }
    ?>

    </div>
</section>

</body>
</html>
