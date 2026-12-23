
<?php
$db = new Database();

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($id <= 0) {
    echo "<h2>ID pengguna tidak valid.</h2>";
} else {
    if ($db->deleteUser($id)) {
        echo "<h2>Data pengguna berhasil dihapus!</h2>";
    } else {
        echo "<h2>Gagal menghapus data pengguna.</h2>";
    }
}

$db->close();
?>

<br>
<a href="/lab10_php_oop/user/index">Kembali ke Daftar Pengguna</a>