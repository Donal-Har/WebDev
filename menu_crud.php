<?php
// menu_crud.php - Admin menu management
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit();
}
include 'db.php';
// Handle add, edit, delete
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add'])) {
        $name = $conn->real_escape_string($_POST['name']);
        $desc = $conn->real_escape_string($_POST['description']);
        $price = (float)$_POST['price'];
        $cat = $conn->real_escape_string($_POST['category']);
        $conn->query("INSERT INTO menu_items (name, description, price, category) VALUES ('$name', '$desc', $price, '$cat')");
    } elseif (isset($_POST['edit'])) {
        $id = (int)$_POST['id'];
        $name = $conn->real_escape_string($_POST['name']);
        $desc = $conn->real_escape_string($_POST['description']);
        $price = (float)$_POST['price'];
        $cat = $conn->real_escape_string($_POST['category']);
        $conn->query("UPDATE menu_items SET name='$name', description='$desc', price=$price, category='$cat' WHERE id=$id");
    } elseif (isset($_POST['delete'])) {
        $id = (int)$_POST['id'];
        $conn->query("DELETE FROM menu_items WHERE id=$id");
    }
}
$result = $conn->query("SELECT * FROM menu_items");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Menu | The Ivy</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
<?php include 'header.php'; ?>
<main>
    <section class="menu-crud">
        <h1>Manage Menu</h1>
        <form method="POST" class="menu-form">
            <input type="hidden" name="id" id="menu-id">
            <label>Name: <input type="text" name="name" id="menu-name" required></label>
            <label>Description: <input type="text" name="description" id="menu-desc" required></label>
            <label>Price: <input type="number" step="0.01" name="price" id="menu-price" required></label>
            <label>Category: <input type="text" name="category" id="menu-cat" required></label>
            <button type="submit" name="add">Add Item</button>
            <button type="submit" name="edit">Edit Item</button>
        </form>
        <h2>Current Menu</h2>
        <table>
            <tr><th>Name</th><th>Description</th><th>Price</th><th>Category</th><th>Actions</th></tr>
            <?php while($row = $result->fetch_assoc()): ?>
            <tr>
                <form method="POST">
                <td><input type="text" name="name" value="<?php echo htmlspecialchars($row['name']); ?>" required></td>
                <td><input type="text" name="description" value="<?php echo htmlspecialchars($row['description']); ?>" required></td>
                <td><input type="number" step="0.01" name="price" value="<?php echo htmlspecialchars($row['price']); ?>" required></td>
                <td><input type="text" name="category" value="<?php echo htmlspecialchars($row['category']); ?>" required></td>
                <td>
                    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                    <button type="submit" name="edit">Edit</button>
                    <button type="submit" name="delete" onclick="return confirm('Delete this item?')">Delete</button>
                </td>
                </form>
            </tr>
            <?php endwhile; ?>
        </table>
    </section>
</main>
<?php include 'footer.php'; ?>
</body>
</html>
