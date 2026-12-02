<?php
require_once 'auth.php';

(new PenjagaAkses())->keluar();

header('Location: login.php');
exit;
