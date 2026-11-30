<h2>Tambah Artikel</h2>
<?php
$errors = [];
$values = ["status" => "draft"];

try {
    $db = new Database();
    $kategori = [];
    foreach ($db->getKategori() as $k) $kategori[$k["id"]] = $k["nama"];

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $values = $_POST;
        $judul  = trim($_POST["judul"] ?? "");
        $isi    = trim($_POST["isi"] ?? "");
        $katId  = (int)($_POST["kategori"] ?? 0);
        $status = $_POST["status"] ?? "";
        $tag    = implode(",", array_intersect((array)($_POST["tag"] ?? []), array_keys($daftarTag)));

        if ($judul === "")                          $errors["judul"] = "Judul wajib diisi.";
        if (!isset($kategori[$katId]))              $errors["kategori"] = "Pilih kategori yang valid.";
        if (!isset($daftarStatus[$status]))         $errors["status"] = "Pilih status.";
        if ($isi === "")                            $errors["isi"] = "Isi artikel wajib diisi.";

        if (!$errors) {
            $db->insertArtikel($judul, $katId, $status, $tag, $isi);
            flash("Artikel berhasil ditambahkan.");
            redirect("/artikel/index");
        }
    }
} catch (Throwable $ex) {
    error_log($ex->getMessage());
    $errors["_umum"] = "Terjadi kesalahan saat memproses data.";
    $kategori = $kategori ?? [];
}

$form = new Form("", "Simpan Artikel");
$form->addField("judul", "Judul", "text", [], ["required" => true]);
$form->addField("kategori", "Kategori", "select", $kategori);
$form->addField("status", "Status", "radio", $daftarStatus);
$form->addField("tag", "Tag", "checkbox", $daftarTag);
$form->addField("isi", "Isi", "textarea");
$form->setValues($values);
$form->setErrors($errors);
$form->displayForm();
