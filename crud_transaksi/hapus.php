<?php
session_start();
require_once "../database/koneksi.php";
wajib_login();

$user_id = (int) $_SESSION['user_id'];

# Hapus banyak transaksi sekaligus jika dikirim lewat form (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ids_bersih = [];
    foreach (($_POST['ids'] ?? []) as $item) {
        $val = (int) $item;
        if ($val > 0) {
            $ids_bersih[] = $val;
        }
    }

    if (empty($ids_bersih)) {
        set_pesan("gagal", "Pilih minimal satu transaksi yang ingin dihapus.");
        header("Location: dashboard.php");
        exit;
    }

    $daftar_id = implode(',', $ids_bersih);
    if (mysqli_query($conn, "DELETE FROM transaksi WHERE user_id = $user_id AND id IN ($daftar_id)")) {
        $jumlah = mysqli_affected_rows($conn);
        set_pesan("sukses", "$jumlah transaksi terpilih berhasil dihapus.");
    } else {
        set_pesan("gagal", "Gagal menghapus transaksi: " . mysqli_error($conn));
    }

    header("Location: dashboard.php");
    exit;
}

# Hapus satu transaksi berdasarkan ID di URL (GET)
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if ($id <= 0) {
    set_pesan("gagal", "ID transaksi tidak valid.");
    header("Location: dashboard.php");
    exit;
}

$cek = mysqli_query($conn, "SELECT kode_transaksi, keterangan FROM transaksi WHERE id = $id AND user_id = $user_id LIMIT 1");
if (!$cek || mysqli_num_rows($cek) === 0) {
    set_pesan("gagal", "Data transaksi tidak ditemukan.");
    header("Location: dashboard.php");
    exit;
}

$data = mysqli_fetch_assoc($cek);
if (mysqli_query($conn, "DELETE FROM transaksi WHERE id = $id AND user_id = $user_id")) {
    set_pesan("sukses", "Transaksi '" . $data['keterangan'] . "' (" . $data['kode_transaksi'] . ") berhasil dihapus.");
} else {
    set_pesan("gagal", "Gagal menghapus transaksi: " . mysqli_error($conn));
}

header("Location: dashboard.php");
exit;
?>
