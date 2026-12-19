# Praktikum 12: Integrasi REST API (PHP OOP & Fetch API)

## Identitas Mahasiswa
- **Nama:** Nabila Lutfia Sari
- **NIM:** 312510040
- **Program Studi:** Teknik Informatika
- **Mata Kuliah:** Pemrograman Web
- **Universitas:** Universitas Pelita Bangsa

---

## Tujuan Praktikum
- Mengimplementasikan endpoint REST API GET berbasis JSON untuk menampilkan data dari proyek PHP OOP modular (lab10_php_oop)[cite: 3, 4, 5].
- Membangun halaman frontend yang mengonsumsi API menggunakan Fetch API serta menangani loading state, empty state, dan error state[cite: 3, 6, 7].
- Menambahkan endpoint POST untuk membuat data baru secara asinkron tanpa memuat ulang seluruh halaman[cite: 3, 8, 9, 10].
- Mengamankan endpoint POST agar hanya dapat diakses oleh pengguna yang sudah terautentikasi ($_SESSION['user']), sekaligus memvalidasi input dan status HTTP (200, 201, 401, 422, 500)[cite: 3, 4, 10].
- Mendokumentasikan alur request/response (termasuk Network tab), kendala debugging, serta menjaga fitur CRUD dan autentikasi Praktikum 10–11 tetap berjalan[cite: 3, 4].

---

## Ringkasan & Kesesuaian Modul (Bagian 11, 13, 14)
- **Repository:** Menggunakan repository yang sama dengan Praktikum 10–11 (`lab10_php_oop`), dengan menjaga seluruh fitur CRUD dan autentikasi sebelumnya tetap berjalan.
- **Adaptasi Domain:** Endpoint API dan halaman demo diimplementasikan pada modul **artikel** (`api/artikel.php` dan `module/artikel/api-demo.php`) menggunakan `Database::getAllArtikel`, `Database::insertArtikel`, dan `Database::getLastInsertId`.
- **Pengayaan (`PUT`/`PATCH` & `DELETE`):** Belum diimplementasikan pada praktikum ini (fokus pada `GET` publik dan `POST` terproteksi session).
- **Cara Menjalankan Aplikasi:**
  1. Jalankan Apache & MySQL/MariaDB melalui XAMPP.
  2. Pastikan database dan tabel artikel sudah tersedia sesuai konfigurasi di `config.php`.
  3. Buka `http://localhost/lab10_php_oop/index.php/artikel/api-demo` untuk uji API/Fetch, atau `http://localhost/lab10_php_oop/artikel/index` untuk melihat daftar artikel.

---

## Struktur Direktori Proyek
```text
lab10_php_oop/
├── api/
│   └── artikel.php              # Endpoint REST API (GET & POST JSON)
├── assets/
│   └── js/
│       └── artikel-api.js       # Client-side Fetch API (GET & POST handler)
├── class/
│   ├── Auth.php                 # Autentikasi & kontrol hak akses
│   ├── Database.php             # Koneksi MySQLi & query artikel
│   └── Form.php                 # Helper form dinamis
├── module/
│   ├── admin/
│   │   └── kelola.php
│   ├── artikel/
│   │   ├── api-demo.php         # Halaman demo konsumsi REST API
│   │   ├── index.php            # Halaman daftar artikel
│   │   ├── tambah.php
│   │   └── ubah.php
│   ├── auth/
│   │   ├── login.php
│   │   ├── logout.php
│   │   └── register.php
│   └── dashboard/
│       └── index.php
├── screenshots/                 # Dokumentasi hasil pengujian
├── template/
│   ├── footer.php
│   ├── header.php
│   └── sidebar.php
├── .htaccess
├── config.php
├── index.php                    # Front controller & routing modular
└── README.md
```

---

## Spesifikasi Endpoint API

| Method | Endpoint | Autentikasi | Fungsi | Status Respons Utama |
| :--- | :--- | :--- | :--- | :--- |
| `GET` | `/lab10_php_oop/api/artikel.php` | Publik | Mengambil seluruh daftar artikel (JSON) | `200 OK`, `500 Internal Server Error` |
| `POST` | `/lab10_php_oop/api/artikel.php` | Wajib Login (`$_SESSION['user']`) | Menambahkan artikel baru ke database | `201 Created`, `401 Unauthorized`, `422 Unprocessable Entity`, `500` |

