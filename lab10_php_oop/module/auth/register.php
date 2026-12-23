
<?php
$db = new Database();

$errors = [];
$success = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama = trim($_POST["nama"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $konfirmasi = $_POST["konfirmasi"] ?? "";

    if ($nama === "") {
        $errors[] = "Nama wajib diisi.";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Format email tidak valid.";
    }

    if (strlen($password) < 8) {
        $errors[] = "Password minimal 8 karakter.";
    }

    if ($password !== $konfirmasi) {
        $errors[] = "Konfirmasi password tidak cocok.";
    }

    if (empty($errors)) {
        try {
            if ($db->findUserByEmail($email)) {
                $errors[] = "Email sudah terdaftar.";
            } else {
                $passwordHash = password_hash(
                    $password,
                    PASSWORD_DEFAULT
                );

                if ($db->registerUser($nama, $email, $passwordHash)) {
                    $success = "Registrasi berhasil. Silakan login.";
                } else {
                    $errors[] = "Registrasi gagal.";
                }
            }
        } catch (Throwable $e) {
            $errors[] = "Terjadi kesalahan saat registrasi.";
        }
    }
}
?>

<h2>Registrasi Pengguna</h2>

<?php if (!empty($success)): ?>
    <p style="color: green;">
        <?= htmlspecialchars($success) ?>
    </p>
<?php endif; ?>

<?php foreach ($errors as $error): ?>
    <p style="color: red;">
        <?= htmlspecialchars($error) ?>
    </p>
<?php endforeach; ?>

<form method="POST">
    <label>Nama</label><br>
    <input type="text" name="nama" required><br><br>

    <label>Email</label><br>
    <input type="email" name="email" required><br><br>

    <label>Password</label><br>
    <input type="password" name="password" required><br><br>

    <label>Konfirmasi Password</label><br>
    <input type="password" name="konfirmasi" required><br><br>

    <button type="submit">Daftar</button>
</form>
