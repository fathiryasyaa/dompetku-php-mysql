# DompetKu — Aplikasi Catatan Keuangan Pribadi

Aplikasi web CRUD catatan keuangan pribadi berbasis **PHP Prosedural (`mysqli`)** dan **MySQL**. Proyek ini dibuat untuk memenuhi tugas **Ujian Praktikum Pemrograman Web (PTA 2026/2027)** di **Universitas Gunadarma**.

---

## Informasi Proyek

| Keterangan | Detail |
| :--- | :--- |
| **Mata Praktikum** | Pemrograman Web (PTA 2026/2027) |
| **Instansi** | Universitas Gunadarma |
| **Teknologi** | HTML5, CSS3, JavaScript, PHP Prosedural (`mysqli`), MySQL (`InnoDB`) |
| **Database** | `dompetku` |
| **Repositori** | [fathiryasyaa/dompetku-php-mysql](https://github.com/fathiryasyaa/dompetku-php-mysql) |

---

## Fitur Utama

- **Autentikasi & Multi-Akun:** Registrasi, login, logout, dan ganti kata sandi di halaman Profil menggunakan `$_SESSION`, `password_hash()`, dan `password_verify()`. Setiap transaksi dan kategori terisolasi berdasarkan `user_id`.
- **Dashboard Ringkasan:** Menampilkan sisa saldo, total pemasukan, total pengeluaran, jumlah transaksi, dan juga bar persentase perbandingan arus kas.
- **CRUD Transaksi:**
  - **Create (`tambah.php`):** Tambah pemasukan atau pengeluaran dengan pengisian kode transaksi otomatis (`TRX-xxx`) serta pilihan kategori dari dropdown maupun ketik manual (`Lainnya`).
  - **Read (`dashboard.php`):** Daftar riwayat transaksi dengan pencarian kata kunci (kode/keterangan), filter jenis dan kategori, pengurutan, serta pagination (8 data per halaman).
  - **Update (`edit.php`):** Ubah rincian transaksi yang sudah tersimpan beserta validasi kode unik per akun.
  - **Delete (`hapus.php`):** Hapus satu transaksi melalui kotak konfirmasi atau hapus banyak transaksi sekaligus (*bulk delete*).
- **Kelola Kategori (`kategori.php`):** Menambah kategori baru ke dropdown dan menghapus kategori yang belum digunakan pada transaksi mana pun.
- **Antarmuka:** Navbar atas responsif (otomatis beralih ke menu tombol di layar kecil) dengan tema gelap konsisten dan CSS terpisah per bagian.

---

## Skema Database (`dompetku`)

Skema database tersedia pada `database/database.sql` menggunakan engine **InnoDB** dengan 3 tabel utama:

1. `users` — Akun pengguna (`id`, `username`, `password`).
2. `transaksi` — Catatan pemasukan dan pengeluaran (`id`, `user_id`, `kode_transaksi`, `tanggal`, `keterangan`, `kategori`, `jenis`, `nominal`).
3. `kategori` — Daftar kategori milik masing-masing akun (`id`, `user_id`, `nama_kategori`).

Tabel `transaksi` dan `kategori` terhubung ke `users(id)` melalui `FOREIGN KEY` dengan aturan `ON DELETE CASCADE`.

---

## Struktur Direktori

```text
.
├── index.php                  # Pintu masuk awal (mengarahkan ke halaman login)
├── jalankan.bat               # Skrip menjalankan PHP built-in server di port 5000
├── autentikasi/               # Logika login, registrasi, dan logout
│   ├── login.php
│   ├── registrasi.php
│   └── logout.php
├── crud_transaksi/            # Modul CRUD transaksi
│   ├── dashboard.php
│   ├── tambah.php
│   ├── edit.php
│   └── hapus.php
├── fitur/                     # Halaman kelola kategori dan profil akun
│   ├── kategori.php
│   └── profil.php
├── tampilan/                  # Template HTML yang dipisah dari logika proses
│   ├── komponen/              # head_tema.php, navbar.php
│   ├── autentikasi/
│   ├── crud_transaksi/
│   └── fitur/
├── database/                  # Koneksi, fungsi bantu, dan skema SQL
│   ├── koneksi.php
│   └── database.sql
└── aset/                      # Aset statis frontend
    ├── css/                   # dasar.css, navbar.css, autentikasi.css, halaman.css
    ├── js/script.js
    └── gambar/bg-keuangan.jpg
```

---

## Cara Menjalankan di Lokal

### Prasyarat
- **XAMPP** (PHP 8.x dengan ekstensi `mysqli` aktif dan layanan **MySQL**).

### Langkah Instalasi
1. Clone repositori ini ke komputer lokal:
   ```bash
   git clone https://github.com/fathiryasyaa/dompetku-php-mysql.git
   cd dompetku-php-mysql
   ```
2. Nyalakan **MySQL** (dan **Apache** untuk phpMyAdmin) melalui **XAMPP Control Panel**.
3. Buka `http://localhost/phpmyadmin`, lalu import file `database/database.sql`. Proses ini akan membuat database `dompetku`, tiga tabel utama, akun contoh, dan data transaksi awal.
4. Sesuaikan konfigurasi pada `database/koneksi.php` bila pengaturan MySQL lokal berbeda (standar XAMPP: host `127.0.0.1`, user `root`, password kosong).
5. Jalankan aplikasi dengan salah satu cara berikut:
   - **PHP Built-in Server:** Jalankan file `jalankan.bat` (atau jalankan `C:\xampp\php\php.exe -S localhost:5000` di terminal), lalu buka `http://localhost:5000`.
   - **Apache XAMPP:** Salin folder proyek ke `C:\xampp\htdocs\dompetku\` (pastikan Apache aktif), lalu akses `http://localhost/dompetku/`.

### Akun Contoh (Demo)
- **Username:** `admin`
- **Password:** `admin123`

Pengguna juga dapat membuat akun baru lewat tautan **Daftar di sini** pada halaman login (akun baru otomatis mendapat 8 kategori bawaan).

---

## Pengembang

- **Fathiryasyaa Achmad Zumar** (`50424441` — Kelas `3IA07`)
- **Rafi Adl Ghaniy** (`51424111` — Kelas `3IA07`)
