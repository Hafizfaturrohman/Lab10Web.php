<h2>Daftar Kategori</h2>
<?php
try {
    $db = new Database();
    $kategori = $db->getKategori();
} catch (Throwable $ex) {
    error_log($ex->getMessage());
    echo "<p>Gagal memuat data kategori.</p>";
    return;
}
?>
<p><a href="<?= BASE_URL ?>/kategori/tambah">Tambah Kategori</a></p>
<table>
    <tr><th>No</th><th>Nama</th><th>Aksi</th></tr>
    <?php foreach ($kategori as $i => $k): ?>
    <tr>
        <td><?= $i + 1 ?></td>
        <td><?= e($k["nama"]) ?></td>
        <td>
            <a href="<?= BASE_URL ?>/kategori/ubah?id=<?= (int)$k["id"] ?>">Ubah</a>
            <form class="inline" method="post" action="<?= BASE_URL ?>/kategori/hapus"
                  onsubmit="return confirm('Hapus kategori ini?')">
                <input type="hidden" name="id" value="<?= (int)$k["id"] ?>">
                <button type="submit">Hapus</button>
            </form>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
