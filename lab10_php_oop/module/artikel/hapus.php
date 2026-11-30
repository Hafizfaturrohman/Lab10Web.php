<?php
// Hapus hanya lewat POST agar tidak terpicu oleh link/GET.
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    echo "<p>Metode tidak diizinkan.</p>";
    return;
}
try {
    $db = new Database();
    $db->deleteArtikel((int)($_POST["id"] ?? 0));
    flash("Artikel berhasil dihapus.");
} catch (Throwable $ex) {
    error_log($ex->getMessage());
    flash("Artikel gagal dihapus.");
}
redirect("/artikel/index");
