<?php
require_once __DIR__ . '/class/Database.php';

$pesan = "";

try {
    $db = new Database();
    $pesan = "Koneksi database berhasil.";

    // Uji tambah data lewat form sederhana
    if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["tambah_user"])) {
        $nama  = trim($_POST["nama"] ?? "");
        $email = trim($_POST["email"] ?? "");

        if ($nama === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $pesan = "Gagal: Nama wajib diisi dan email harus valid.";
        } else {
            if ($db->insertUser($nama, $email)) {
                $pesan = "Berhasil: Data user baru ditambahkan.";
            } else {
                $pesan = "Gagal: Data user tidak tersimpan (cek apakah email sudah terdaftar).";
            }
        }
    }

    // Uji hapus data berdasarkan ID
    if (isset($_GET["hapus"])) {
        $idHapus = (int) $_GET["hapus"];
        if ($db->deleteUser($idHapus)) {
            $pesan = "Berhasil: Data user dengan ID {$idHapus} dihapus.";
        } else {
            $pesan = "Gagal: Data user tidak dapat dihapus.";
        }
    }

    $users = $db->getAllUsers();
    $db->close();
} catch (RuntimeException $e) {
    $pesan = $e->getMessage();
    $users = [];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Latihan 3 - Class Database</title>
</head>
<body>
    <h2>Pengujian Class Database (Latihan 3)</h2>
    <p><strong>Status:</strong> <?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?></p>

    <form method="POST">
        <label>Nama:</label>
        <input type="text" name="nama" required>
        <label>Email:</label>
        <input type="email" name="email" required>
        <button type="submit" name="tambah_user">Tambah User</button>
    </form>

    <h3>Daftar User</h3>
    <table border="1" cellpadding="6" cellspacing="0">
        <tr>
            <th>ID</th>
            <th>Nama</th>
            <th>Email</th>
            <th>Aksi</th>
        </tr>
        <?php if (empty($users)): ?>
            <tr><td colspan="4">Belum ada data.</td></tr>
        <?php else: ?>
            <?php foreach ($users as $u): ?>
                <tr>
                    <td><?= htmlspecialchars((string) $u["id"], ENT_QUOTES, "UTF-8") ?></td>
                    <td><?= htmlspecialchars($u["nama"], ENT_QUOTES, "UTF-8") ?></td>
                    <td><?= htmlspecialchars($u["email"], ENT_QUOTES, "UTF-8") ?></td>
                    <td>
                        <a href="?hapus=<?= urlencode((string) $u["id"]) ?>" onclick="return confirm('Hapus data ini?')">Hapus</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </table>
</body>
</html>