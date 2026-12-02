<?php
require_once 'auth.php';

(new PenjagaAkses())->pastikanRole(['admin']);

$namaTampil = htmlspecialchars($_SESSION['user'], ENT_QUOTES, 'UTF-8');
$totalLogin = ambilJumlahLogin();
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Admin</title>
</head>

<body>
    <!-- Latihan RBAC: cuma role admin yang bisa membuka halaman ini. -->
    <h1>Halaman Admin</h1>
    <p>Selamat datang, <?= $namaTampil ?>.</p>
    <p>Anda sudah login sebanyak <?= $totalLogin ?> kali pada browser ini.</p>
    <a href="users.php">Kelola pengguna</a><br>
    <a href="logout.php">Logout</a>
</body>

</html>
