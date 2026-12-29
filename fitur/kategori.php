<?php
session_start();
require_once "../database/koneksi.php";
wajib_login();

$user_id = (int) $_SESSION['user_id'];
$halaman_aktif = "kategori";
$error = "";
$nama_input = "";

# Hapus kategori jika belum dipakai oleh transaksi mana pun
if (isset($_GET['hapus'])) {
    $id_hapus = (int) $_GET['hapus'];
    if ($id_hapus > 0) {
        $cek = mysqli_query($conn, "SELECT nama_kategori FROM kategori WHERE id = $id_hapus AND user_id = $user_id LIMIT 1");
        if ($cek && mysqli_num_rows($cek) === 1) {
            $kat = mysqli_fetch_assoc($cek)['nama_kategori'];
            $kat_safe = mysqli_real_escape_string($conn, $kat);

            $jml_pakai = (int) mysqli_fetch_row(
                mysqli_query($conn, "SELECT COUNT(*) FROM transaksi WHERE user_id = $user_id AND kategori = '$kat_safe'")
            )[0];

            if ($jml_pakai > 0) {
                set_pesan("gagal", "Kategori '$kat' masih dipakai oleh $jml_pakai transaksi, jadi tidak bisa dihapus.");
            } else {
                mysqli_query($conn, "DELETE FROM kategori WHERE id = $id_hapus AND user_id = $user_id");
                set_pesan("sukses", "Kategori '$kat' berhasil dihapus.");
            }
        } else {
            set_pesan("gagal", "Kategori tidak ditemukan.");
        }
    }
    header("Location: kategori.php");
    exit;
}

# Tambah kategori baru ke daftar dropdown
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_rapi = rapikan_kategori($_POST['nama_kategori'] ?? '');
    $nama_input = $nama_rapi;

    if ($nama_rapi === '') {
        $error = "Nama kategori wajib diisi.";
    } elseif (strlen($nama_rapi) > 50) {
        $error = "Nama kategori maksimal 50 karakter.";
    } else {
        $kat_safe = mysqli_real_escape_string($conn, $nama_rapi);
        $cek = mysqli_query($conn, "SELECT id FROM kategori WHERE user_id = $user_id AND nama_kategori = '$kat_safe' LIMIT 1");

        if ($cek && mysqli_num_rows($cek) > 0) {
            $error = "Kategori '$nama_rapi' sudah ada di daftar Anda.";
        } else {
            if (mysqli_query($conn, "INSERT INTO kategori (user_id, nama_kategori) VALUES ($user_id, '$kat_safe')")) {
                set_pesan("sukses", "Kategori '$nama_rapi' berhasil ditambahkan.");
                header("Location: kategori.php");
                exit;
            } else {
                $error = "Gagal menambah kategori: " . mysqli_error($conn);
            }
        }
    }
}

# Ambil semua kategori milik akun beserta jumlah transaksi yang memakainya
$daftar_kategori_db = mysqli_query(
    $conn,
    "SELECT k.id, k.nama_kategori, COUNT(t.id) AS jml_transaksi
     FROM kategori k
     LEFT JOIN transaksi t ON t.user_id = k.user_id AND t.kategori = k.nama_kategori
     WHERE k.user_id = $user_id
     GROUP BY k.id, k.nama_kategori
     ORDER BY k.nama_kategori ASC"
);

require "../tampilan/fitur/kategori.php";
?>
