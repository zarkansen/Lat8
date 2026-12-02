<?php

// Keluar: hancurkan session dan hapus cookie session, lalu kembali ke login.
require_once 'auth.php';

(new PenjagaAkses())->keluar();

header('Location: login.php');
exit;
