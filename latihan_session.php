<?php
// Latihan 2: penghitung kunjungan, keranjang belanja, dan total harga lewat session.
require_once 'session.php';

$katalog = [
    1 => ['name' => 'Buku',       'price' => 25000],
    2 => ['name' => 'Pulpen',     'price' => 5000],
    3 => ['name' => 'Buku tulis', 'price' => 10000],
];

function formatRupiah(int $nominal): string
{
    return 'Rp' . number_format($nominal, 0, ',', '.');
}

function prosesKeranjang(array $katalog): void
{
    if (isset($_POST['clear_cart'])) {
        $_SESSION['cart'] = [];
        return;
    }

    $kodeInput = $_POST['product_id'] ?? null;
    $qtyInput = $_POST['quantity'] ?? null;

    if (!is_string($kodeInput) || !is_string($qtyInput)) {
        return;
    }

    $kode = filter_var($kodeInput, FILTER_VALIDATE_INT);
    $qty = filter_var($qtyInput, FILTER_VALIDATE_INT);

    if ($kode === false || !isset($katalog[$kode]) || $qty === false || $qty <= 0) {
        return;
    }

    $_SESSION['cart'][$kode] = ($_SESSION['cart'][$kode] ?? 0) + $qty;
}

if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$metodePost = $_SERVER['REQUEST_METHOD'] === 'POST';

if ($metodePost && isset($_POST['reset_count'])) {
    // Reset counter langsung ditampilkan tanpa redirect.
    $_SESSION['visit_count'] = 0;
} elseif ($metodePost) {
    prosesKeranjang($katalog);
    header('Location: latihan_session.php');
    exit();
} else {
    $_SESSION['visit_count'] = ($_SESSION['visit_count'] ?? 0) + 1;
}

// Siapkan baris tabel dan total belanja.
$barisKeranjang = [];
$totalBelanja = 0;

foreach ($_SESSION['cart'] as $kode => $qty) {
    if (!isset($katalog[$kode])) {
        continue;
    }

    $subtotal = $katalog[$kode]['price'] * (int) $qty;
    $totalBelanja += $subtotal;
    $barisKeranjang[] = [
        'nama'     => $katalog[$kode]['name'],
        'jumlah'   => (int) $qty,
        'subtotal' => $subtotal,
    ];
}

$keranjangKosong = ($_SESSION['cart'] === []);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Latihan Session</title>
</head>
<body>
    <h1>Latihan 2: Session</h1>
    <p>Anda mengunjungi halaman ini <?= (int) $_SESSION['visit_count'] ?> kali.</p>
    <form method="post">
        <button type="submit" name="reset_count" value="1">Reset counter</button>
    </form>

    <h2>Keranjang</h2>
    <form method="post">
        <label for="product_id">Produk:</label>
        <select id="product_id" name="product_id">
            <?php foreach ($katalog as $kode => $item): ?>
                <option value="<?= (int) $kode ?>"><?= htmlspecialchars($item['name'], ENT_QUOTES, 'UTF-8') ?></option>
            <?php endforeach; ?>
        </select>
        <label for="quantity">Jumlah:</label>
        <input id="quantity" type="number" name="quantity" min="1" value="1" required>
        <button type="submit">Tambah</button>
    </form>

    <?php if ($keranjangKosong): ?>
        <p>Keranjang masih kosong.</p>
    <?php else: ?>
        <table border="1">
            <thead>
                <tr><th>Produk</th><th>Jumlah</th><th>Subtotal</th></tr>
            </thead>
            <tbody>
                <?php foreach ($barisKeranjang as $baris): ?>
                    <tr>
                        <td><?= htmlspecialchars($baris['nama'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= $baris['jumlah'] ?></td>
                        <td><?= formatRupiah($baris['subtotal']) ?></td>
                    </tr>
                <?php endforeach; ?>
                <tr><th colspan="2">Total</th><th><?= formatRupiah($totalBelanja) ?></th></tr>
            </tbody>
        </table>
    <?php endif; ?>
    <form method="post">
        <button type="submit" name="clear_cart" value="1">Kosongkan keranjang</button>
    </form>
    <a href="index.php">Kembali</a>
</body>
</html>
