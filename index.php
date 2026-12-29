<?php
# Memulai session dan menghapus session lama agar setiap buka link awal selalu mulai dari login
session_start();
session_unset();
session_destroy();

# Arahkan ke halaman login di dalam folder autentikasi
header("Location: autentikasi/login.php");
exit;
?>
