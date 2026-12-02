<?php

// Pengarah berdasarkan role: tiap role dikirim ke halamannya masing-masing.
require_once 'auth.php';

(new PenjagaAkses())->pastikanLogin();

$halamanPerRole = [
    'admin'  => 'admin.php',
    'editor' => 'editor.php',
    'viewer' => 'beranda.php',
];

$peran = $_SESSION['role'] ?? '';

if (!is_string($peran) || !isset($halamanPerRole[$peran])) {
    http_response_code(403);
    exit('403 - Role pengguna tidak dikenal.');
}

header('Location: ' . $halamanPerRole[$peran]);
exit();
