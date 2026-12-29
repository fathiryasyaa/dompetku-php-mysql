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

# Proses login saat form dikirim
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $username_input = $username;

    if ($username === '' || $password === '') {
        $error = "Username dan password wajib diisi.";
    } else {
        $username_safe = mysqli_real_escape_string($conn, $username);
        $hasil = mysqli_query($conn, "SELECT id, username, password FROM users WHERE username = '$username_safe' LIMIT 1");

        if ($hasil && mysqli_num_rows($hasil) === 1) {
            $user_data = mysqli_fetch_assoc($hasil);

            # Cocokkan password input dengan hash di database
            if (password_verify($password, $user_data['password'])) {
                session_regenerate_id(true);
                $_SESSION['user_id'] = (int) $user_data['id'];
                $_SESSION['username'] = $user_data['username'];

                set_pesan("sukses", "Login berhasil! Selamat datang, " . $user_data['username'] . ".");
                header("Location: ../crud_transaksi/dashboard.php");
                exit;
            } else {
                $error = "Username atau password salah.";
            }
        } else {
            $error = "Username atau password salah.";
        }
    }
}

require "../tampilan/autentikasi/login.php";
?>
