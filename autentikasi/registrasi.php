<?php
session_start();
require_once "../database/koneksi.php";

# Jika sudah login, langsung masuk ke dashboard
if (isset($_SESSION['username']) && isset($_SESSION['user_id'])) {
    header("Location: ../crud_transaksi/dashboard.php");
    exit;
}

$error = "";
$username_input = "";

# Proses pendaftaran akun baru
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $konfirmasi = $_POST['konfirmasi_password'] ?? '';
    $username_input = $username;

    if ($username === '' || $password === '' || $konfirmasi === '') {
        $error = "Semua kolom wajib diisi.";
    } elseif (strlen($username) < 3 || strlen($username) > 50) {
        $error = "Username harus terdiri dari 3 sampai 50 karakter.";
    } elseif (strlen($password) < 6) {
        $error = "Password minimal 6 karakter.";
    } elseif ($password !== $konfirmasi) {
        $error = "Konfirmasi password tidak cocok.";
    } else {
        $username_safe = mysqli_real_escape_string($conn, $username);
        $cek = mysqli_query($conn, "SELECT id FROM users WHERE username = '$username_safe' LIMIT 1");

        if (mysqli_num_rows($cek) > 0) {
            $error = "Username sudah terdaftar, silakan gunakan username lain.";
        } else {
            # Simpan password dalam bentuk hash
            $password_hash = password_hash($password, PASSWORD_DEFAULT);
            $password_safe = mysqli_real_escape_string($conn, $password_hash);

            $sql = "INSERT INTO users (username, password) VALUES ('$username_safe', '$password_safe')";
            if (mysqli_query($conn, $sql)) {
                $user_baru_id = (int) mysqli_insert_id($conn);
                isi_kategori_default($conn, $user_baru_id);
                set_pesan("sukses", "Registrasi berhasil! Silakan login.");
                header("Location: login.php");
                exit;
            } else {
                $error = "Gagal mendaftarkan akun: " . mysqli_error($conn);
            }
        }
    }
}

require "../tampilan/autentikasi/registrasi.php";
?>
