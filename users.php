<?php

// Manajemen pengguna (khusus admin): tambah, ubah, dan hapus.
require_once 'auth.php';
require_once 'user.php';

(new PenjagaAkses())->pastikanRole(['admin']);

const DAFTAR_ROLE = ['admin', 'editor', 'viewer'];

$model = new ModelPengguna();

// Ambil nilai POST bertipe string; selain itu dianggap kosong.
function postTeks(string $kunci): string
{
    return (isset($_POST[$kunci]) && is_string($_POST[$kunci])) ? $_POST[$kunci] : '';
}

function sedangLogin(int $id): bool
{
    return $id === (int) $_SESSION['user_id'];
}

// Mengembalikan pesan error; bila sukses langsung redirect.
function tanganiHapus(ModelPengguna $model, int $id): string
{
    if (sedangLogin($id)) {
        return 'Akun yang sedang digunakan tidak dapat dihapus.';
    }

    $target = $model->cariById($id);

    if (!$target) {
        return 'Pengguna tidak ditemukan.';
    }

    if ($target['role'] === 'admin' && $model->hitungAdmin() <= 1) {
        return 'Admin terakhir tidak dapat dihapus.';
    }

    $model->hapus($id);
    $_SESSION['flash'] = 'Pengguna berhasil dihapus.';
    header('Location: users.php');
    exit();
}

// Mengembalikan pesan error; bila sukses langsung redirect.
function tanganiSimpan(ModelPengguna $model, string $aksi, $id): string
{
    $nama = trim(postTeks('nama'));
    $email = trim(postTeks('email'));
    $password = postTeks('password');
    $role = postTeks('role');
    $modeUbah = ($aksi === 'update');

    if ($nama === '' || strlen($nama) > 100 || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 100) {
        return 'Nama atau email tidak valid.';
    }

    if (!in_array($role, DAFTAR_ROLE, true)) {
        return 'Role tidak valid.';
    }

    if ((!$modeUbah || $password !== '') && strlen($password) < 8) {
        return 'Password minimal 8 karakter.';
    }

    if ($modeUbah) {
        if ($id === false) {
            return 'ID pengguna tidak valid.';
        }

        if (!$model->cariById($id)) {
            return 'Pengguna tidak ditemukan.';
        }

        if (sedangLogin($id) && $role !== 'admin' && $model->hitungAdmin() <= 1) {
            return 'Admin terakhir tidak dapat mengubah role-nya.';
        }
    }

    try {
        if (!$modeUbah) {
            $model->tambah($nama, $email, $password, $role);
            $_SESSION['flash'] = 'Pengguna berhasil ditambahkan.';
            $tujuan = 'users.php';
        } else {
            $model->ubah($id, $nama, $email, $role, $password);
            $_SESSION['flash'] = 'Pengguna berhasil diperbarui.';
            $tujuan = 'users.php';

            // Jika admin mengubah akunnya sendiri, perbarui data session.
            if (sedangLogin($id)) {
                $_SESSION['user'] = $nama;
                $_SESSION['role'] = $role;

                if ($role !== 'admin') {
                    $tujuan = 'dashboard.php';
                }
            }
        }

        header('Location: ' . $tujuan);
        exit();
    } catch (InvalidArgumentException $e) {
        return $e->getMessage();
    }
}

$pesanFlash = $_SESSION['flash'] ?? '';
unset($_SESSION['flash']);

$pesanError = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aksi = postTeks('action');
    $idTarget = (isset($_POST['id']) && is_string($_POST['id']))
        ? filter_var($_POST['id'], FILTER_VALIDATE_INT)
        : false;

    if ($aksi === 'delete' && $idTarget !== false) {
        $pesanError = tanganiHapus($model, $idTarget);
    } elseif ($aksi === 'create' || $aksi === 'update') {
        $pesanError = tanganiSimpan($model, $aksi, $idTarget);
    } else {
        $pesanError = 'Permintaan tidak valid.';
    }
}

$penggunaDiubah = null;

if (isset($_GET['edit']) && is_string($_GET['edit'])) {
    $idUbah = filter_var($_GET['edit'], FILTER_VALIDATE_INT);

    if ($idUbah !== false) {
        $penggunaDiubah = $model->cariById($idUbah);
    }
}

$daftarPengguna = $model->semuaPengguna();
$modeForm = $penggunaDiubah ? 'update' : 'create';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Pengguna</title>
</head>
<body>
    <h1>Kelola Pengguna</h1>
    <?php if ($pesanFlash !== ''): ?>
        <p><?= htmlspecialchars($pesanFlash, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>
    <?php if ($pesanError !== ''): ?>
        <p><?= htmlspecialchars($pesanError, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <h2><?= $penggunaDiubah ? 'Ubah pengguna' : 'Tambah pengguna' ?></h2>
    <form method="post">
        <input type="hidden" name="action" value="<?= $modeForm ?>">
        <?php if ($penggunaDiubah): ?>
            <input type="hidden" name="id" value="<?= (int) $penggunaDiubah['id'] ?>">
        <?php endif; ?>
        <label for="nama">Nama:</label>
        <input id="nama" name="nama" maxlength="100" value="<?= htmlspecialchars($penggunaDiubah['nama'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required><br><br>
        <label for="email">Email:</label>
        <input id="email" type="email" name="email" maxlength="100" value="<?= htmlspecialchars($penggunaDiubah['email'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required><br><br>
        <label for="password">Password<?= $penggunaDiubah ? ' baru (kosongkan jika tidak diubah)' : '' ?>:</label>
        <input id="password" type="password" name="password" <?= $penggunaDiubah ? '' : 'required' ?>><br><br>
        <label for="role">Role:</label>
        <select id="role" name="role" required>
            <?php foreach (DAFTAR_ROLE as $opsiRole): ?>
                <option value="<?= $opsiRole ?>" <?= ($penggunaDiubah['role'] ?? 'viewer') === $opsiRole ? 'selected' : '' ?>><?= ucfirst($opsiRole) ?></option>
            <?php endforeach; ?>
        </select>
        <button type="submit"><?= $penggunaDiubah ? 'Simpan perubahan' : 'Tambah pengguna' ?></button>
        <?php if ($penggunaDiubah): ?>
            <a href="users.php">Batal</a>
        <?php endif; ?>
    </form>

    <h2>Daftar pengguna</h2>
    <table border="1">
        <thead>
            <tr><th>Nama</th><th>Email</th><th>Role</th><th>Aksi</th></tr>
        </thead>
        <tbody>
            <?php foreach ($daftarPengguna as $baris): ?>
                <tr>
                    <td><?= htmlspecialchars($baris['nama'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($baris['email'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($baris['role'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td>
                        <a href="users.php?edit=<?= (int) $baris['id'] ?>">Ubah</a>
                        <?php if (!sedangLogin((int) $baris['id'])): ?>
                            <form method="post" style="display:inline">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id" value="<?= (int) $baris['id'] ?>">
                                <button type="submit">Hapus</button>
                            </form>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <p><a href="admin.php">Kembali</a> | <a href="logout.php">Logout</a></p>
</body>
</html>
