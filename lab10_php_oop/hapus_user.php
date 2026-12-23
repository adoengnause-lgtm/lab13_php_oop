
<?php
require_once __DIR__ . '/class/Database.php';

$db = new Database();

if (isset($_GET['id'])) {
    $id = (int) $_GET['id'];

    if ($db->deleteUser($id)) {
        echo "Data berhasil dihapus!";
    } else {
        echo "Gagal menghapus data.";
    }
} else {
    echo "ID pengguna tidak ditemukan.";
}

$db->close();
?>