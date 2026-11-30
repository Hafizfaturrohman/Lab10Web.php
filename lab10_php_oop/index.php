<?php
// Front controller + router (whitelist route)
ob_start();
session_start();

$config = require __DIR__ . "/config.php";
define("BASE_URL", rtrim($config["base_url"], "/"));

require_once __DIR__ . "/class/Database.php";
require_once __DIR__ . "/class/Form.php";

// ---- helper ----
function e($v)
{
    return htmlspecialchars((string)$v, ENT_QUOTES, "UTF-8");
}

function redirect($path)
{
    ob_end_clean();
    header("Location: " . BASE_URL . $path);
    exit;
}

function flash($msg)
{
    $_SESSION["flash"] = $msg;
}

// ---- data bersama untuk modul ----
$daftarStatus = ["draft" => "Draft", "terbit" => "Terbit"];
$daftarTag    = ["PHP" => "PHP", "OOP" => "OOP", "Database" => "Database", "Web" => "Web"];

// ---- routing ----
$path     = $_SERVER["PATH_INFO"] ?? "/artikel/index";
$segments = array_values(array_filter(explode("/", trim($path, "/"))));
$module   = $segments[0] ?? "artikel";
$page     = $segments[1] ?? "index";

$routes = [
    "artikel/index"   => __DIR__ . "/module/artikel/index.php",
    "artikel/tambah"  => __DIR__ . "/module/artikel/tambah.php",
    "artikel/ubah"    => __DIR__ . "/module/artikel/ubah.php",
    "artikel/hapus"   => __DIR__ . "/module/artikel/hapus.php",
    "kategori/index"  => __DIR__ . "/module/kategori/index.php",
    "kategori/tambah" => __DIR__ . "/module/kategori/tambah.php",
    "kategori/ubah"   => __DIR__ . "/module/kategori/ubah.php",
    "kategori/hapus"  => __DIR__ . "/module/kategori/hapus.php",
];

$routeKey = $module . "/" . $page;

include __DIR__ . "/template/header.php";
if (isset($routes[$routeKey])) {
    require $routes[$routeKey];
} else {
    http_response_code(404);
    echo "<h2>404 - Modul atau halaman tidak ditemukan</h2>";
}
include __DIR__ . "/template/footer.php";
ob_end_flush();
