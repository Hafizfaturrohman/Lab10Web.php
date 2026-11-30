<h2>Ubah Artikel</h2>
<?php
$id = (int)($_GET["id"] ?? 0);
$errors = [];

try {
    $db = new Database();
    $row = $db->getArtikelById($id);
    if (!$row) {
        http_response_code(404);
        echo "<p>Artikel tidak ditemukan.</p>";
        return;
    }

    $kategori = [];
    foreach ($db->getKategori() as $k) $kategori[$k["id"]] = $k["nama"];

    $values = [
        "judul"    => $row["judul"],
        "kategori" => $row["kategori_id"],
        "status"   => $row["status"],
        "tag"      => $row["tag"] === "" ? [] : explode(",", $row["tag"]),
        "isi"      => $row["isi"],
    ];

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $values = $_POST;
        $judul  = trim($_POST["judul"] ?? "");
        $isi    = trim($_POST["isi"] ?? "");
        $katId  = (int)($_POST["kategori"] ?? 0);
        $status = $_POST["status"] ?? "";
        $tag    = implode(",", array_intersect((array)($_POST["tag"] ?? []), array_keys($daftarTag)));

        if ($judul === "")                  $errors["judul"] = "Judul wajib diisi.";
        if (!isset($kategori[$katId]))      $errors["kategori"] = "Pilih kategori yang valid.";
        if (!isset($daftarStatus[$status])) $errors["status"] = "Pilih status.";
        if ($isi === "")                    $errors["isi"] = "Isi artikel wajib diisi.";

        if (!$errors) {
            $db->updateArtikel($id, $judul, $katId, $status, $tag, $isi);
            flash("Artikel berhasil diubah.");
            redirect("/artikel/index");
        }
    }
} catch (Throwable $ex) {
    error_log($ex->getMessage());
    $errors["_umum"] = "Terjadi kesalahan saat memproses data.";
    $kategori = $kategori ?? [];
    $values = $values ?? [];
}

$form = new Form(BASE_URL . "/artikel/ubah?id=" . $id, "Simpan Perubahan");
$form->addField("judul", "Judul", "text", [], ["required" => true]);
$form->addField("kategori", "Kategori", "select", $kategori);
$form->addField("status", "Status", "radio", $daftarStatus);
$form->addField("tag", "Tag", "checkbox", $daftarTag);
$form->addField("isi", "Isi", "textarea");
$form->setValues($values);
$form->setErrors($errors);
$form->displayForm();
