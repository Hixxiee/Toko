<?php
    include "service/database.php";

    if(isset($_POST["register"])){
        $username = $_POST["username"];
        $password = $_POST["password"];

        $sql = "INSERT INTO user (username, password) VALUES ('$username','$password')";
        if($db->query($sql)){
            echo "<script>alert('Registrasi berhasil!');window.location='login.php';</script>";
        } else {
            echo "<script>alert('Registrasi gagal!');</script>";
        }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link rel="stylesheet" href="layout/register.css">
</head>
<body>
<div class="register-container">
    <h2>Registrasi</h2>
    <form action="register.php" method="post">
        <div class="form-group">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" required>
        </div>
        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>
        </div>
        <button type="submit" class="register-btn" name="register">Daftar</button>
        <a class="login-link" href="login.php">Sudah punya akun? Login</a>
    </form>
</div>
</body>
</html>
