<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi - DompetKu</title>
    <?php require "../tampilan/komponen/head_tema.php"; ?>
</head>
<body class="split-auth-body">
    <!-- Kolom kiri: gambar latar dan keterangan aplikasi -->
    <section class="login-visual">
        <div class="login-visual-brand">
            <span class="brand-mark" aria-hidden="true">Rp</span>
            <span class="brand-title">dompetku</span>
        </div>

        <div class="login-visual-copy">
            <h2>Mulai Kelola<br>Arus Kas Sendiri</h2>
            <p>Setiap akun memiliki catatan keuangan pribadi yang terpisah untuk mencatat transaksi dan memantau saldo.</p>
        </div>
    </section>

    <!-- Kolom kanan: form registrasi -->
    <main class="login-panel">
        <div class="login-panel-header">
            <div class="login-mobile-brand">
                <span class="brand-mark" aria-hidden="true">Rp</span>
                <span class="brand-title">dompetku</span>
            </div>
            <p class="login-eyebrow">Pendaftaran Akun</p>
            <h1>Buat Akun Baru</h1>
            <p>Isi data di bawah untuk membuat akun DompetKu</p>
        </div>

        <?php if ($error !== ''): ?>
            <div class="alert alert-gagal" role="alert">
                <span><?= htmlspecialchars($error) ?></span>
                <button type="button" class="alert-close" aria-label="Tutup">&times;</button>
            </div>
        <?php endif; ?>

        <?php tampil_pesan(); ?>

        <form action="registrasi.php" method="POST" class="form-stack">
            <div class="form-group">
                <label for="username">Username</label>
                <input
                    type="text"
                    id="username"
                    name="username"
                    value="<?= htmlspecialchars($username_input) ?>"
                    placeholder="Minimal 3 karakter"
                    autocomplete="username"
                    required
                    autofocus
                >
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <div class="input-password-wrap">
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Minimal 6 karakter"
                        autocomplete="new-password"
                        required
                    >
                    <button type="button" class="btn-toggle-sandi" data-target="password">Lihat</button>
                </div>
            </div>

            <div class="form-group">
                <label for="konfirmasi_password">Konfirmasi Password</label>
                <div class="input-password-wrap">
                    <input
                        type="password"
                        id="konfirmasi_password"
                        name="konfirmasi_password"
                        placeholder="Ulangi password Anda"
                        autocomplete="new-password"
                        required
                    >
                    <button type="button" class="btn-toggle-sandi" data-target="konfirmasi_password">Lihat</button>
                </div>
            </div>

            <button type="submit" class="btn btn-primary btn-full">Daftar Sekarang &rarr;</button>
        </form>

        <p class="auth-footer">
            Sudah punya akun? <a href="login.php">Masuk di sini</a>
        </p>
    </main>
</body>
</html>
