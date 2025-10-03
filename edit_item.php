<?php
// edit_item.php - Edit menu item (admin only)
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit();
}
include 'db_connection.php';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $conn->real_escape_string($_POST['name']);
    $desc = $conn->real_escape_string($_POST['description']);
    $price = (float)$_POST['price'];
    $cat = $conn->real_escape_string($_POST['category']);
    $sql = "UPDATE menu_items SET name='$name', description='$desc', price=$price, category='$cat' WHERE id=$id";
    if ($conn->query($sql)) {
        header('Location: menu.html');
        exit();
    } else {
        $error = 'Error updating item: ' . $conn->error;
    }
}
$item = $conn->query("SELECT * FROM menu_items WHERE id=$id")->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Menu Item</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
<?php include 'header.php'; ?>
<main>
    <section class="menu-crud">
        <h1>Edit Menu Item</h1>
        <?php if($error): ?><p class="error"><?php echo $error; ?></p><?php endif; ?>
        <form method="POST">
            <label>Name: <input type="text" name="name" value="<?php echo htmlspecialchars($item['name']); ?>" required></label>
            <label>Description: <input type="text" name="description" value="<?php echo htmlspecialchars($item['description']); ?>" required></label>
            <label>Price: <input type="number" step="0.01" name="price" value="<?php echo htmlspecialchars($item['price']); ?>" required></label>
            <label>Category: <input type="text" name="category" value="<?php echo htmlspecialchars($item['category']); ?>" required></label>
            <button type="submit">Update Item</button>
        </form>
    </section>
</main>
<?php include 'footer.php'; ?>
</body>
</html>
