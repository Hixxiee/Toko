<?php
include "service/database.php";

$register_message = "";

$error = "";

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = $db->prepare("SELECT * FROM user WHERE username=? AND password=?");
    $stmt->bind_param("ss", $username, $password);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $data = $result->fetch_assoc();

        session_start();
        $_SESSION['username'] = $data['username'];
        header("Location: home.php");
        exit();
    } else {
        $error = "Akun tidak ditemukan";
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Toko Si Kilat</title>
    <link rel="stylesheet" href="layout/login.css">
    </style>
</head>

<body>
    <div class="login-container">
        <h3>MASUK AKUN</h3>
        <i><?= $register_message ?></i>
        <form method="POST" action="">
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit" name="login">Masuk Sekarang!</button>
        </form>
        <?php if ($error) echo "<p class='error'>$error</p>"; ?>
        <p><em>dibuat oleh @chkall_</em></p>
    </div>
</body>

</html>