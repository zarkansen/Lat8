<?php

// Penjaga akses halaman: status login, batas idle, kecocokan browser, dan role.
require_once 'session.php';

class PenjagaAkses
{
    private const BATAS_IDLE = 120; // detik

    public function pastikanLogin()
    {
        if (empty($_SESSION['login']) || empty($_SESSION['user_id'])) {
            $this->alihkan('login.php');
        }

        $sidikBrowser = hash('sha256', (string) ($_SERVER['HTTP_USER_AGENT'] ?? ''));
        $dataSesiLengkap = isset($_SESSION['last_activity'], $_SESSION['user_agent_hash']);

        if (!$dataSesiLengkap || (time() - $_SESSION['last_activity']) > self::BATAS_IDLE) {
            $this->hancurkanSesi();
            $this->alihkan('login.php?expired=1');
        }

        if (!hash_equals($_SESSION['user_agent_hash'], $sidikBrowser)) {
            $this->hancurkanSesi();
            $this->alihkan('login.php');
        }

        $_SESSION['last_activity'] = time();
    }

    public function pastikanRole(array $diizinkan)
    {
        $this->pastikanLogin();

        $peranSaatIni = $_SESSION['role'] ?? null;

        if ($peranSaatIni === null || !in_array($peranSaatIni, $diizinkan, true)) {
            http_response_code(403);
            exit('403 - Akses ditolak.');
        }
    }

    public function keluar()
    {
        $this->hancurkanSesi();
    }

    private function alihkan(string $tujuan)
    {
        header('Location: ' . $tujuan);
        exit();
    }

    private function hancurkanSesi()
    {
        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $opsi = session_get_cookie_params();
            setcookie(session_name(), '', [
                'expires'  => time() - 42000,
                'path'     => $opsi['path'],
                'domain'   => $opsi['domain'],
                'secure'   => $opsi['secure'],
                'httponly' => $opsi['httponly'],
                'samesite' => $opsi['samesite'],
            ]);
        }

        session_destroy();
    }
}