### 1. Mengambil Daftar Artikel (`GET`)
- **URL:** `/lab10_php_oop/api/artikel.php`
- **Akses:** Publik (tanpa login)
- **Respons Sukses (`200 OK`):**
  ```json
  {
    "success": true,
    "data": [
      {
        "id": 1,
        "judul": "Layout Modular PHP",
        "isi": "Pemisahan header, sidebar, dan footer membantu menjaga struktur halaman tetap teratur saat modul aplikasi bertambah."
      }
    ]
  }
  ```

### 2. Menambahkan Artikel Baru (`POST`)
- **URL:** `/lab10_php_oop/api/artikel.php`
- **Akses:** Terproteksi Session (`$_SESSION['user']` harus aktif)
- **Header:** `Content-Type: application/json`
- **Request Body:**
  ```json
  {
    "judul": "Uji Integrasi API Praktikum 12",
    "isi": "Menambahkan artikel baru melalui fetch POST setelah login session aktif."
  }
  ```
- **Respons Sukses (`201 Created`):**
  ```json
  {
    "success": true,
    "message": "Artikel berhasil ditambahkan.",
    "data": {
      "id": 3,
      "judul": "Uji Integrasi API Praktikum 12",
      "isi": "Menambahkan artikel baru melalui fetch POST setelah login session aktif."
    }
  }
  ```
- **Respons Gagal Belum Login (`401 Unauthorized`):**
  ```json
  {
    "success": false,
    "message": "Silakan login terlebih dahulu."
  }
  ```
- **Respons Gagal Validasi (`422 Unprocessable Entity`):**
  ```json
  {
    "success": false,
    "message": "Judul dan isi wajib diisi."
  }
  ```

---

## Pengujian & Hasil
Pengujian dilakukan pada `http://localhost/lab10_php_oop/index.php/artikel/api-demo`:
1. **GET Otomatis:** Data artikel termuat via `fetch()` tanpa reload halaman (`200 OK`).
2. **POST Tanpa Login:** Ditolak dengan `401 Unauthorized` dan pesan *"Silakan login terlebih dahulu."*
3. **POST Setelah Login:** Data tersimpan ke database (`201 Created`), daftar di `api-demo` ter-update otomatis, dan muncul di `/artikel/index`.

---

## Dokumentasi Screenshot

### 1. Respons JSON Endpoint GET /api/artikel.php

<img width="959" height="98" alt="Screenshot 2026-12-19 161524" src="https://github.com/user-attachments/assets/655aa296-68ca-4239-9818-38f36a688980" />

> **Keterangan:** Hasil akses langsung ke `localhost/lab10_php_oop/api/artikel.php` yang mengembalikan daftar artikel dalam format JSON (`success: true`)[cite: 5].

### 2. Halaman API Demo — Loading State (Fetch GET)

<img width="953" height="317" alt="Screenshot 2026-12-19 162335" src="https://github.com/user-attachments/assets/81ae5bf5-b192-4d51-80fe-63781e02b4c2" />

> **Keterangan:** Tampilan awal saat membuka halaman demo API sebelum data dari `fetch()` selesai dimuat (`Data akan dimuat...`)[cite: 6].

### 3. Halaman API Demo — Hasil Load Data GET (200 OK)

<img width="959" height="323" alt="Screenshot 2026-12-19 162836" src="https://github.com/user-attachments/assets/781dd8ea-b2e6-4ef7-b117-23133276e2a5" />

> **Keterangan:** Daftar artikel berhasil tampil dinamis di halaman API demo setelah request `GET` sukses[cite: 7].

### 4. Halaman API Demo — Form Tambah Artikel (Sebelum Input)

<img width="959" height="426" alt="Screenshot 2026-12-19 164327" src="https://github.com/user-attachments/assets/2c225c4e-0d45-4028-92d3-c2d5877784e9" />

> **Keterangan:** Tampilan form input `Judul` dan `Isi` pada halaman API demo sebelum diisi[cite: 8].

### 5. Pengisian Form POST Artikel pada Halaman API Demo

