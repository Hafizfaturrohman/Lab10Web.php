<?php
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    echo "<p>Metode tidak diizinkan.</p>";
    return;
}
try {
    $db = new Database();
    $db->deleteKategori((int)($_POST["id"] ?? 0));
    flash("Kategori berhasil dihapus.");
} catch (Throwable $ex) {
    error_log($ex->getMessage());
    flash("Kategori gagal dihapus.");
}
redirect("/kategori/index");
