
<?php
$db = new Database();

$pesan = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama'] ?? '');
    $email = trim($_POST['email'] ?? '');

    if ($nama !== '' && $email !== '') {
        if ($db->insertUser($nama, $email)) {
            $pesan = "Data berhasil disimpan!";
        } else {
            $pesan = "Gagal menyimpan data.";
        }
    } else {
        $pesan = "Nama dan email wajib diisi.";
    }
}
?>

<h2>Tambah Pengguna</h2>

<?php if ($pesan !== ''): ?>
    <p><?= htmlspecialchars($pesan) ?></p>
<?php endif; ?>

<form method="post">
    <label>Nama Lengkap</label><br>
    <input type="text" name="nama" required>
    <br><br>

    <label>Email</label><br>
    <input type="email" name="email" required>
    <br><br>

    <button type="submit">Simpan</button>
</form>

<br>
<a href="/lab10_php_oop/user/index">Kembali ke Daftar Pengguna</a>

<?php $db->close(); ?>