<img width="954" height="431" alt="Screenshot 2026-12-19 164517" src="https://github.com/user-attachments/assets/79391261-133c-497a-a965-d7148a8e9c99" />

> **Keterangan:** Contoh pengisian form `POST` (`Uji Integrasi API Praktikum...`) sebelum dikirim ke endpoint API[cite: 9].

### 6. Pengujian Keamanan POST Tanpa Login (401 Unauthorized)

<img width="959" height="409" alt="Screenshot 2026-12-19 164546" src="https://github.com/user-attachments/assets/8ecb4a46-19b6-4f79-b9dd-bec5e2c4a800" />

> **Keterangan:** Permintaan `POST` ditolak (`Gagal menyimpan: Silakan login terlebih dahulu.`) karena sesi login belum aktif[cite: 10].

### 7. Form Tambah Artikel CRUD (Setelah Login)

<img width="959" height="265" alt="Screenshot 2026-12-19 165048" src="https://github.com/user-attachments/assets/c75f405c-affb-4d7f-9251-7d9c71a78dd1" />

> **Keterangan:** Pengisian artikel melalui halaman `Tambah Artikel` bawaan modul CRUD setelah login[cite: 11].

### 8. Konfirmasi Simpan Artikel pada Halaman Tambah Artikel

<img width="959" height="299" alt="Screenshot 2026-12-19 165105" src="https://github.com/user-attachments/assets/d3a8b19d-15f8-4d9e-8b38-0458ec4a496e" />

> **Keterangan:** Pesan `Artikel berhasil disimpan.` setelah submit pada halaman `Tambah Artikel`[cite: 12].

### 9. Verifikasi Data Tersimpan di Halaman Daftar Artikel

<img width="956" height="279" alt="Screenshot 2026-12-19 165114" src="https://github.com/user-attachments/assets/e0194491-22be-472a-a7fb-eccdf8bf94e3" />

> **Keterangan:** Tabel `Daftar Artikel` menampilkan data yang sudah tersimpan termasuk `Uji Integrasi API Praktikum 12`[cite: 13].
---

## Kendala & Langkah Debugging
- **Method selain `GET` ditolak di awal:** `api/artikel.php` sempat mengembalikan `405` sebelum handler `POST` ditambahkan; diperbaiki dengan pengecekan `$_SERVER['REQUEST_METHOD']` dan validasi `$_SESSION['user']`.
- **Sinkronisasi session & daftar:** Memastikan `fetch()` `POST` memakai `credentials: 'same-origin'` dan memanggil ulang `loadArtikel()` setelah respons `201`.

---

## Pertanyaan Pemahaman (Bagian 12)
1. **Perbedaan API dan REST API:** API adalah antarmuka komunikasi antar-perangkat lunak; REST API adalah gaya arsitektur API berbasis HTTP (stateless, resource-based, umumnya JSON).

2. **Fungsi endpoint:** Alamat URL spesifik tempat klien mengirim request dan menerima respons dari server.

3. **Perbedaan `GET`, `POST`, `PUT`/`PATCH`, dan `DELETE`:** `GET` membaca data, `POST` membuat data baru, `PUT`/`PATCH` memperbarui data (menyeluruh/sebagian), `DELETE` menghapus data.

4. **Alasan API sering memakai JSON:** Ringan, mudah dibaca, dan mudah diproses di JavaScript/Fetch.

5. **Perbedaan JSON dan `form-urlencoded`:** JSON membawa struktur data bertipe/bersarang di body mentah; `form-urlencoded` mengirim pasangan `key=value` ala form HTML.

6. **Kenapa `response.ok` perlu dicek:** `fetch()` tidak otomatis melempar error untuk status `4xx`/`5xx`, sehingga `response.ok` perlu diperiksa sebelum memakai data.

7. **Fungsi `JSON.stringify()` dan `response.json()`:** `JSON.stringify()` mengubah objek JS menjadi string JSON untuk dikirim; `response.json()` mengurai body JSON menjadi objek JS.

8. **Kenapa `POST` harus divalidasi di server:** Input klien bisa dimanipulasi, jadi autentikasi, kelengkapan field, dan aturan data wajib dicek ulang di backend.

