<?php
// Latihan 3: preferensi tema, nama pengunjung, dan persetujuan disimpan di cookie.
require_once 'session.php';

// Pasangan [warna latar, warna teks] untuk setiap tema.
const PALET_TEMA = [
    'terang' => ['#fff', '#000'],
    'gelap'  => ['#222', '#fff'],
];

function simpanCookie(string $kunci, string $isi, int $kadaluarsa): void
{
    setcookie($kunci, $isi, [
        'expires'  => $kadaluarsa,
        'path'     => '/',
        'secure'   => koneksiAman(),
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aksi = (isset($_POST['action']) && is_string($_POST['action'])) ? $_POST['action'] : '';
    $tigaPuluhHari = 30 * 24 * 60 * 60;

    switch ($aksi) {
        case 'theme':
            $dipilih = $_POST['theme'] ?? null;
            if (is_string($dipilih) && isset(PALET_TEMA[$dipilih])) {
                simpanCookie('tema', $dipilih, time() + $tigaPuluhHari);
            }
            break;

        case 'reset-theme':
            simpanCookie('tema', '', time() - 42000);
            break;

        case 'visitor':
            $masukan = $_POST['visitor_name'] ?? null;
            if (is_string($masukan)) {
                $namaBersih = trim($masukan);
                if ($namaBersih !== '' && strlen($namaBersih) <= 80) {
                    simpanCookie('visitor_name', $namaBersih, time() + $tigaPuluhHari);
                }
            }
            break;

        case 'consent':
            simpanCookie('consent', 'yes', time() + 365 * 24 * 60 * 60);
            break;
    }

    header('Location: cookie.php');
    exit();
}

$cookieTema = $_COOKIE['tema'] ?? null;
$temaAktif = (is_string($cookieTema) && isset(PALET_TEMA[$cookieTema])) ? $cookieTema : 'terang';
[$warnaLatar, $warnaTeks] = PALET_TEMA[$temaAktif];

$namaTersimpan = $_COOKIE['visitor_name'] ?? null;
$sudahSetuju = isset($_COOKIE['consent']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Latihan 3 - Operasi Cookie</title>
</head>
<body style="background-color: <?= $warnaLatar ?>; color: <?= $warnaTeks ?>;">
    <h1>Latihan 3: Operasi cookie</h1>

    <section>
        <h2>Pilihan tema</h2>
        <form method="post">
            <input type="hidden" name="action" value="theme">
            <label for="theme">Tema:</label>
            <select id="theme" name="theme">
                <option value="terang">Terang</option>
                <option value="gelap">Gelap</option>
            </select>
            <button type="submit">Simpan tema</button>
        </form>
        <form method="post">
            <button type="submit" name="action" value="reset-theme">Reset tema</button>
        </form>
    </section>

    <section>
        <h2>Sapaan pengunjung</h2>
        <?php if (is_string($namaTersimpan)): ?>
            <p>Selamat datang kembali, <?= htmlspecialchars($namaTersimpan, ENT_QUOTES, 'UTF-8') ?>.</p>
        <?php endif; ?>
        <form method="post">
            <input type="hidden" name="action" value="visitor">
            <label for="visitor_name">Nama:</label>
            <input id="visitor_name" name="visitor_name" maxlength="80" required>
            <button type="submit">Simpan nama</button>
        </form>
    </section>

    <section>
        <h2>Persetujuan cookie</h2>
        <?php if ($sudahSetuju): ?>
            <p>Persetujuan telah disimpan.</p>
        <?php else: ?>
            <p>Halaman ini menggunakan cookie untuk menyimpan preferensi latihan.</p>
            <form method="post">
                <button type="submit" name="action" value="consent">Setuju</button>
            </form>
        <?php endif; ?>
    </section>

    <p><a href="index.php">Kembali ke daftar latihan</a></p>
</body>
</html>
