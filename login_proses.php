<?php

// Memproses form login: cek kredensial, buat session baru, dan catat jumlah login di cookie.
require_once 'session.php';
require_once 'user.php';

function kembaliKeLogin(string $pesan)
{
    $_SESSION['flash'] = $pesan;
    header('Location: login.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Metode request tidak diizinkan.');
}

$inputNama = $_POST['nama'] ?? null;
$inputSandi = $_POST['password'] ?? null;

if (!is_string($inputNama) || !is_string($inputSandi) || trim($inputNama) === '' || $inputSandi === '') {
    kembaliKeLogin('Nama dan password wajib diisi.');
}

$akun = (new ModelPengguna())->verifikasiLogin(trim($inputNama), $inputSandi);

if (!$akun) {
    kembaliKeLogin('Login gagal. Nama atau password salah.');
}

session_regenerate_id(true);
$_SESSION['login'] = true;
$_SESSION['user_id'] = (int) $akun['id'];
$_SESSION['user'] = $akun['nama'];
$_SESSION['role'] = $akun['role'];
$_SESSION['last_activity'] = time();
$_SESSION['user_agent_hash'] = hash('sha256', (string) ($_SERVER['HTTP_USER_AGENT'] ?? ''));

// Tambah hitungan login berhasil pada browser ini (disimpan 30 hari).
setcookie('login_count', (string) (ambilJumlahLogin() + 1), [
    'expires'  => time() + 30 * 24 * 60 * 60,
    'path'     => '/',
    'secure'   => koneksiAman(),
    'httponly' => true,
    'samesite' => 'Lax',
]);

header('Location: dashboard.php');
exit();
