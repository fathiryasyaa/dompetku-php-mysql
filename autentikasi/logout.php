<?php
# Hapus semua session login user
session_start();
session_unset();
session_destroy();

# Buat session baru sebentar untuk menampilkan pesan berhasil logout
session_start();
require_once "../database/koneksi.php";
set_pesan("sukses", "Anda telah berhasil keluar dari sistem.");

header("Location: login.php");
exit;
?>
