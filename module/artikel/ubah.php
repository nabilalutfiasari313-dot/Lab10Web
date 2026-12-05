<?php
$id = (int) ($_GET["id"] ?? $_POST["id"] ?? 0);
$db = new Database();
$artikel = $id > 0 ? $db->getArtikelById($id) : null;

if (!$artikel) {
    $db->close();
    echo "<h2>Ubah Artikel</h2>";
    echo "<p>Data artikel tidak ditemukan.</p>";
    echo '<p><a href="/lab10_php_oop/artikel/index">Kembali ke Daftar Artikel</a></p>';
    return;
}

$pesan = "";
$judul = $artikel["judul"];
$isi   = $artikel["isi"];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $judul = trim($_POST["judul"] ?? "");
    $isi   = trim($_POST["isi"] ?? "");

    if ($judul === "" || $isi === "") {
        $pesan = "Judul dan isi artikel wajib diisi.";
    } else {
        if ($db->updateArtikel($id, $judul, $isi)) {
            $pesan = "Artikel berhasil diperbarui.";
        } else {
            $pesan = "Gagal memperbarui artikel.";
        }
    }
}

$db->close();

$form = new Form("/lab10_php_oop/artikel/ubah?id=" . urlencode((string) $id), "Update Artikel");
$form->addField("judul", "Judul", "text", [], true, $judul);
$form->addField("isi", "Isi", "textarea", [], true, $isi);
?>

<h2>Ubah Artikel</h2>

<?php if ($pesan !== ""): ?>
    <p><strong><?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?></strong></p>
<?php endif; ?>

<?php $form->displayForm(); ?>

<p><a href="/lab10_php_oop/artikel/index">Kembali ke Daftar Artikel</a></p>