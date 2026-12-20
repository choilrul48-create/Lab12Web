<?php
session_start();

require_once __DIR__ . "/class/Database.php";
require_once __DIR__ . "/class/Form.php";
require_once __DIR__ . "/class/Auth.php";

$path = $_SERVER["PATH_INFO"] ?? "/artikel/index";
$segments = array_values(array_filter(explode("/", trim($path, "/"))));

$module = $segments[0] ?? "artikel";
$page   = $segments[1] ?? "index";
$routeKey = $module . "/" . $page;

// Whitelist route
$routes = [
    "artikel/index"   => __DIR__ . "/module/artikel/index.php",
    "artikel/tambah"  => __DIR__ . "/module/artikel/tambah.php",
    "artikel/ubah"    => __DIR__ . "/module/artikel/ubah.php",
    "artikel/hapus"   => __DIR__ . "/module/artikel/hapus.php",
    "auth/register"   => __DIR__ . "/module/auth/register.php",
    "auth/login"      => __DIR__ . "/module/auth/login.php",
    "auth/logout"     => __DIR__ . "/module/auth/logout.php",
    "dashboard/index" => __DIR__ . "/module/dashboard/index.php"
];

// Route yang wajib login
$protectedRoutes = [
    "dashboard/index",
    "artikel/tambah",
    "artikel/ubah",
    "artikel/hapus"
];

if (in_array($routeKey, $protectedRoutes, true)) {
    Auth::requireLogin();
}

// Hapus data hanya untuk admin
if ($routeKey === "artikel/hapus") {
    Auth::requireRole("admin");
}

// Output modul ditampung dulu agar header("Location: ...") di modul tetap bisa jalan
ob_start();
if (isset($routes[$routeKey])) {
    require $routes[$routeKey];
} else {
    http_response_code(404);
    echo "<h2>404 - Modul atau halaman tidak ditemukan</h2>";
}
$content = ob_get_clean();

include __DIR__ . "/template/header.php";
echo $content;
include __DIR__ . "/template/footer.php";
