<?php
// Latihan 2 dan 5: halaman login beserta pesan flash sekali tampil.
require_once 'session.php';

$pesanFlash = $_SESSION['flash'] ?? '';
unset($_SESSION['flash']);
$sesiHabis = isset($_GET['expired']);
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
</head>

<body>
    <!-- Pesan flash dihapus dari session begitu dibaca, jadi hanya tampil sekali. -->
    <form action="login_proses.php" method="POST">
        <h2>Login</h2>
        <?php if ($sesiHabis): ?>
            <p>Sesi Anda berakhir.</p>
        <?php endif; ?>
        <?php if ($pesanFlash !== ''): ?>
            <p><?= htmlspecialchars($pesanFlash, ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>
        <label for="nama">Nama:</label>
        <input type="text" id="nama" name="nama" autocomplete="username" required><br><br>

        <label for="password">Password:</label>
        <input type="password" id="password" name="password" autocomplete="current-password" required><br><br>

        <input type="submit" value="Login">
    </form>
</body>

</html>
