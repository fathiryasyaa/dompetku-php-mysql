<?php
session_start();
require_once "../database/koneksi.php";
wajib_login();

$user_id = (int) $_SESSION['user_id'];
$halaman_aktif = "dashboard";

# Hitung ringkasan total pemasukan, pengeluaran, dan jumlah transaksi user ini
$stat_query = mysqli_query(
    $conn,
    "SELECT
        COALESCE(SUM(CASE WHEN jenis = 'Pemasukan' THEN nominal ELSE 0 END), 0) AS total_pemasukan,
        COALESCE(SUM(CASE WHEN jenis = 'Pengeluaran' THEN nominal ELSE 0 END), 0) AS total_pengeluaran,
        COUNT(*) AS total_transaksi,
        COALESCE(SUM(CASE WHEN jenis = 'Pemasukan' THEN 1 ELSE 0 END), 0) AS jumlah_masuk,
        COALESCE(SUM(CASE WHEN jenis = 'Pengeluaran' THEN 1 ELSE 0 END), 0) AS jumlah_keluar
     FROM transaksi
     WHERE user_id = $user_id"
);
$stat = mysqli_fetch_assoc($stat_query);
$total_pemasukan = (int) $stat['total_pemasukan'];
$total_pengeluaran = (int) $stat['total_pengeluaran'];
$sisa_saldo = $total_pemasukan - $total_pengeluaran;

# Hitung persentase perbandingan pemasukan dan pengeluaran
$total_arus = $total_pemasukan + $total_pengeluaran;
$persen_masuk = $total_arus > 0 ? round(($total_pemasukan / $total_arus) * 100) : 0;
$persen_keluar = $total_arus > 0 ? (100 - $persen_masuk) : 0;

# Ambil daftar kategori yang ada di transaksi user untuk dropdown filter
$opsi_kategori = mysqli_query($conn, "SELECT DISTINCT kategori FROM transaksi WHERE user_id = $user_id ORDER BY kategori ASC");

# Ambil parameter pencarian, filter, dan urutan dari URL
$q = trim($_GET['q'] ?? '');
$filter_jenis = trim($_GET['jenis'] ?? '');
$filter_kategori = trim($_GET['kategori'] ?? '');
$urut = trim($_GET['urut'] ?? 'terbaru');

$peta_urut = [
    'terbaru'      => 'tanggal DESC, id DESC',
    'terlama'      => 'tanggal ASC, id ASC',
    'nominal_desc' => 'nominal DESC, id DESC',
    'nominal_asc'  => 'nominal ASC, id ASC'
];
if (!isset($peta_urut[$urut])) {
    $urut = 'terbaru';
}

# Susun filter WHERE SQL sesuai pencarian dan filter aktif
$kondisi = ["user_id = $user_id"];
if ($q !== '') {
    $q_safe = mysqli_real_escape_string($conn, $q);
    $kondisi[] = "(kode_transaksi LIKE '%$q_safe%' OR keterangan LIKE '%$q_safe%')";
}
if ($filter_jenis === 'Pemasukan' || $filter_jenis === 'Pengeluaran') {
    $jenis_safe = mysqli_real_escape_string($conn, $filter_jenis);
    $kondisi[] = "jenis = '$jenis_safe'";
} else {
    $filter_jenis = '';
}
if ($filter_kategori !== '') {
    $kategori_safe = mysqli_real_escape_string($conn, $filter_kategori);
    $kondisi[] = "kategori = '$kategori_safe'";
}

$where_sql = implode(" AND ", $kondisi);

# Hitung jumlah data untuk pagination (8 transaksi per halaman)
$per_halaman = 8;
$hitung = mysqli_query($conn, "SELECT COUNT(*) AS total FROM transaksi WHERE $where_sql");
$total_cocok = $hitung ? (int) mysqli_fetch_assoc($hitung)['total'] : 0;
$total_halaman = max(1, (int) ceil($total_cocok / $per_halaman));
$hal = isset($_GET['hal']) ? max(1, min($total_halaman, (int) $_GET['hal'])) : 1;
$offset = ($hal - 1) * $per_halaman;

# Ambil daftar transaksi sesuai halaman dan filter
$hasil_transaksi = mysqli_query(
    $conn,
    "SELECT * FROM transaksi WHERE $where_sql ORDER BY " . $peta_urut[$urut] . " LIMIT $per_halaman OFFSET $offset"
);
$jumlah_tampil = $hasil_transaksi ? mysqli_num_rows($hasil_transaksi) : 0;
$filter_aktif = ($q !== '' || $filter_jenis !== '' || $filter_kategori !== '' || $urut !== 'terbaru');

require "../tampilan/crud_transaksi/dashboard.php";
?>
