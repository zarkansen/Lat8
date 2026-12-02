<?php

// Dasar koneksi MySQL yang diwarisi oleh kelas model.
class KoneksiDb
{
    protected $koneksi;

    public function __construct()
    {
        $this->hubungkan();
    }

    public function hubungkan()
    {
        $this->koneksi = new mysqli("localhost", "root", "", "web_db");

        if ($this->koneksi->connect_error) {
            die("Connection failed" . $this->koneksi->connect_error);
        }
    }
}
