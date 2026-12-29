<?php
session_start();
require_once "../database/koneksi.php";
wajib_login();

$user_id = (int) $_SESSION['user_id'];
$halaman_aktif = "tambah";
$error = "";
$daftar_kategori = ambil_daftar_kategori($conn, $user_id);

$kode_transaksi = buat_kode_otomatis($conn, $user_id);
$tanggal = date("Y-m-d");
$keterangan = "";
$jenis = "";
$nominal = "";
$kategori_pilih = "";
$kategori_manual = "";

# Proses simpan transaksi baru
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kode_transaksi = strtoupper(trim($_POST['kode_transaksi'] ?? ''));
    $tanggal = trim($_POST['tanggal'] ?? '');
    $keterangan = trim($_POST['keterangan'] ?? '');
    $jenis = trim($_POST['jenis'] ?? '');
    $nominal_raw = trim($_POST['nominal'] ?? '');
    $kategori_pilih = $_POST['kategori_pilih'] ?? '';
    $kategori_manual = trim($_POST['kategori_manual'] ?? '');

    $kategori = ($kategori_pilih === 'Lainnya')
        ? rapikan_kategori($kategori_manual)
        : rapikan_kategori($kategori_pilih);
    $nominal = $nominal_raw;

    if ($kode_transaksi === '' || $tanggal === '' || $keterangan === '' || $jenis === '' || $nominal_raw === '' || $kategori === '') {
        $error = "Semua kolom wajib diisi.";
    } elseif (!in_array($jenis, ['Pemasukan', 'Pengeluaran'], true)) {
        $error = "Jenis transaksi tidak valid.";
    } elseif (!preg_match('/^[0-9]+$/', $nominal_raw) || (int) $nominal_raw <= 0) {
        $error = "Nominal harus berupa angka lebih dari 0.";
    } else {
        $kode_safe = mysqli_real_escape_string($conn, $kode_transaksi);
        $tanggal_safe = mysqli_real_escape_string($conn, $tanggal);
        $ket_safe = mysqli_real_escape_string($conn, $keterangan);
        $kategori_safe = mysqli_real_escape_string($conn, $kategori);
        $jenis_safe = mysqli_real_escape_string($conn, $jenis);
        $nominal_val = (int) $nominal_raw;

        # Pastikan kode transaksi belum dipakai di akun ini
        $cek = mysqli_query($conn, "SELECT id FROM transaksi WHERE user_id = $user_id AND kode_transaksi = '$kode_safe' LIMIT 1");
        if (mysqli_num_rows($cek) > 0) {
            $error = "Kode transaksi '$kode_transaksi' sudah digunakan. Gunakan kode lain.";
        } else {
            $sql = "INSERT INTO transaksi (user_id, kode_transaksi, tanggal, keterangan, kategori, jenis, nominal)
                    VALUES ($user_id, '$kode_safe', '$tanggal_safe', '$ket_safe', '$kategori_safe', '$jenis_safe', $nominal_val)";

            if (mysqli_query($conn, $sql)) {
                simpan_kategori_jika_baru($conn, $user_id, $kategori);
                set_pesan("sukses", "Transaksi '$keterangan' ($kode_transaksi) berhasil ditambahkan.");
                header("Location: dashboard.php");
                exit;
            } else {
                $error = "Gagal menyimpan transaksi: " . mysqli_error($conn);
            }
        }
    }
}

require "../tampilan/crud_transaksi/tambah.php";
?>
