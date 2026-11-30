<h2>Daftar Artikel</h2>
<?php
try {
    $db = new Database();
    $artikel = $db->getArtikel();
} catch (Throwable $ex) {
    error_log($ex->getMessage());
    echo "<p>Gagal memuat data artikel.</p>";
    return;
}
?>
<p><a href="<?= BASE_URL ?>/artikel/tambah">Tambah Artikel</a></p>
<?php if (!$artikel): ?>
    <p>Belum ada artikel.</p>
<?php else: ?>
<table>
    <tr><th>No</th><th>Judul</th><th>Kategori</th><th>Status</th><th>Tag</th><th>Aksi</th></tr>
    <?php foreach ($artikel as $i => $a): ?>
    <tr>
        <td><?= $i + 1 ?></td>
        <td><?= e($a["judul"]) ?></td>
        <td><?= e($a["kategori"] ?? "-") ?></td>
        <td><?= e($a["status"]) ?></td>
        <td><?= e($a["tag"]) ?></td>
        <td>
            <a href="<?= BASE_URL ?>/artikel/ubah?id=<?= (int)$a["id"] ?>">Ubah</a>
            <form class="inline" method="post" action="<?= BASE_URL ?>/artikel/hapus"
                  onsubmit="return confirm('Hapus artikel ini?')">
                <input type="hidden" name="id" value="<?= (int)$a["id"] ?>">
                <button type="submit">Hapus</button>
            </form>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
<?php endif; ?>
