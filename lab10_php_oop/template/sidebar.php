
<nav>
    <h3>Menu Utama</h3>

    <p><strong>Modul Artikel</strong></p>
    <a href="/lab10_php_oop/artikel/index">Daftar Artikel</a><br>
    <a href="/lab10_php_oop/artikel/api-demo">Demo REST API</a>

    <?php if (Auth::check()): ?>
        <a href="/lab10_php_oop/artikel/tambah">
            Tambah Artikel
        </a>
    <?php endif; ?>

    <hr>

    <p><strong>Modul Pengguna</strong></p>
    <a href="/lab10_php_oop/user/index">
        Daftar Pengguna
    </a>

    <?php if (Auth::check()): ?>
        <a href="/lab10_php_oop/user/tambah">
            Tambah Pengguna
        </a>
    <?php endif; ?>

    <hr>

    <p><strong>Autentikasi</strong></p>

    <?php if (Auth::check()): ?>
        <a href="/lab10_php_oop/dashboard/index">
            Dashboard
        </a>

        <a href="/lab10_php_oop/auth/logout">
            Logout
        </a>
    <?php else: ?>
        <a href="/lab10_php_oop/auth/login">
            Login
        </a>

        <a href="/lab10_php_oop/auth/register">
            Register
        </a>
    <?php endif; ?>
</nav>