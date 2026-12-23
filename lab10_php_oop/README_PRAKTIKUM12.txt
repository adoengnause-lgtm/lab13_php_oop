PRAKTIKUM 12 - INTEGRASI API REST JSON FETCH/AJAX

1. Pastikan folder project berada di htdocs/lab10_php_oop.
2. Pastikan Apache dan MySQL aktif. Database mengikuti config.php (default: latihan_oop).
3. Buka phpMyAdmin, pilih database latihan_oop, lalu impor database_praktikum12.sql.
   File SQL hanya membuat tabel artikel; tabel users Praktikum 11 tidak diubah.
4. Login melalui /lab10_php_oop/auth/login.
5. Buka /lab10_php_oop/artikel/api-demo.
6. Endpoint GET: /lab10_php_oop/api/artikel.php
   POST: /lab10_php_oop/api/artikel.php (login + X-CSRF-Token)
   PUT/PATCH/DELETE: /lab10_php_oop/api/artikel.php?id=ID (login + X-CSRF-Token)
7. Untuk pengujian Network, buka DevTools > Network.

Catatan: URL /lab10_php_oop mengikuti nama folder project. Jika folder diganti, sesuaikan URL di assets/js/artikel-api.js, template/header.php, template/sidebar.php, dan Auth.php.
