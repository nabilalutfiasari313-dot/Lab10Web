# LAPORAN PRAKTIKUM PEMROGRAMAN WEB

## Modul 10: PHP OOP, Arsitektur Modular, dan Integrasi Database MySQL

| Informasi | Keterangan |
| :--- | :--- |
| **Nama** | Nabila Lutfia Sari |
| **NIM** | 312510040 |
| **Program Studi** | Teknik Informatika |
| **Universitas** | Universitas Pelita Bangsa |
| **Repositori / Modul** | `Lab10Web` — PHP OOP, Routing Modular, & CRUD Database |
| **Lingkungan** | XAMPP (Apache & MySQL/MariaDB), PHP, Visual Studio Code |

---

## 1. Tujuan Praktikum

1. Memahami penerapan konsep dasar PHP OOP (*class, object, constructor, method*, hak akses `public`/`private`/`protected`, serta `$this`).
2. Menyusun struktur aplikasi web secara **modular** dengan memisahkan komponen layout (`template/`), *front controller* (`index.php`), aturan *rewrite* URL (`.htaccess`), *whitelist route*, dan modul fitur (`module/`).
3. Membangun koneksi database MySQL dan mengimplementasikan operasi **CRUD** (*Create, Read, Update, Delete*) menggunakan *prepared statement* untuk keamanan data.
4. Menguji alur kerja aplikasi secara menyeluruh serta menangani berbagai kendala umum saat pengembangan dan *debugging*.

---

## 2. Dasar Teori Singkat

* **Class dan Object:** *Class* merupakan cetak biru (*blueprint*) yang mendefinisikan properti dan *method*, sedangkan *object* adalah instansiasi nyata dari *class* tersebut menggunakan kata kunci `new`.
* **Constructor (`__construct`):** *Method* khusus yang dijalankan secara otomatis saat *object* diinstansiasi untuk melakukan inisialisasi awal, seperti menyiapkan konfigurasi dan membuka koneksi database.
* **Hak Akses (`public`, `private`, `protected`):** Mengatur visibilitas properti dan *method* agar enkapsulasi data terjaga.
* **Prepared Statement:** Teknik eksekusi query SQL yang memisahkan struktur perintah SQL dari nilai input pengguna guna mencegah risiko *SQL Injection*.
* **Front Controller & Routing Modular:** `.htaccess` meneruskan URL ke `index.php` sebagai *front controller*, yang kemudian memeriksa rute pada *whitelist* sebelum memuat *template* dan modul yang sesuai.

---

## 3. Perancangan Sistem & Struktur Folder

### 3.1 Struktur Direktori Proyek (`Lab10Web`)

```text
Lab10Web/
├── class/
│   ├── Database.php          # Koneksi database & method query/CRUD
│   ├── Form.php              # Pembangun elemen form HTML dinamis
│   └── Mobil.php             # Contoh class OOP pada latihan modul
├── config/
│   └── config.php            # Konfigurasi koneksi database (terpisah dari class Database)
├── module/
│   ├── artikel/              # Modul artikel (index, tambah, ubah, hapus)
│   └── kategori/             # Modul kategori (index, tambah, ubah, hapus)
├── template/
│   ├── header.php            # Bagian header layout aplikasi
│   ├── sidebar.php           # Navigasi menu samping (termasuk menu kategori)
│   └── footer.php            # Bagian footer layout aplikasi
├── screenshots/              # Dokumentasi tangkapan layar pengujian & kode
├── .htaccess                 # Aturan URL rewriting ke index.php
├── index.php                 # Front controller & routing whitelist
└── README.md                 # Dokumentasi proyek
```

### 3.2 Persiapan & Konfigurasi Database

1. Jalankan modul **Apache** dan **MySQL** pada XAMPP Control Panel.
2. Letakkan folder proyek di dalam direktori `htdocs/Lab10Web`.
3. Atur kredensial database di file `config/config.php` (`host`, `username`, `password`, dan nama database), lalu buat database dan tabel yang diperlukan melalui phpMyAdmin atau MySQL CLI:

