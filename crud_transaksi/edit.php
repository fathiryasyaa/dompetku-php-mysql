<?php
session_start();
require_once "../database/koneksi.php";
wajib_login();

$user_id = (int) $_SESSION['user_id'];
$halaman_aktif = "dashboard";
$daftar_kategori = ambil_daftar_kategori($conn, $user_id);

# Ambil ID transaksi dari URL
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if ($id <= 0) {
    set_pesan("gagal", "ID transaksi tidak valid.");
    header("Location: dashboard.php");
    exit;
}

# Ambil data lama milik user yang sedang login
$hasil = mysqli_query($conn, "SELECT * FROM transaksi WHERE id = $id AND user_id = $user_id LIMIT 1");
if (!$hasil || mysqli_num_rows($hasil) === 0) {
    set_pesan("gagal", "Data transaksi tidak ditemukan.");
    header("Location: dashboard.php");
    exit;
}

$data_lama = mysqli_fetch_assoc($hasil);
$error = "";

$kode_transaksi = $data_lama['kode_transaksi'];
$tanggal = $data_lama['tanggal'];
$keterangan = $data_lama['keterangan'];
$jenis = $data_lama['jenis'];
$nominal = $data_lama['nominal'];

$kat_rapi = rapikan_kategori($data_lama['kategori']);
if (in_array($kat_rapi, $daftar_kategori, true)) {
    $kategori_pilih = $kat_rapi;
    $kategori_manual = "";
} else {
    $kategori_pilih = "Lainnya";
    $kategori_manual = $data_lama['kategori'];
}

# Proses simpan perubahan transaksi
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

        # Pastikan kode transaksi tidak bentrok dengan baris lain milik user ini
        $cek = mysqli_query($conn, "SELECT id FROM transaksi WHERE user_id = $user_id AND kode_transaksi = '$kode_safe' AND id != $id LIMIT 1");
        if (mysqli_num_rows($cek) > 0) {
            $error = "Kode transaksi '$kode_transaksi' sudah dipakai transaksi lain.";
        } else {
            $sql = "UPDATE transaksi
                    SET kode_transaksi = '$kode_safe',
                        tanggal = '$tanggal_safe',
                        keterangan = '$ket_safe',
                        kategori = '$kategori_safe',
                        jenis = '$jenis_safe',
                        nominal = $nominal_val
                    WHERE id = $id AND user_id = $user_id";

            if (mysqli_query($conn, $sql)) {
                simpan_kategori_jika_baru($conn, $user_id, $kategori);
                set_pesan("sukses", "Transaksi '$keterangan' ($kode_transaksi) berhasil diperbarui.");
                header("Location: dashboard.php");
                exit;
            } else {
                $error = "Gagal memperbarui transaksi: " . mysqli_error($conn);
            }
        }
    }
}

require "../tampilan/crud_transaksi/edit.php";
?>
