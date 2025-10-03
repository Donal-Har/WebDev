<?php
// register.php
session_start();
include 'db.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $conn->real_escape_string($_POST['username']);
    $password = $_POST['password'];
    $password_hash = password_hash($password, PASSWORD_DEFAULT);
    $role = 'user';
    $exists = $conn->query("SELECT id FROM users WHERE username='$username'");
    if ($exists && $exists->num_rows > 0) {
        $error = 'Username already exists.';
    } else {
        $sql = "INSERT INTO users (username, password_hash, role) VALUES ('$username', '$password_hash', '$role')";
        if ($conn->query($sql)) {
            header('Location: login.php');
            exit();
        } else {
            $error = 'Registration failed: ' . $conn->error;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | The Ivy</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <?php include 'header.php'; ?>
    <main>
        <section class="register">
            <h1>Register</h1>
            <?php if($error): ?><p class="error"><?php echo $error; ?></p><?php endif; ?>
            <form method="POST">
                <label>Username: <input type="text" name="username" required></label>
                <label>Password: <input type="password" name="password" required></label>
                <button type="submit">Register</button>
            </form>
            <p>Already have an account? <a href="login.php">Login here</a>.</p>
        </section>
    </main>
    <?php include 'footer.php'; ?>
</body>
</html>
