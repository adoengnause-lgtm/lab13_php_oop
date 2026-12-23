<?php if (!Auth::check()): ?>
    <p>Daftar artikel dapat dilihat tanpa login. Untuk menambahkan artikel, silakan <a href="/lab10_php_oop/auth/login">login</a>.</p>
<?php endif; ?>
<meta name="csrf-token" content="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
<h2>Integrasi Artikel dengan REST API</h2>
<div id="daftar-artikel" aria-live="polite">Data akan dimuat...</div>
<?php if (Auth::check()): ?>
<hr>
<h3>Tambah Artikel</h3>
<form id="form-artikel">
    <label for="judul">Judul</label><br>
    <input type="text" id="judul" required maxlength="255"><br><br>
    <label for="isi">Isi</label><br>
    <textarea id="isi" required rows="5"></textarea><br><br>
    <button type="submit">Simpan Artikel</button>
</form>
<p id="pesan-api" aria-live="polite"></p>
<?php endif; ?>
<script src="/lab10_php_oop/assets/js/artikel-api.js" defer></script>
