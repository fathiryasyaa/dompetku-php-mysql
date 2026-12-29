<?php
# Mengatur zona waktu ke WIB agar tanggal sesuai waktu Indonesia
date_default_timezone_set('Asia/Jakarta');

# Konfigurasi koneksi ke database MySQL (XAMPP)
$host = "127.0.0.1";
$user = "root";
$pass = "";
$db   = "dompetku";

# Membuka koneksi ke server MySQL
$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

mysqli_set_charset($conn, "utf8mb4");

# Daftar kategori standar untuk transaksi baru
$daftar_kategori_default = [
    "Makan & Minum",
    "Transportasi",
    "Kuliah & Praktikum",
    "Belanja",
    "Hiburan",
    "Tagihan",
    "Uang Saku",
    "Gaji / Bonus"
];

# Merapikan huruf awal kapital dan spasi pada nama kategori
function rapikan_kategori($teks) {
    $bersih = trim(preg_replace('/\s+/', ' ', (string) $teks));
    if ($bersih === '') {
        return '';
    }
    return ucwords(strtolower($bersih));
}

# Mengisi kategori bawaan saat user baru mendaftar
function isi_kategori_default($conn, $user_id) {
    global $daftar_kategori_default;
    $user_id = (int) $user_id;
    foreach ($daftar_kategori_default as $kat) {
        $kat_safe = mysqli_real_escape_string($conn, $kat);
        mysqli_query($conn, "INSERT IGNORE INTO kategori (user_id, nama_kategori) VALUES ($user_id, '$kat_safe')");
    }
}

# Menyimpan kategori baru ke tabel kategori jika belum ada
function simpan_kategori_jika_baru($conn, $user_id, $nama_kategori) {
    $user_id = (int) $user_id;
    $rapi = rapikan_kategori($nama_kategori);
    if ($rapi === '') {
        return;
    }
    $kat_safe = mysqli_real_escape_string($conn, $rapi);
    mysqli_query($conn, "INSERT IGNORE INTO kategori (user_id, nama_kategori) VALUES ($user_id, '$kat_safe')");
}

# Mengambil semua daftar kategori milik user untuk dropdown
function ambil_daftar_kategori($conn, $user_id) {
    $user_id = (int) $user_id;
    $hasil = mysqli_query($conn, "SELECT nama_kategori FROM kategori WHERE user_id = $user_id ORDER BY nama_kategori ASC");
    $daftar = [];
    while ($hasil && $row = mysqli_fetch_assoc($hasil)) {
        $daftar[] = $row['nama_kategori'];
    }
    return $daftar;
}

# Memformat angka ke Rupiah (contoh: Rp 50.000)
function format_rupiah($angka) {
    $awalan = ($angka < 0) ? "-Rp " : "Rp ";
    return $awalan . number_format(abs((float) $angka), 0, ',', '.');
}

# Memformat tanggal YYYY-MM-DD ke format Indonesia singkat (contoh: 28 Des 2026)
function format_tanggal($tgl) {
    $bulan = [1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    $p = explode('-', (string) $tgl);
    if (count($p) !== 3) {
        return $tgl;
    }
    return $p[2] . ' ' . ($bulan[(int) $p[1]] ?? $p[1]) . ' ' . $p[0];
}

# Membuat kode transaksi otomatis (mengisi nomor kosong terkecil: TRX-001, TRX-002, ...)
function buat_kode_otomatis($conn, $user_id) {
    $hasil = mysqli_query($conn, "SELECT kode_transaksi FROM transaksi WHERE user_id = $user_id AND kode_transaksi LIKE 'TRX-%'");
    $terpakai = [];
    while ($hasil && $row = mysqli_fetch_assoc($hasil)) {
        $angka = (int) substr($row['kode_transaksi'], 4);
        if ($angka > 0) {
            $terpakai[$angka] = true;
        }
    }

    $nomor = 1;
    while (isset($terpakai[$nomor])) {
        $nomor++;
    }
    return "TRX-" . str_pad($nomor, 3, "0", STR_PAD_LEFT);
}

# Menyimpan notifikasi sementara di session
function set_pesan($tipe, $teks) {
    $_SESSION['pesan'] = ['tipe' => $tipe, 'teks' => $teks];
}

# Menampilkan notifikasi dari session lalu menghapusnya
function tampil_pesan() {
    if (isset($_SESSION['pesan'])) {
        $tipe = htmlspecialchars($_SESSION['pesan']['tipe']);
        $teks = htmlspecialchars($_SESSION['pesan']['teks']);
        echo "<div class='alert alert-$tipe' role='alert'><span>$teks</span><button type='button' class='alert-close' aria-label='Tutup'>&times;</button></div>";
        unset($_SESSION['pesan']);
    }
}

# Mengecek apakah user sudah login sebelum membuka halaman
function wajib_login() {
    if (!isset($_SESSION['username']) || !isset($_SESSION['user_id'])) {
        set_pesan("gagal", "Silakan login terlebih dahulu.");
        header("Location: ../autentikasi/login.php");
        exit;
    }
}
?>
