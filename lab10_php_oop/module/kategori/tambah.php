<h2>Tambah Kategori</h2>
<?php
$errors = [];
$values = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $values = $_POST;
    $nama = trim($_POST["nama"] ?? "");
    if ($nama === "") $errors["nama"] = "Nama kategori wajib diisi.";

    if (!$errors) {
        try {
            $db = new Database();
            $db->insertKategori($nama);
            flash("Kategori berhasil ditambahkan.");
            redirect("/kategori/index");
        } catch (Throwable $ex) {
            error_log($ex->getMessage());
            $errors["_umum"] = "Terjadi kesalahan saat menyimpan data.";
        }
    }
}

$form = new Form("", "Simpan Kategori");
$form->addField("nama", "Nama Kategori", "text", [], ["required" => true]);
$form->setValues($values);
$form->setErrors($errors);
$form->displayForm();
