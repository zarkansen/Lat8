<?php
require_once 'auth.php';

(new PenjagaAkses())->pastikanRole(['editor']);

$namaTampil = htmlspecialchars($_SESSION['user'], ENT_QUOTES, 'UTF-8');
$totalLogin = ambilJumlahLogin();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Editor</title>
</head>
<body>
    <!-- Latihan RBAC: hanya role editor yang boleh membuka halaman ini. -->
    <h1>Halaman Editor</h1>
    <p>Selamat datang, <?= $namaTampil ?>.</p>
    <p>Anda sudah login sebanyak <?= $totalLogin ?> kali pada browser ini.</p>
    <a href="logout.php">Logout</a>
</body>
</html>
