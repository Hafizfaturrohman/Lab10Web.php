<h2>Ubah Kategori</h2>
<?php
$id = (int)($_GET["id"] ?? 0);
$errors = [];

try {
    $db = new Database();
    $row = $db->getKategoriById($id);
    if (!$row) {
        http_response_code(404);
        echo "<p>Kategori tidak ditemukan.</p>";
        return;
    }
    $values = ["nama" => $row["nama"]];

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $values = $_POST;
        $nama = trim($_POST["nama"] ?? "");
        if ($nama === "") $errors["nama"] = "Nama kategori wajib diisi.";
        if (!$errors) {
            $db->updateKategori($id, $nama);
            flash("Kategori berhasil diubah.");
            redirect("/kategori/index");
        }
    }
} catch (Throwable $ex) {
    error_log($ex->getMessage());
    $errors["_umum"] = "Terjadi kesalahan saat memproses data.";
    $values = $values ?? [];
}

$form = new Form(BASE_URL . "/kategori/ubah?id=" . $id, "Simpan Perubahan");
$form->addField("nama", "Nama Kategori", "text", [], ["required" => true]);
$form->setValues($values);
$form->setErrors($errors);
$form->displayForm();
