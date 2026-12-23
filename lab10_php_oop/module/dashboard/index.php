
<?php
$user = Auth::user();
?>

<h2>Dashboard</h2>

<p>
    Selamat datang,
    <strong><?= htmlspecialchars($user["nama"] ?? "") ?></strong>!
</p>

<table border="1" cellpadding="10" cellspacing="0">
    <tr>
        <th>Nama</th>
        <td><?= htmlspecialchars($user["nama"] ?? "") ?></td>
    </tr>
    <tr>
        <th>Email</th>
        <td><?= htmlspecialchars($user["email"] ?? "") ?></td>
    </tr>
    <tr>
        <th>Role</th>
        <td><?= htmlspecialchars($user["role"] ?? "") ?></td>
    </tr>
</table>

<br>

<a href="/lab10_php_oop/auth/logout">
    Logout
</a>