```sql
CREATE DATABASE IF NOT EXISTS latihan_oop;
USE latihan_oop;

CREATE TABLE IF NOT EXISTS artikel (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(255) NOT NULL,
    isi TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS kategori (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_kategori VARCHAR(100) NOT NULL,
    keterangan TEXT NULL
);
```

4. Pastikan modul `mod_rewrite` aktif pada Apache agar `.htaccess` dapat mengarahkan *request* ke `index.php`.
5. Akses aplikasi melalui browser, misalnya:
   * `http://localhost/Lab10Web/artikel/index`
   * `http://localhost/Lab10Web/kategori/index`

---

## 4. Implementasi, Pengujian & Debugging

### 4.1 Ringkasan Implementasi

* **Class Library (`Mobil.php`, `Form.php`, `Database.php`):** Mengimplementasikan konsep OOP, pembuatan form dinamis, serta operasi CRUD menggunakan *prepared statement*.
* **Routing & Template:** Mengatur rute modul (`artikel` dan `kategori`) melalui *whitelist* di `index.php` (mengembalikan `404` jika rute tidak valid) serta menampilkan menu navigasi pada `sidebar.php`.

### 4.2 Hasil Pengujian Fitur CRUD & Routing

| No | Skenario / Fitur Uji | Aksi / Endpoint | Hasil Pengujian | Status |
| :---: | :--- | :--- | :--- | :---: |
| 1 | **Akses Modul Artikel** | `/Lab10Web/artikel/index` | Data tampil melalui *front controller* dan *template* modular | Berhasil |
| 2 | **Tambah & Validasi Input** | Form tambah data + tanda kutip / karakter khusus | Data tersimpan aman dengan *prepared statement* tanpa *SQL Injection* | Berhasil |
| 3 | **Ubah & Hapus Data** | Aksi ubah & hapus pada data terdaftar | Perubahan dan penghapusan data tercermin sesuai di database dan tampilan | Berhasil |
| 4 | **Modul Kategori & Sidebar** | `/Lab10Web/kategori/index` & menu *sidebar* | Navigasi kategori berfungsi dan rute tidak valid mengembalikan `404` | Berhasil |

### 4.3 Debugging & Permasalahan Umum

| Gejala | Kemungkinan Penyebab | Pemeriksaan / Perbaikan |
| :--- | :--- | :--- |
| `Class not found` | File *class* belum dimuat atau *path* salah | Periksa `require_once` dan gunakan `__DIR__` |
| `Cannot redeclare class` | *Class* dimuat berulang | Gunakan `require_once` |
| Koneksi database gagal | Konfigurasi salah atau *service* MySQL mati | Periksa `config.php` dan *service* MySQL |
| `Unknown table/column` | Skema tidak sesuai *query* | Cocokkan nama tabel dan kolom |
| Data tidak tersimpan | Validasi atau *query* gagal | Periksa `POST`, hasil `execute`, dan *error log* |
| `404` dari *router* | Rute belum terdaftar | Periksa segmen URL dan *whitelist* |
| `.htaccess` tidak bekerja | `mod_rewrite` / `RewriteBase` salah | Periksa konfigurasi Apache |
| CSS tidak tampil | *Path* aset salah | Periksa URL aset pada *browser* |

### 4.4 Kendala yang Ditemui & Solusinya

1. **Tabel / skema belum sesuai saat pengujian awal:** Menyesuaikan struktur tabel di database serta memastikan *query* dan *prepared statement* berjalan tanpa error.
2. **Penyesuaian rute & *whitelist* modular:** Memastikan seluruh rute modul yang digunakan terdaftar pada *whitelist* di `index.php` dan mengembalikan `404` untuk rute di luar daftar.
3. **Sinkronisasi tampilan & *path* aset:** Memastikan *path* file, *require_once*, dan *template* dimuat dengan benar.

---

## 5. Dokumentasi Tangkapan Layar (Screenshot)

