<?php
// ---------------------------------------------------------------------------
// Front controller. Tidak boleh ada spasi/output apa pun sebelum tag <?php ini.
// ---------------------------------------------------------------------------
$config = require __DIR__ . "/config.php";
define("BASE_URL", rtrim($config["base_url"], "/"));
unset($config);

// Cookie session tidak dapat dibaca JavaScript dan tidak dikirim lintas-situs
session_set_cookie_params([
    "httponly" => true,
    "samesite" => "Lax",
]);
session_start();

// Tampung output. header.php mencetak HTML lebih dulu daripada modul, sehingga
// tanpa buffer, header("Location: ...") di login/logout akan gagal dengan
// "Headers already sent" pada konfigurasi PHP tanpa output_buffering.
ob_start();

require_once __DIR__ . "/class/Database.php";
require_once __DIR__ . "/class/Form.php";
require_once __DIR__ . "/class/Auth.php";

$path = $_SERVER["PATH_INFO"] ?? "/artikel/index";
$segments = array_values(array_filter(
    explode("/", trim($path, "/"))
));
$module = $segments[0] ?? "artikel";
$page = $segments[1] ?? "index";
$routeKey = $module . "/" . $page;

// Whitelist route: hanya kunci di bawah ini yang dapat dijalankan.
$routes = [
    "artikel/index"   => __DIR__ . "/module/artikel/index.php",
    "artikel/tambah"  => __DIR__ . "/module/artikel/tambah.php",
    "artikel/ubah"    => __DIR__ . "/module/artikel/ubah.php",
    "artikel/hapus"   => __DIR__ . "/module/artikel/hapus.php",
    "auth/register"   => __DIR__ . "/module/auth/register.php",
    "auth/login"      => __DIR__ . "/module/auth/login.php",
    "auth/logout"     => __DIR__ . "/module/auth/logout.php",
    "dashboard/index" => __DIR__ . "/module/dashboard/index.php",
    "profil/index"    => __DIR__ . "/module/profil/index.php",
    "admin/kelola"    => __DIR__ . "/module/admin/kelola.php",
];

// Route yang mewajibkan login.
$protectedRoutes = [
    "dashboard/index",
    "profil/index",
    "artikel/tambah",
    "artikel/ubah",
    "artikel/hapus",
    "admin/kelola",
];

// Route yang mewajibkan role tertentu (selain login).
$roleRoutes = [
    "admin/kelola" => "admin",
];

if (in_array($routeKey, $protectedRoutes, true)) {
    Auth::requireLogin();
}
if (isset($roleRoutes[$routeKey])) {
    Auth::requireRole($roleRoutes[$routeKey]);
}

include __DIR__ . "/template/header.php";
if (isset($routes[$routeKey])) {
    try {
        require $routes[$routeKey];
    } catch (Throwable $e) {
        error_log($e->getMessage());
        http_response_code(500);
        echo "<h2>500 - Terjadi kesalahan pada server</h2>";
        echo "<p>Periksa konfigurasi database di config.php.</p>";
    }
} else {
    http_response_code(404);
    echo "<h2>404 - Modul atau halaman tidak ditemukan</h2>";
}
include __DIR__ . "/template/footer.php";
