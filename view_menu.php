<?php
// view_menu.php - Display menu items (used by menu.html)
session_start();
include 'db_connection.php';
$result = $conn->query("SELECT * FROM menu_items");
if ($result->num_rows > 0) {
    echo "<div class='menu-list'>";
    while($row = $result->fetch_assoc()) {
        echo "<div class='menu-item'>";
        echo "<h2>" . htmlspecialchars($row['name']) . "</h2>";
        echo "<p>" . htmlspecialchars($row['description']) . "</p>";
        echo "<span class='price'>€" . htmlspecialchars($row['price']) . "</span>";
        echo "<span class='category'>" . htmlspecialchars($row['category']) . "</span>";
        if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {
            echo "<br><a href='edit_item.php?id=" . $row['id'] . "' class='btn'>Edit</a> ";
            echo "<a href='delete_item.php?id=" . $row['id'] . "' class='btn' onclick=\"return confirm('Delete this item?')\">Delete</a>";
        }
        echo "</div>";
    }
    echo "</div>";
} else {
    echo "<p>No menu items available.</p>";
}
?>