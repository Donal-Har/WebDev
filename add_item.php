<?php
// add_item.php - Add menu item (admin only)
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit();
}
include 'db_connection.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $conn->real_escape_string($_POST['name']);
    $desc = $conn->real_escape_string($_POST['description']);
    $price = (float)$_POST['price'];
    $cat = $conn->real_escape_string($_POST['category']);
    $sql = "INSERT INTO menu_items (name, description, price, category) VALUES ('$name', '$desc', $price, '$cat')";
    if ($conn->query($sql)) {
        header('Location: menu.html');
        exit();
    } else {
        $error = 'Error adding item: ' . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Menu Item</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
<?php include 'header.php'; ?>
<main>
    <section class="menu-crud">
        <h1>Add Menu Item</h1>
        <?php if($error): ?><p class="error"><?php echo $error; ?></p><?php endif; ?>
        <form method="POST">
            <label>Name: <input type="text" name="name" required></label>
            <label>Description: <input type="text" name="description" required></label>
            <label>Price: <input type="number" step="0.01" name="price" required></label>
            <label>Category: <input type="text" name="category" required></label>
            <button type="submit">Add Item</button>
        </form>
    </section>
</main>
<?php include 'footer.php'; ?>
</body>
</html>