9. **Kenapa session cookie perlu mempertimbangkan CSRF:** Cookie dikirim otomatis oleh browser lintas permintaan, sehingga perlu perlindungan seperti `SameSite`, validasi origin, atau CSRF token.

10. **Perbedaan `401`, `403`, `404`, dan `500`:** `401` belum terautentikasi, `403` terautentikasi tetapi tidak berwenang, `404` endpoint/resource tidak ditemukan, `500` kesalahan internal server.

---

## Kesimpulan
Integrasi REST API GET dan POST pada lab10_php_oop berhasil dijalankan dengan alur data yang konsisten antara database, endpoint JSON, dan antarmuka Fetch API[cite: 3, 4, 5, 7, 13]. Proteksi sesi pada POST terbukti menolak permintaan saat belum login (401 Unauthorized) dan menerima data setelah autentikasi aktif, sehingga data baru tersimpan permanen dan tampil pada daftar artikel tanpa mengganggu modul CRUD sebelumnya[cite: 3, 4, 10, 12, 13].

---

# Praktikum 11 — Autentikasi, Role-Based Access Control (RBAC), & Keamanan Session (`lab10_php_oop`)

## Identitas Praktikan
- **Nama:** Nabila Lutfia Sari
- **NIM:** 312510040
- **Mata Kuliah:** Pemrograman Web
- **Topik:** Autentikasi (Login, Register, Logout), Role-Based Access Control (RBAC), Proteksi Route, dan Manajemen Session Berbasis PHP OOP

---

## Tujuan Praktikum
- Memahami autentikasi, otorisasi, session, dan cookie.
- Mengembangkan registrasi pengguna dengan password hash.
- Mengimplementasikan login, logout, dan verifikasi password.
- Mengelola session PHP dan membatasi akses route berdasarkan status login/role.
- Mengintegrasikan fitur autentikasi dengan Database, router, module, dan template Praktikum 10.

---

## Ringkasan Fitur & Arsitektur Aplikasi
Aplikasi modular berbasis **PHP OOP** ini dilengkapi fitur autentikasi pengguna, pembatasan hak akses berdasarkan peran (`user` dan `admin`), serta *routing* terpusat melalui `index.php` dan aturan `.htaccess`:
- **Registrasi & Login:** Menggunakan `password_hash()` saat menyimpan password ke database dan `password_verify()` saat memverifikasi kredensial saat login.
- **Manajemen Session (`$_SESSION`):** Menyimpan status login dan data pengguna aktif (termasuk `role`), serta menghancurkan *session* saat *logout*.
- **Proteksi Route & RBAC:** Route privat/terproteksi memeriksa status login sebelum menampilkan halaman, sedangkan route khusus admin membatasi akses hanya untuk pengguna dengan `role = admin`. Perubahan `role` pada tabel `users` memerlukan *logout* dan *login* ulang agar nilai *session* diperbarui.

---

## Struktur Direktori Project

```text
lab10_php_oop/
├── class/
│   ├── Auth.php
│   ├── Database.php
│   └── Form.php
├── module/
│   ├── admin/
│   │   └── kelola.php
│   ├── artikel/
│   │   ├── index.php
│   │   ├── tambah.php
│   │   └── ubah.php
│   ├── auth/
│   │   ├── login.php
│   │   ├── logout.php
│   │   └── register.php
│   └── dashboard/
│       └── index.php
├── screenshots/
├── template/
│   ├── footer.php
│   ├── header.php
│   └── sidebar.php
├── .htaccess
├── config.php
├── form_input.php
├── hash.php
├── index.php
├── mahasiswa.php
├── mobil.php
├── proses_post.php
├── README.md
├── tambah_user.php
└── test_db.php
```

---

## Konfigurasi Database & Perubahan Skema Tabel `users`

### 1. Konfigurasi Koneksi Database
Pengaturan koneksi database dikelola pada file konfigurasi/kelas database (`config.php` dan `class/Database.php`) menggunakan ekstensi MySQLi/PDO di lingkungan lokal XAMPP (`localhost`). Pastikan layanan **Apache** dan **MySQL** aktif sebelum menjalankan aplikasi.

