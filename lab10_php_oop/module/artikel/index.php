<?php
$baseUrl = rtrim(dirname($_SERVER['SCRIPT_NAME'] ?? '/lab10_php_oop/index.php'), '/\\');
if ($baseUrl === '.' || $baseUrl === '/') {
    $baseUrl = '';
}
?>
<h2>Daftar Artikel</h2>
<p>Data artikel ditampilkan dengan pagination dan pencarian AJAX tanpa memuat ulang seluruh halaman.</p>

<div class="artikel-search">
    <label for="keyword-artikel">Cari berdasarkan judul artikel</label><br>
    <input
        type="search"
        id="keyword-artikel"
        placeholder="Ketik judul artikel..."
        autocomplete="off"
        maxlength="100"
    >
</div>

<p id="status-artikel" role="status" aria-live="polite">Memuat data artikel...</p>
<div id="daftar-artikel" aria-live="polite"></div>
<nav id="pagination-artikel" aria-label="Navigasi halaman artikel"></nav>

<?php if (Auth::check()): ?>
    <p><a href="<?= htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8') ?>/artikel/tambah">Tambah artikel</a></p>
<?php else: ?>
    <p><a href="<?= htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8') ?>/auth/login">Login untuk menambahkan artikel</a></p>
<?php endif; ?>

<script>
    window.ARTIKEL_LIST_CONFIG = {
        endpoint: <?= json_encode($baseUrl . '/api/artikel-list.php') ?>
    };
</script>
<script src="<?= htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8') ?>/assets/js/artikel-list.js" defer></script>
