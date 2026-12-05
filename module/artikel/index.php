<?php
$db = new Database();

$pesan = "";
if (isset($_GET["hapus"])) {
    $idHapus = (int) $_GET["hapus"];
    if ($db->deleteArtikel($idHapus)) {
        $pesan = "Artikel berhasil dihapus.";
    } else {
        $pesan = "Gagal menghapus artikel.";
    }
}

$daftarArtikel = $db->getAllArtikel();
$db->close();
?>

<h2>Daftar Artikel</h2>

<?php if ($pesan !== ""): ?>
    <p><strong><?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?></strong></p>
<?php endif; ?>

<p><a href="/lab10_php_oop/artikel/tambah">+ Tambah Artikel</a></p>

<table border="1" cellpadding="8" cellspacing="0" width="100%">
    <thead>
        <tr>
            <th>No</th>
            <th>Judul</th>
            <th>Isi</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($daftarArtikel)): ?>
            <tr>
                <td colspan="4">Belum ada artikel tersimpan.</td>
            </tr>
        <?php else: ?>
            <?php foreach ($daftarArtikel as $i => $art): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td><?= htmlspecialchars($art["judul"], ENT_QUOTES, "UTF-8") ?></td>
                    <td><?= nl2br(htmlspecialchars($art["isi"], ENT_QUOTES, "UTF-8")) ?></td>
                    <td>
                        <a href="/lab10_php_oop/artikel/ubah?id=<?= urlencode((string) $art["id"]) ?>">Ubah</a> |
                        <a href="/lab10_php_oop/artikel/index?hapus=<?= urlencode((string) $art["id"]) ?>" onclick="return confirm('Yakin hapus artikel ini?')">Hapus</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>