### 2. Perubahan Skema Tabel `users`
Kolom password pada tabel `users` menggunakan tipe `VARCHAR(255)` (bukan `VARCHAR(32)` atau panjang terbatas lainnya) agar mampu menampung hasil *hash* panjang dan aman dari `password_hash()` (seperti algoritma `PASSWORD_DEFAULT` / bcrypt).

```sql
CREATE TABLE IF NOT EXISTS users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('user', 'admin') NOT NULL DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

---

## Daftar Route Utama

| Route / Path | Akses / Proteksi | Fungsi |
| :--- | :--- | :--- |
| `/auth/register` | Publik (Guest) | Form dan proses pendaftaran akun baru (`role` default `user`). |
| `/auth/login` | Publik (Guest) | Form dan proses autentikasi login pengguna. |
| `/auth/logout` | Terautentikasi | Menghapus *session* pengguna dan mengarahkan kembali ke halaman login. |
| `/dashboard/index` | Terproteksi (Wajib Login) | Halaman dashboard setelah berhasil login; mengalihkan ke login jika belum login. |
| `/artikel/index` | Terproteksi (Wajib Login) | Menampilkan daftar artikel. |
| `/artikel/tambah` | Terproteksi (Wajib Login) | Form dan proses penambahan artikel baru. |
| `/artikel/ubah` | Terproteksi (Wajib Login) | Form dan proses pengubahan data artikel. |
| `/admin/kelola` | Terproteksi + Role `admin` | Halaman khusus pengelolaan data admin; ditolak/diblokir untuk role `user`. |

---

## Akun Uji (Tanpa Password Asli)

> Catatan keamanan: Password asli tidak dicantumkan di dokumentasi. Gunakan kredensial akun uji masing-masing saat pengujian lokal.

| Email Akun Uji | Role Awal / Uji | Keterangan Penggunaan |
| :--- | :--- | :--- |
| `user_uji@example.com` | `user` | Menguji registrasi, login/logout, menu standar, dan penolakan akses `/admin/kelola`. |
| `admin_uji@example.com` | `admin` | Menguji akses menu **Kelola Admin** dan halaman `/admin/kelola` (setelah update `role` di tabel `users` dan login ulang). |

---

## Cara Menjalankan Aplikasi
1. Letakkan folder project `lab10_php_oop` di dalam direktori `htdocs` (XAMPP), misalnya `C:\xampp\htdocs\lab10_php_oop`.
2. Jalankan **Apache** dan **MySQL** melalui XAMPP Control Panel.
3. Buat database di phpMyAdmin dan pastikan tabel `users` sudah memiliki kolom `password_hash VARCHAR(255)` serta sesuaikan konfigurasi koneksi database pada project.
4. Buka browser dan akses `http://localhost/lab10_php_oop/auth/register` atau `http://localhost/lab10_php_oop/auth/login`.
5. Uji alur registrasi, login, akses rute terproteksi, logout, dan pengujian hak akses `user` vs `admin`.

---

## Dokumentasi Screenshot & Bukti Pengujian

Sesuaikan nama file gambar di bawah ini dengan nama file yang tersimpan di folder `screenshots/`.

1. **Struktur Direktori Project**
   - **File:** `screenshots/struktur-direktori.png`
   - **Maksud:** Memperlihatkan susunan folder (`class/`, `module/`, `screenshots/`, `template/`) dan file utama (`index.php`, `.htaccess`, `README.md`) di panel Explorer VS Code.
  
    <img width="103" height="401" alt="Screenshot 2026-12-12 150546" src="https://github.com/user-attachments/assets/ba6133a4-3a4c-4889-ad28-75c50ce21513" />


2. **Halaman Registrasi Pengguna**
   - **File:** `screenshots/halaman-registrasi.png`
   - **Maksud:** Menampilkan form registrasi (`Nama`, `Email`, `Password`, `Konfirmasi Password`, tombol `Daftar`) pada URL `localhost/lab10_php_oop/auth/register`.

     <img width="959" height="174" alt="Screenshot 2026-12-12 145644" src="https://github.com/user-attachments/assets/b14f43ee-730e-40df-8353-9bdc2a2752ca" />


