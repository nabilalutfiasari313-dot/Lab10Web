<?php
function esc($val)
{
    return htmlspecialchars((string) $val, ENT_QUOTES, "UTF-8");
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: form_input.php");
    exit;
}

$nama         = trim($_POST["nama"] ?? "");
$email        = trim($_POST["email"] ?? "");
$pass         = $_POST["pass"] ?? "";
$tglLahir     = trim($_POST["tgl_lahir"] ?? "");
$jenisKelamin = trim($_POST["jenis_kelamin"] ?? "");
$agama        = trim($_POST["agama"] ?? "");
$hobi         = $_POST["hobi"] ?? [];
$alamat       = trim($_POST["alamat"] ?? "");

$errors = [];
if ($nama === "") {
    $errors[] = "Nama lengkap wajib diisi.";
}
if ($email === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Email wajib diisi dan formatnya harus valid.";
}
if (strlen($pass) < 4) {
    $errors[] = "Password minimal 4 karakter.";
}
if ($tglLahir === "") {
    $errors[] = "Tanggal lahir wajib diisi.";
}
if ($jenisKelamin === "") {
    $errors[] = "Jenis kelamin wajib dipilih.";
}
if ($agama === "") {
    $errors[] = "Agama wajib dipilih.";
}
if ($alamat === "") {
    $errors[] = "Alamat lengkap wajib diisi.";
}
if (!is_array($hobi)) {
    $hobi = [];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Hasil Input POST</title>
</head>
<body>
    <h2>Hasil Pengiriman Data (POST)</h2>

    <?php if (!empty($errors)): ?>
        <div style="color: red;">
            <strong>Terjadi kesalahan:</strong>
            <ul>
                <?php foreach ($errors as $err): ?>
                    <li><?= esc($err) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
        <p><a href="form_input.php">Kembali ke Form</a></p>
    <?php else: ?>
        <table border="1" cellpadding="6" cellspacing="0">
            <tr><th>Nama Lengkap</th><td><?= esc($nama) ?></td></tr>
            <tr><th>Email</th><td><?= esc($email) ?></td></tr>
            <tr><th>Password</th><td><?= str_repeat("*", strlen($pass)) ?> (<?= esc(strlen($pass)) ?> karakter)</td></tr>
            <tr><th>Tanggal Lahir</th><td><?= esc($tglLahir) ?></td></tr>
            <tr><th>Jenis Kelamin</th><td><?= esc($jenisKelamin === "L" ? "Laki-laki" : "Perempuan") ?></td></tr>
            <tr><th>Agama</th><td><?= esc($agama) ?></td></tr>
            <tr>
                <th>Hobi</th>
                <td>
                    <?php if (empty($hobi)): ?>
                        <em>Tidak memilih hobi</em>
                    <?php else: ?>
                        <?= esc(implode(", ", $hobi)) ?>
                    <?php endif; ?>
                </td>
            </tr>
            <tr><th>Alamat Lengkap</th><td><?= nl2br(esc($alamat)) ?></td></tr>
        </table>
        <p><a href="form_input.php">Input Data Lagi</a></p>
    <?php endif; ?>
</body>
</html>