### 5.1 Class `Mobil`

<img width="225" height="239" alt="Screenshot 2026-12-03 185414" src="https://github.com/user-attachments/assets/65409f81-11c5-4481-8e00-1d4eccbd8b83" />
<md>
<img width="308" height="377" alt="Screenshot 2026-12-03 185840" src="https://github.com/user-attachments/assets/99888ee0-f3c3-4886-a1aa-2bc000324809" />

**Penjelasan:** Implementasi *class* `Mobil` sebagai latihan dasar konsep OOP pada modul praktikum.

### 5.2 Class `Form` & Penggunaan `Form`

<img width="350" height="247" alt="Screenshot 2026-12-03 190430" src="https://github.com/user-attachments/assets/6b8cea1d-4ac9-478f-bda7-7acaed9d378c" />
<md>
<img width="340" height="237" alt="Screenshot 2026-12-03 190534" src="https://github.com/user-attachments/assets/98282716-7544-4055-8169-bde7bd9fa4ab" />

**Penjelasan:** Implementasi *class* `Form` serta penggunaannya dalam menyusun elemen form pada aplikasi.

### 5.3 Koneksi `Database` & Konfigurasi

<img width="443" height="287" alt="Screenshot 2026-12-03 190911" src="https://github.com/user-attachments/assets/94008fab-c9cb-4642-9dff-36fcb9f3b3e7" />
<md>
<img width="377" height="185" alt="Screenshot 2026-12-03 191418" src="https://github.com/user-attachments/assets/d018a946-67fd-4fcd-b09b-8483488c3862" />

**Penjelasan:** Pengaturan konfigurasi koneksi dan implementasi *class* `Database` berbasis *prepared statement*.

### 5.4 Struktur Direktori & Template

<img width="959" height="352" alt="Screenshot 2026-12-03 192725" src="https://github.com/user-attachments/assets/36467355-e138-4a66-8a07-220961c18106" />
<md>
<img width="380" height="320" alt="Screenshot 2026-12-03 193016" src="https://github.com/user-attachments/assets/be4740fa-18e2-4f94-b782-ff93fecac9e8" />

**Penjelasan:** Susunan folder proyek `Lab10Web` beserta komponen *template* (`header`, `sidebar`, `footer`).

### 5.5 Routing & Hasil Pengujian CRUD

<img width="368" height="325" alt="Screenshot 2026-12-03 194937" src="https://github.com/user-attachments/assets/0625ef3f-fdd3-4b4d-b2d8-f7b24f80680e" />
<md>
<img width="218" height="193" alt="Screenshot 2026-12-03 200510" src="https://github.com/user-attachments/assets/6e3dd413-c857-45c2-9620-aab18a96a21d" />

**Penjelasan:** Pengujian *routing* modular (`404` untuk rute tidak valid) serta operasi *Create, Read, Update,* dan *Delete* pada modul.

---

## 6. Jawaban Pertanyaan Pemahaman

1. **Jelaskan perbedaan *class* dan *object* dengan contoh.**
   * *Class* adalah cetak biru (*blueprint*) yang mendefinisikan properti dan *method*, sedangkan *object* adalah instansiasi nyata dari *class* tersebut. Contoh: `class Mobil` adalah cetak birunya, dan `$mobil1 = new Mobil();` adalah *object*-nya.

2. **Apa fungsi *constructor* dan kapan `__construct()` dijalankan?**
   * `__construct()` berfungsi untuk menginisialisasi properti atau menyiapkan resource awal (seperti membuka koneksi database) dan dijalankan secara otomatis saat *object* pertama kali diinstansiasi dengan `new`.

3. **Jelaskan perbedaan `public`, `private`, dan `protected`.**
   * `public`: dapat diakses dari mana saja (di dalam *class*, *subclass*, maupun dari luar *class*).
   * `protected`: hanya dapat diakses di dalam *class* itu sendiri dan *class* turunannya (*subclass*).
   * `private`: hanya dapat diakses di dalam *class* tempat properti atau *method* tersebut didefinisikan.