3. **Penyimpanan Hash Password di Database (`users`)**
   - **File:** `screenshots/db-password-hash.png`
   - **Maksud:** Membuktikan bahwa password pengguna tersimpan dalam bentuk *hash* aman (`password_hash()`) di tabel `users` pada phpMyAdmin, bukan *plain text*.
  
     <img width="439" height="98" alt="Screenshot 2026-12-12 150846" src="https://github.com/user-attachments/assets/563684c9-94cd-45d0-aa7f-b6332690614d" />


4. **Halaman Login**
   - **File:** `screenshots/halaman-login.png`
   - **Maksud:** Menampilkan form login (`Email`, `Password`, tombol `Login`) pada URL `localhost/lab10_php_oop/auth/login`.

     <img width="956" height="182" alt="Screenshot 2026-12-12 150751" src="https://github.com/user-attachments/assets/a899190a-4946-459c-abbd-84639aa293b3" />


5. **Halaman Dashboard (Setelah Login)**
   - **File:** `screenshots/halaman-dashboard.png`
   - **Maksud:** Menampilkan halaman dashboard setelah pengguna berhasil terautentikasi beserta navigasi menu sesuai *session*.

     <img width="958" height="176" alt="Screenshot 2026-12-12 150810" src="https://github.com/user-attachments/assets/3d2ae5a0-c456-49f2-bdc1-73d9dda9bcb7" />
     <br>
     <img width="959" height="178" alt="Screenshot 2026-12-12 150909" src="https://github.com/user-attachments/assets/e3600520-3939-4c88-b9b8-1ba5be00e7b5" />


6. **Logout & Akses Dashboard Tanpa Login (Teralihkan / Terblokir)**
   - **File:** `screenshots/akses-dashboard-tanpa-login.png`
   - **Maksud:** Membuktikan bahwa setelah *logout* (atau saat belum login), percobaan mengakses `localhost/lab10_php_oop/dashboard/index` diblokir/dialihkan kembali ke halaman login.
     <img width="958" height="179" alt="Screenshot 2026-12-12 142400" src="https://github.com/user-attachments/assets/7728e14a-9fd4-476a-a903-61fc80e339bf" />


7. **Pengujian Role — Akses Ditolak untuk Role `user`**
   - **File:** `screenshots/role-user-ditolak.png`
   - **Maksud:** Membuktikan bahwa pengguna dengan `role = user` tidak memiliki akses ke route khusus admin (`/admin/kelola`) dan tidak melihat menu admin yang seharusnya khusus `admin`.
     
     <img width="959" height="176" alt="Screenshot 2026-12-12 145211" src="https://github.com/user-attachments/assets/f6d60979-9c6f-4d63-8782-4ef8fdfeff97" />


8. **Pengujian Role — Akses Berhasil untuk Role `admin`**
   - **File:** `screenshots/role-admin-berhasil.png`
   - **Maksud:** Membuktikan bahwa setelah `role` diubah menjadi `admin` di tabel `users` dan pengguna melakukan *logout* lalu *login* ulang, menu **Kelola Admin** muncul dan halaman `localhost/lab10_php_oop/admin/kelola` dapat diakses.
     <img width="959" height="176" alt="Screenshot 2026-12-12 145211" src="https://github.com/user-attachments/assets/32c6f9d3-5da7-461a-848e-0dd6d827eafd" />


---

## Kendala & Solusi
1. **Perubahan `role` di database belum langsung mengubah hak akses di browser:**
   - **Kendala:** Saat nilai `role` diubah dari `user` menjadi `admin` langsung di tabel `users` pada phpMyAdmin, halaman yang sedang terbuka masih membaca hak akses lama.
   - **Solusi:** Data pengguna disimpan ke dalam `$_SESSION` pada saat login, sehingga diperlukan proses **Logout** lalu **Login kembali** agar *session* memuat data `role` terbaru dari database.
2. **Akses route terproteksi dan route admin saat status sesi berbeda:**
   - **Kendala:** Mengakses route seperti `/dashboard/index` tanpa login atau mengakses `/admin/kelola` dengan *role* `user` berisiko membocorkan halaman jika pengecekan akses tidak dilakukan secara terpusat.
   - **Solusi:** Memastikan pengecekan autentikasi (`login`) dan otorisasi (`role`) berjalan pada *router* terpusat di `index.php` sebelum merender *module* tujuan, sehingga akses tidak sah ditolak atau dialihkan ke halaman login.

