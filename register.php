<?php
include "config.php";
if (isset($_POST["register"])) {
    $name = $_POST["name"];
    $email = $_POST["email"];
    $password = $_POST["password"];
    $query = "INSERT INTO users (name, email, password) VALUES ('$name', '$email', '$password')";
    mysqli_query($conn, $query);
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head><meta charset="UTF-8"><title>Register</title></head>
<body>
<h2>إنشاء حساب</h2>
<form method="post">
    <label>Name</label><br>
    <input type="text" name="name" required><br><br>
    <label>Email</label><br>
    <input type="email" name="email" required><br><br>
    <label>Password</label><br>
    <input type="password" name="password" required><br><br>
    <button type="submit" name="register">Register</button>
</form>
<p><a href="login.php">تسجيل الدخول</a></p>
</body>
</html>
