<?php
// Mulai sesi
session_start();

// Hapus semua sesi
$_SESSION = array();

// Jika ingin menghapus cookie sesi, atur waktu kedaluwarsa
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000, $params["path"], $params["domain"], $params["secure"], $params["httponly"]);
}

// Hancurkan sesi
session_destroy();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logout</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body class="bg-light">

<div class="container">
    <div class="row justify-content-center" style="margin-top: 100px;">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header text-center">
                    <h2>Logout</h2>
                </div>
                <div class="card-body text-center">
                    <p>Anda telah berhasil logout.</p>
                    <a href="login.php" class="btn btn-primary">Kembali ke Login</a>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
