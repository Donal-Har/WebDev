<?php
include 'db.php';
session_start();


// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
// Handle reservation form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION['username'])) {
    $name = $conn->real_escape_string($_POST['name']);
    $date = $conn->real_escape_string($_POST['date']);
    $time = $conn->real_escape_string($_POST['time']);
    $guests = (int)$_POST['guests'];
    $user_id = $_SESSION['user_id'];
    $sql = "INSERT INTO reservations (user_id, name, date, time, guests) VALUES ($user_id, '$name', '$date', '$time', $guests)";
    if ($conn->query($sql)) {
        echo "<p class='success'>Reservation made successfully!</p>";
    } else {
        echo "<p class='error'>Error: " . $conn->error . "</p>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reservations</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <header>
        <nav class="navbar">
            <a href="index.html">Home</a>
            <a href="about.html">About</a>
            <a href="menu.html">Menu</a>
            <a href="reservations.php">Reservations</a>
            <a href="contact.html">Contact</a>
        </nav>
    </header>
    <main>
        <section class="reservation">
            <h1>Reservations</h1>
            <?php if(isset($_SESSION['username'])): ?>
            <form method="POST" class="reservation-form">
                <label>Name: <input type="text" name="name" required></label>
                <label>Date: <input type="date" name="date" required></label>
                <label>Time: <input type="time" name="time" required></label>
                <label>Guests: <input type="number" name="guests" min="1" max="12" required></label>
                <button type="submit">Reserve</button>
            </form>
            <?php else: ?>
            <p>Please <a href="login.php">login</a> to make a reservation.</p>
            <?php endif; ?>
            <h2>Your Reservations</h2>
            <?php
            if(isset($_SESSION['user_id'])) {
                $user_id = $_SESSION['user_id'];
                $result = $conn->query("SELECT * FROM reservations WHERE user_id=$user_id");
                if ($result && $result->num_rows > 0) {
                    echo "<ul class='reservation-list'>";
                    while($row = $result->fetch_assoc()) {
                        echo "<li>" . htmlspecialchars($row['date']) . " at " . htmlspecialchars($row['time']) . " for " . htmlspecialchars($row['guests']) . " guests - Status: " . htmlspecialchars($row['status']) . "</li>";
                    }
                    echo "</ul>";
                } else {
                    echo "<p>No reservations found.</p>";
                }
            }
            $conn->close();
            ?>
        </section>
    </main>
    <footer>
        <p>&copy; 2025 The Ivy Restaurant. All Rights Reserved.</p>
    </footer>
</body>
</html>
