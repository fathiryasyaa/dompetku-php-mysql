<?php
session_start();
require_once "../database/koneksi.php";
wajib_login();

$user_id = (int) $_SESSION['user_id'];
$halaman_aktif = "profil";
$error = "";

# Proses ganti password saat form dikirim
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password_lama = $_POST['password_lama'] ?? '';
    $password_baru = $_POST['password_baru'] ?? '';
    $konfirmasi = $_POST['konfirmasi_baru'] ?? '';

    if ($password_lama === '' || $password_baru === '' || $konfirmasi === '') {
        $error = "Semua kolom password wajib diisi.";
    } elseif (strlen($password_baru) < 6) {
        $error = "Password baru minimal 6 karakter.";
    } elseif ($password_baru !== $konfirmasi) {
        $error = "Konfirmasi password baru tidak cocok.";
    } elseif ($password_lama === $password_baru) {
        $error = "Password baru tidak boleh sama dengan password lama.";
    } else {
        $hasil_user = mysqli_query($conn, "SELECT password FROM users WHERE id = $user_id LIMIT 1");
        $user_row = $hasil_user ? mysqli_fetch_assoc($hasil_user) : null;

        if (!$user_row || !password_verify($password_lama, $user_row['password'])) {
            $error = "Password lama yang Anda masukkan salah.";
        } else {
            $hash_baru = mysqli_real_escape_string($conn, password_hash($password_baru, PASSWORD_DEFAULT));
            if (mysqli_query($conn, "UPDATE users SET password = '$hash_baru' WHERE id = $user_id")) {
                set_pesan("sukses", "Password akun berhasil diperbarui.");
                header("Location: profil.php");
                exit;
            } else {
                $error = "Gagal memperbarui password: " . mysqli_error($conn);
            }
        }
    }
}

# Ambil ringkasan data akun
$ringkasan_q = mysqli_query(
    $conn,
    "SELECT
        COUNT(*) AS total_transaksi,
        COALESCE(SUM(CASE WHEN jenis = 'Pemasukan' THEN nominal ELSE 0 END), 0) AS total_masuk,
        COALESCE(SUM(CASE WHEN jenis = 'Pengeluaran' THEN nominal ELSE 0 END), 0) AS total_keluar
     FROM transaksi
     WHERE user_id = $user_id"
);
$ringkasan = mysqli_fetch_assoc($ringkasan_q);
$sisa_saldo = (int) $ringkasan['total_masuk'] - (int) $ringkasan['total_keluar'];

require "../tampilan/fitur/profil.php";
?>
