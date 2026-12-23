
<?php
$db = new Database();

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$user = $db->getUserById($id);

if (!$user) {
    echo "<h2>Data pengguna tidak ditemukan.</h2>";
    echo '<a href="/lab10_php_oop/user/index">Kembali</a>';
    $db->close();
    return;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = $_POST['nama'] ?? '';
    $email = $_POST['email'] ?? '';

    if ($db->updateUser($id, $nama, $email)) {
        echo "<p>Data berhasil diperbarui!</p>";
        echo '<a href="/lab10_php_oop/user/index">Kembali ke Daftar Pengguna</a>';
    } else {
        echo "<p>Gagal memperbarui data.</p>";
    }

    $user = $db->getUserById($id);
}
?>

<h2>Ubah Pengguna</h2>

<form method="post">
    <label>Nama Lengkap</label><br>
    <input
        type="text"
        name="nama"
        value="<?= htmlspecialchars($user['nama']) ?>"
        required
    >
    <br><br>

    <label>Email</label><br>
    <input
        type="email"
        name="email"
        value="<?= htmlspecialchars($user['email']) ?>"
        required
    >
    <br><br>

    <button type="submit">Simpan Perubahan</button>
</form>

<br>
<a href="/lab10_php_oop/user/index">Kembali ke Daftar Pengguna</a>

<?php $db->close(); ?>
