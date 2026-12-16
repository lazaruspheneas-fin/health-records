<?php
include 'db.php';
if (isset($_POST['login'])) {
    $user = $_POST['username'];
    $res = mysqli_query($conn, "SELECT * FROM users WHERE username='$user'");
    $row = mysqli_fetch_assoc($res);
    if ($row && password_verify($_POST['password'], $row['password'])) {
        $_SESSION['user'] = $user;
        header("Location: index.php");
    } else {
        echo "Invalid credentials";
    }
}
?>
<!DOCTYPE html>
<html>
<head><link rel="stylesheet" href="style.css"><title>Login</title></head>
<body>
    <h2>Login</h2>
    <form method="POST">
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit" name="login">Login</button>
    </form>
    <a href="register.php">Create an account</a>
</body>
</html>