4. **Apa fungsi `$this` di dalam *method class*?** * `$this` merepresentasikan *object* aktif saat ini yang sedang memanggil *method*, sehingga digunakan untuk mengakses properti atau *method* milik *object* tersebut.

5. **Mengapa *class library* tidak langsung menghasilkan halaman ketika file *class* dibuka?**
   * Karena file *class library* hanya mendefinisikan struktur *class*, properti, dan *method* tanpa mengeksekusi tampilan halaman web secara langsung hingga diinstansiasi dan dipanggil oleh skrip aplikasi.

6. **Jelaskan alur penggunaan *class* `Form` dari membuat *object* hingga menampilkan form.**
   * *Object* `Form` dibuat dengan parameter yang dibutuhkan (seperti *action* dan *submit label*), field ditambahkan melalui *method* yang tersedia, lalu form dicetak/ditampilkan ke halaman HTML menggunakan *method* tampilan form.

7. **Apa tanggung jawab *class* `Database`?**
   * Mengelola koneksi ke database serta menyediakan *method* untuk menjalankan *query* dan operasi data (seperti *select, insert, update, delete*) secara terpusat dan aman.

8. **Mengapa konfigurasi koneksi dipisahkan dari *class* `Database`?**
   * Agar kredensial dan parameter lingkungan (seperti *host*, *user*, *password*, nama *database*) mudah diubah tanpa mengubah kode inti *class* `Database`, sekaligus memudahkan penggunaan ulang *class* di berbagai lingkungan.

9. **Apa perbedaan *module* dan *template*?**
   * *Module* berisi logika fitur dan pemrosesan data halaman (misalnya `artikel` atau `kategori`), sedangkan *template* mengatur kerangka tata letak visual halaman (seperti *header, sidebar,* dan *footer*).

10. **Apa fungsi `index.php` sebagai *front controller*?**
    * Menjadi titik masuk utama seluruh permintaan aplikasi untuk memproses *routing*, memeriksa izin/rute, memuat *template*, dan memanggil *module* yang sesuai.

11. **Bagaimana `.htaccess` meneruskan URL ke `index.php`?**
    * Dengan mengaktifkan `RewriteEngine` dan aturan `RewriteRule` agar permintaan URL yang bukan file atau direktori fisik yang ada dialihkan ke `index.php` sebagai parameter rute.

12. **Mengapa *router* perlu *whitelist* rute?**
    * Untuk membatasi akses hanya pada rute/modul yang valid dan diizinkan sehingga *request* ke rute yang tidak terdaftar dapat ditolak (misalnya dengan respons `404`) demi keamanan dan kestabilan aplikasi.

13. **Apa risiko *SQL injection* dan bagaimana *prepared statement* membantu menguranginya?**
    * *SQL injection* terjadi ketika input pengguna disisipkan langsung ke *query* SQL dan mengubah struktur perintah SQL. *Prepared statement* memisahkan struktur *query* dari data parameter sehingga input pengguna diperlakukan murni sebagai nilai data, bukan perintah SQL.

14. **Jelaskan alur *request browser* hingga konten modul ditampilkan.**
    * *Browser* mengirim *request* URL -> `.htaccess` meneruskannya ke `index.php` -> *router* memeriksa *whitelist* rute -> `index.php` memuat *template* dan *module* terkait -> *module* berinteraksi dengan `Database` (jika perlu) -> hasil *render* HTML dikirim kembali ke *browser*.

---

## 7. Kesimpulan

Praktikum Modul 10 (`Lab10Web`) mengenai PHP OOP, arsitektur modular, *routing* berbasis *whitelist*, dan operasi CRUD dengan *prepared statement* telah selesai dikerjakan dan diuji. Pemisahan tanggung jawab antara *class*, konfigurasi, *template*, *front controller*, dan *module* membuat kode lebih terstruktur, mudah dipelihara, serta lebih aman terhadap kesalahan maupun serangan seperti *SQL injection*[cite: 7].
