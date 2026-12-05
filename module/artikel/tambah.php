<?php
$pesan = "";
$judul = trim($_POST["judul"] ?? "");
$isi   = trim($_POST["isi"] ?? "");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if ($judul === "" || $isi === "") {
        $pesan = "Judul dan isi artikel wajib diisi.";
    } else {
        try {
            $db = new Database();
            if ($db->insertArtikel($judul, $isi)) {
                $pesan = "Artikel berhasil disimpan.";
                $judul = "";
                $isi   = "";
            } else {
                $pesan = "Gagal menyimpan artikel.";
            }
            $db->close();
        } catch (Throwable $e) {
            error_log($e->getMessage());
            $pesan = "Terjadi kesalahan saat menyimpan artikel.";
        }
    }
}

$form = new Form("/lab10_php_oop/artikel/tambah", "Simpan Artikel");
$form->addField("judul", "Judul", "text", [], true, $judul);
$form->addField("isi", "Isi", "textarea", [], true, $isi);
?>

<h2>Tambah Artikel</h2>

<?php if ($pesan !== ""): ?>
    <p><strong><?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?></strong></p>
<?php endif; ?>

<?php $form->displayForm(); ?>

<p><a href="/lab10_php_oop/artikel/index">Kembali ke Daftar Artikel</a></p>