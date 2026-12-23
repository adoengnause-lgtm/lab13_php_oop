<?php
require_once __DIR__ . '/class/Database.php';

$db = new Database();

echo "Koneksi database berhasil!";

$db->close();
?>