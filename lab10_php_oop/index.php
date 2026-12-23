
<?php
session_start();

require_once __DIR__ . "/class/Database.php";
require_once __DIR__ . "/class/Form.php";
require_once __DIR__ . "/class/Auth.php";

if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

$path = $_SERVER["PATH_INFO"] ?? "/artikel/index";
$segments = array_values(array_filter(explode("/", trim($path, "/"))));

$module = $segments[0] ?? "artikel";
$page = $segments[1] ?? "index";

$routes = [
    // Artikel
    "artikel/index" => __DIR__ . "/module/artikel/index.php",
    "artikel/tambah" => __DIR__ . "/module/artikel/tambah.php",
    "artikel/ubah" => __DIR__ . "/module/artikel/ubah.php",
    "artikel/api-demo" => __DIR__ . "/module/artikel/api-demo.php",

    // User
    "user/index" => __DIR__ . "/module/user/index.php",
    "user/tambah" => __DIR__ . "/module/user/tambah.php",
    "user/ubah" => __DIR__ . "/module/user/ubah.php",
    "user/hapus" => __DIR__ . "/module/user/hapus.php",

    // Autentikasi
    "auth/register" => __DIR__ . "/module/auth/register.php",
    "auth/login" => __DIR__ . "/module/auth/login.php",
    "auth/logout" => __DIR__ . "/module/auth/logout.php",

    // Dashboard
    "dashboard/index" => __DIR__ . "/module/dashboard/index.php"
];

$routeKey = $module . "/" . $page;

// Halaman yang wajib login
$protectedRoutes = [
    "dashboard/index",
    "artikel/tambah",
    "artikel/ubah",
    "user/tambah",
    "user/ubah",
    "user/hapus"
];

if (in_array($routeKey, $protectedRoutes, true)) {
    Auth::requireLogin();
}

if (isset($routes[$routeKey])) {
    include __DIR__ . "/template/header.php";

    require $routes[$routeKey];

    include __DIR__ . "/template/footer.php";
} else {
    http_response_code(404);
    echo "<h2>404 - Modul atau halaman tidak ditemukan</h2>";
}
?>