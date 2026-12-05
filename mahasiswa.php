<?php
class Mahasiswa
{
    private $nim;
    private $nama;
    private $programStudi;

    public function __construct($nim, $nama, $programStudi)
    {
        $this->nim          = $nim;
        $this->nama         = $nama;
        $this->programStudi = $programStudi;
    }

    public function ubahProgramStudi($prodiBaru)
    {
        $this->programStudi = $prodiBaru;
    }

    public function tampilkanData()
    {
        echo "NIM: " . htmlspecialchars($this->nim, ENT_QUOTES, "UTF-8") . "<br>";
        echo "Nama: " . htmlspecialchars($this->nama, ENT_QUOTES, "UTF-8") . "<br>";
        echo "Program Studi: " . htmlspecialchars($this->programStudi, ENT_QUOTES, "UTF-8") . "<br><br>";
    }
}

$mhs1 = new Mahasiswa("312510001", "Nabila Lutfia Sari", "Teknik Informatika");
$mhs2 = new Mahasiswa("312510002", "Bima Saputra", "Sistem Informasi");
$mhs3 = new Mahasiswa("312510003", "Citra Dewi", "Teknik Industri");

echo "<h3>Data Awal Mahasiswa</h3>";
$mhs1->tampilkanData();
$mhs2->tampilkanData();
$mhs3->tampilkanData();

$mhs2->ubahProgramStudi("Teknik Informatika");

echo "<h3>Setelah Mahasiswa Kedua Mengubah Program Studi</h3>";
$mhs1->tampilkanData();
$mhs2->tampilkanData();
$mhs3->tampilkanData();