<?php
require_once __DIR__ . '/class/Form.php';

$form = new Form("proses_post.php", "Kirim Data");

$form->addField("nama", "Nama Lengkap", "text", [], true);
$form->addField("email", "Email", "text", [], true);
$form->addField("pass", "Password", "password", [], true);
$form->addField("tgl_lahir", "Tanggal Lahir", "date", [], true);
$form->addField("jenis_kelamin", "Jenis Kelamin", "radio", [
    "L" => "Laki-laki",
    "P" => "Perempuan"
], true, "P");
$form->addField("agama", "Agama", "select", [
    "Islam"    => "Islam",
    "Kristen"  => "Kristen",
    "Katolik"  => "Katolik",
    "Hindu"    => "Hindu",
    "Buddha"   => "Buddha"
], true, "Islam");
$form->addField("hobi", "Hobi", "checkbox", [
    "Membaca"   => "Membaca",
    "Coding"    => "Coding",
    "Traveling" => "Traveling",
    "Memasak"   => "Memasak"
], false, ["Membaca"]);
$form->addField("alamat", "Alamat Lengkap", "textarea", [], true, "Cikarang Selatan, Bekasi");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Latihan 2 - Form Dinamis</title>
</head>
<body>
    <h2>Form Input Mahasiswa (Latihan 2)</h2>
    <?php $form->displayForm(); ?>
</body>
</html>