---

## Pertanyaan & Jawaban Pemahaman

# Jawaban Pertanyaan Pemahaman — Praktikum 11: Autentikasi dan Manajemen Sesi PHP

## 1. Apa perbedaan autentikasi dan otorisasi?
* **Autentikasi (*Authentication*)** adalah proses memverifikasi **siapa** pengguna tersebut (misalnya mencocokkan *email*/*username* dan *password* saat *login*) untuk memastikan identitasnya sah.
* **Otorisasi (*Authorization*)** adalah proses menentukan **apa yang boleh dilakukan atau diakses** oleh pengguna yang sudah terautentikasi berdasarkan hak akses atau *role*-nya (misalnya hanya `admin` yang boleh mengakses halaman pengelolaan atau hapus data).

## 2. Mengapa password tidak boleh disimpan sebagai teks biasa?
* Jika *database* bocor atau terekspos, seluruh *password* pengguna akan langsung terbaca.
* Banyak pengguna memakai ulang *password* yang sama di berbagai layanan, sehingga kebocoran satu *database* dapat membahayakan akun mereka di situs lain.
* Karena itu, *password* harus di-hash menggunakan algoritma *hash* kriptografi yang kuat dan lambat (seperti `password_hash()` dengan `PASSWORD_DEFAULT` / bcrypt/Argon2).

## 3. Apa perbedaan `password_hash()` dan `password_verify()`?
* **`password_hash()`** digunakan saat registrasi atau ganti *password* untuk mengubah *password* teks biasa menjadi *string hash* aman (sudah menyertakan *salt* acak dan parameter algoritma di dalamnya).
* **`password_verify()`** digunakan saat *login* untuk mencocokkan *password* inputan pengguna dengan *hash* yang tersimpan di *database* secara aman terhadap *timing attack*. Tidak perlu men-hash ulang secara manual lalu membandingkan dengan `==` atau `===` karena tiap *hash* memiliki *salt* unik.

## 4. Apa fungsi `session_start()` dan mengapa dipanggil sebelum output?
* **`session_start()`** berfungsi memulai sesi baru atau melanjutkan sesi yang sudah ada berdasarkan *session ID* (biasanya lewat *cookie*), sehingga variabel `$_SESSION` dapat dibaca dan ditulis lintas *request*.
* Fungsi ini harus dipanggil **sebelum *output* apa pun** dikirim ke browser (termasuk spasi, karakter *newline*, atau *UTF-8 BOM* sebelum `<?php`) karena mekanisme sesi mengirim *header* HTTP `Set-Cookie`. Jika *output* sudah terkirim, PHP akan memunculkan peringatan *`Headers already sent`*.

## 5. Mengapa `session_regenerate_id(true)` dipanggil setelah login?
* Memanggil `session_regenerate_id(true)` mengganti *session ID* lama dengan ID baru setelah *login* berhasil dan menghapus data sesi lama (`true`), guna mencegah serangan ***session fixation***.
* Dengan begitu, *session ID* yang mungkin sempat diketahui penyerang sebelum pengguna *login* tidak bisa dipakai untuk mengambil alih sesi setelah pengguna berhasil masuk.

## 6. Data apa yang layak disimpan ke session?
* Data identitas dan hak akses utama yang sering dipakai di *request* berikutnya, seperti `user_id`, `name`, `email`, `role`, serta status *login* (misalnya `logged_in = true`).
* **Hindari** menyimpan data sensitif seperti *password* atau *hash password*, data rahasia/kredensial pihak ketiga, atau data berukuran terlalu besar.

## 7. Mengapa route dashboard harus diperiksa di sisi server?
* *Client* (browser/JavaScript/HTML) sepenuhnya berada di bawah kendali pengguna, sehingga *redirect* atau penyembunyian tampilan di sisi klien mudah dilewati atau dimanipulasi.
* Pemeriksaan di sisi server (pada *front controller* / *handler route* / *guard* sebelum merender halaman atau memproses aksi) menjamin akses tanpa sesi valid langsung ditolak oleh server.

## 8. Apa perbedaan menyembunyikan menu dan membatasi akses route?
* **Menyembunyikan menu** (misalnya di `sidebar.php` atau *template*) hanya mengatur antarmuka pengguna agar tautan tidak tampil bagi pengguna yang belum *login* atau tidak berhak—ini sifatnya **UX/tampilan**, bukan pengamanan.
* **Membatasi akses route** adalah **pengamanan sebenarnya** di sisi server yang mengecek status *login* dan *role* setiap kali URL/route diakses langsung, meski menunya disembunyikan atau tidak ada tautannya.

## 9. Mengapa role tidak boleh dipilih bebas saat registrasi publik?
* Jika formulir registrasi publik mengizinkan pengguna memilih *role* (misalnya `admin`), siapa pun bisa mendaftar sebagai `admin` dan mendapatkan hak akses penuh atau pengelolaan data sensitif.
* Saat registrasi publik, *role* harus ditetapkan secara paksa di sisi server ke *role* standar terendah (misalnya `user` atau `member`), sementara promosi *role* dilakukan oleh *admin* melalui fitur terpisah yang terlindungi.

## 10. Jelaskan alur login hingga dashboard ditampilkan.
1. Pengguna mengakses halaman *login* (`auth/login`), lalu mengisi *email* dan *password* dan mengirim *form* (POST).
2. Server memanggil `session_start()`, memvalidasi input, dan mencari data pengguna berdasarkan *email* di *database* menggunakan *prepared statement*.
3. Server memverifikasi *password* menggunakan `password_verify($password, $user['password_hash'])`.
4. Jika valid, server memanggil `session_regenerate_id(true)` lalu menyimpan data sesi yang diperlukan ke `$_SESSION` (misalnya `user_id`, `name`, `email`, `role`).
5. Server mengarahkan (*redirect*) pengguna ke *route* dashboard (misalnya `dashboard`).
6. Saat *request* ke *route* dashboard diproses, server memeriksa `$_SESSION` (memastikan sudah *login* dan memenuhi syarat akses), lalu memuat *view/template* dashboard beserta data pengguna dari sesi.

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
<br>
<img width="308" height="377" alt="Screenshot 2026-12-03 185840" src="https://github.com/user-attachments/assets/99888ee0-f3c3-4886-a1aa-2bc000324809" />

**Penjelasan:** Implementasi *class* `Mobil` sebagai latihan dasar konsep OOP pada modul praktikum.

### 5.2 Class `Form` & Penggunaan `Form`

<img width="350" height="247" alt="Screenshot 2026-12-03 190430" src="https://github.com/user-attachments/assets/6b8cea1d-4ac9-478f-bda7-7acaed9d378c" />
<br>
<img width="340" height="237" alt="Screenshot 2026-12-03 190534" src="https://github.com/user-attachments/assets/98282716-7544-4055-8169-bde7bd9fa4ab" />

**Penjelasan:** Implementasi *class* `Form` serta penggunaannya dalam menyusun elemen form pada aplikasi.

### 5.3 Koneksi `Database` & Konfigurasi

<img width="443" height="287" alt="Screenshot 2026-12-03 190911" src="https://github.com/user-attachments/assets/94008fab-c9cb-4642-9dff-36fcb9f3b3e7" />
<br>
<img width="377" height="185" alt="Screenshot 2026-12-03 191418" src="https://github.com/user-attachments/assets/d018a946-67fd-4fcd-b09b-8483488c3862" />

**Penjelasan:** Pengaturan konfigurasi koneksi dan implementasi *class* `Database` berbasis *prepared statement*.

### 5.4 Struktur Direktori & Template

<img width="959" height="352" alt="Screenshot 2026-12-03 192725" src="https://github.com/user-attachments/assets/36467355-e138-4a66-8a07-220961c18106" />
<br>
<img width="380" height="320" alt="Screenshot 2026-12-03 193016" src="https://github.com/user-attachments/assets/be4740fa-18e2-4f94-b782-ff93fecac9e8" />

**Penjelasan:** Susunan folder proyek `Lab10Web` beserta komponen *template* (`header`, `sidebar`, `footer`).

### 5.5 Routing & Hasil Pengujian CRUD

<img width="368" height="325" alt="Screenshot 2026-12-03 194937" src="https://github.com/user-attachments/assets/0625ef3f-fdd3-4b4d-b2d8-f7b24f80680e" />
<br>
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
