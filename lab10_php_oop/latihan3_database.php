<?php
// Latihan 3 - uji method read, insert, delete pada class Database
require_once __DIR__ . '/class/Database.php';
function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES, "UTF-8"); }

$pesan = "";
try {
    $db = new Database();

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        if (isset($_POST["hapus_id"])) {
            $pesan = $db->deleteUser((int)$_POST["hapus_id"])
                ? "Data berhasil dihapus." : "Data gagal dihapus.";
        } else {
            $nama  = trim($_POST["nama"] ?? "");
            $email = trim($_POST["email"] ?? "");
            if ($nama === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $pesan = "Nama wajib diisi dan email harus valid.";
            } else {
                $pesan = $db->insertUser($nama, $email)
                    ? "Data berhasil disimpan." : "Data gagal disimpan.";
            }
        }
    }
    $users = $db->getAllUsers();
} catch (Throwable $ex) {
    error_log($ex->getMessage());
    $pesan = "Terjadi kesalahan (mis. email sudah terdaftar atau database bermasalah).";
    $users = $users ?? [];
}
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Latihan 3 - Database</title></head>
<body>
<h2>Latihan 3 - Class Database</h2>
<p><strong><?= e($pesan) ?></strong></p>

<form method="post">
    Nama: <input type="text" name="nama" required>
    Email: <input type="text" name="email" required>
    <button type="submit">Tambah</button>
</form>

<h3>Daftar User</h3>
<table border="1" cellpadding="6">
<tr><th>ID</th><th>Nama</th><th>Email</th><th>Aksi</th></tr>
<?php foreach ($users as $u): ?>
<tr>
    <td><?= e($u["id"]) ?></td>
    <td><?= e($u["nama"]) ?></td>
    <td><?= e($u["email"]) ?></td>
    <td>
        <form method="post" onsubmit="return confirm('Hapus data ini?')">
            <input type="hidden" name="hapus_id" value="<?= (int)$u["id"] ?>">
            <button type="submit">Hapus</button>
        </form>
    </td>
</tr>
<?php endforeach; ?>
</table>

<h3>Mengapa input tidak boleh langsung digabung ke string SQL?</h3>
<p>Input yang digabung langsung menjadi bagian dari perintah SQL. Penyerang dapat mengirim
karakter khusus (mis. <code>' OR '1'='1</code>) untuk mengubah makna query (SQL injection),
sehingga data dapat dibaca, diubah, atau dihapus tanpa izin. Prepared statement memisahkan
struktur query dari data, sehingga nilai input selalu diperlakukan sebagai data, bukan perintah SQL.</p>
</body>
</html>
