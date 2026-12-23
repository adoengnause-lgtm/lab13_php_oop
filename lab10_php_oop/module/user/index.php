
<?php
$db = new Database();
$users = $db->getAllUsers();
?>

<h2>Daftar Pengguna</h2>

<a href="/lab10_php_oop/user/tambah">Tambah Pengguna</a>

<br><br>

<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Nama</th>
        <th>Email</th>
        <th>Aksi</th>
    </tr>

    <?php foreach ($users as $user): ?>
    <tr>
        <td><?= htmlspecialchars($user['id']) ?></td>
        <td><?= htmlspecialchars($user['nama']) ?></td>
        <td><?= htmlspecialchars($user['email']) ?></td>
        <td>
            <a href="/lab10_php_oop/user/ubah?id=<?= (int) $user['id'] ?>">
                Ubah
            </a>

            |

            <a
                href="/lab10_php_oop/user/hapus?id=<?= (int) $user['id'] ?>"
                onclick="return confirm('Yakin ingin menghapus pengguna ini?')"
            >
                Hapus
            </a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>

<?php $db->close(); ?>
