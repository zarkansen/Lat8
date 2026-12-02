<?php

// Tugas mandiri: model untuk data pengguna.
require_once 'database.php';

class ModelPengguna extends KoneksiDb
{
    private const ROLE_VALID = ['admin', 'editor', 'viewer'];

    public function __construct()
    {
        parent::__construct();
    }

    public function semuaPengguna()
    {
        $hasil = $this->koneksi->query("SELECT id, nama, email, role FROM users ORDER BY id");

        return $hasil->fetch_all(MYSQLI_ASSOC);
    }

    public function cariById($id)
    {
        $stmt = $this->koneksi->prepare("SELECT id, nama, email, role FROM users WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $baris = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        return $baris;
    }

    public function cariByNama($nama)
    {
        $stmt = $this->koneksi->prepare("SELECT id, nama, password, role FROM users WHERE nama = ?");
        $stmt->bind_param("s", $nama);
        $stmt->execute();
        $baris = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        return $baris;
    }

    public function tambah($nama, $email, $password, $role)
    {
        $this->pastikanRoleValid($role);
        $this->pastikanTidakDuplikat($nama, $email);

        $sandi = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $this->koneksi->prepare("INSERT INTO users (nama, email, password, role) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $nama, $email, $sandi, $role);
        $stmt->execute();
        $stmt->close();

        return $this->koneksi->insert_id;
    }

    public function ubah($id, $nama, $email, $role, $password)
    {
        $this->pastikanRoleValid($role);
        $this->pastikanTidakDuplikat($nama, $email, $id);

        if ($password === '') {
            $stmt = $this->koneksi->prepare("UPDATE users SET nama = ?, email = ?, role = ? WHERE id = ?");
            $stmt->bind_param("sssi", $nama, $email, $role, $id);
        } else {
            $sandi = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $this->koneksi->prepare("UPDATE users SET nama = ?, email = ?, role = ?, password = ? WHERE id = ?");
            $stmt->bind_param("ssssi", $nama, $email, $role, $sandi, $id);
        }

        $stmt->execute();
        $stmt->close();
    }

    public function hapus($id)
    {
        $stmt = $this->koneksi->prepare("DELETE FROM users WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->close();
    }

    public function hitungAdmin()
    {
        $hasil = $this->koneksi->query("SELECT COUNT(*) AS total FROM users WHERE role = 'admin'");
        $baris = $hasil->fetch_assoc();

        return (int) $baris['total'];
    }

    public function verifikasiLogin($nama, $password)
    {
        $akun = $this->cariByNama($nama);

        if (!$akun) {
            return null;
        }

        if (password_verify($password, $akun['password'])) {
            return $akun;
        }

        // Cadangan: akun lama yang passwordnya masih teks biasa.
        $infoHash = password_get_info($akun['password']);
        $bukanHash = ($infoHash['algo'] === null || $infoHash['algo'] === 0);

        if (!$bukanHash || !hash_equals($akun['password'], $password)) {
            return null;
        }

        // Cocok: ubah password lama menjadi hash.
        $hashBaru = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $this->koneksi->prepare("UPDATE users SET password = ? WHERE id = ?");
        $stmt->bind_param("si", $hashBaru, $akun['id']);
        $stmt->execute();
        $stmt->close();

        $akun['password'] = $hashBaru;

        return $akun;
    }

    private function pastikanRoleValid($role)
    {
        if (!in_array($role, self::ROLE_VALID, true)) {
            throw new InvalidArgumentException('Role pengguna tidak valid.');
        }
    }

    private function pastikanTidakDuplikat($nama, $email, $kecualiId = 0)
    {
        $stmt = $this->koneksi->prepare("SELECT id FROM users WHERE (nama = ? OR email = ?) AND id <> ? LIMIT 1");
        $stmt->bind_param("ssi", $nama, $email, $kecualiId);
        $stmt->execute();
        $ada = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if ($ada) {
            throw new InvalidArgumentException('Nama atau email sudah digunakan.');
        }
    }
}
