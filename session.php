<?php

// Pengaturan cookie sesi. Harus dijalankan sebelum session_start().
ini_set('session.use_only_cookies', '1');
ini_set('session.use_strict_mode', '1');

// Apakah request ini datang lewat HTTPS?
function koneksiAman(): bool
{
    $nilaiHttps = $_SERVER['HTTPS'] ?? '';

    return !empty($nilaiHttps) && strtolower((string) $nilaiHttps) !== 'off';
}

// Jumlah login berhasil yang tercatat di cookie browser ini (0 jika belum ada/tidak valid).
function ambilJumlahLogin(): int
{
    $nilai = $_COOKIE['login_count'] ?? null;

    return is_numeric($nilai) ? (int) $nilai : 0;
}

session_set_cookie_params([
    'lifetime' => 0,
    'path'     => '/',
    'secure'   => koneksiAman(),
    'httponly' => true,
    'samesite' => 'Lax',
]);

session_start();
