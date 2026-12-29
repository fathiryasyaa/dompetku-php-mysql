<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - DompetKu</title>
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
            <h2>Catatan Keuangan<br>Pribadi &amp; Teratur</h2>
            <p>Catat pemasukan dan pengeluaran harian serta pantau sisa saldo Anda secara rapi dalam satu dashboard pribadi.</p>
        </div>
    </section>

    <!-- Kolom kanan: form login -->
    <main class="login-panel">
        <div class="login-panel-header">
            <div class="login-mobile-brand">
                <span class="brand-mark" aria-hidden="true">Rp</span>
                <span class="brand-title">dompetku</span>
            </div>
            <p class="login-eyebrow">Akses Akun</p>
            <h1>Masuk ke Dashboard</h1>
            <p>Masukkan username dan password akun Anda</p>
        </div>

        <?php if ($error !== ''): ?>
            <div class="alert alert-gagal" role="alert">
                <span><?= htmlspecialchars($error) ?></span>
                <button type="button" class="alert-close" aria-label="Tutup">&times;</button>
            </div>
        <?php endif; ?>

        <?php tampil_pesan(); ?>

        <form action="login.php" method="POST" class="form-stack">
            <div class="form-group">
                <label for="username">Username</label>
                <input
                    type="text"
                    id="username"
                    name="username"
                    value="<?= htmlspecialchars($username_input) ?>"
                    placeholder="Masukkan username Anda"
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
                        placeholder="Masukkan password Anda"
                        autocomplete="current-password"
                        required
                    >
                    <button type="button" class="btn-toggle-sandi" data-target="password">Lihat</button>
                </div>
            </div>

            <button type="submit" class="btn btn-primary btn-full">Masuk &rarr;</button>
        </form>

        <p class="auth-footer">
            Belum punya akun? <a href="registrasi.php">Daftar di sini</a>
        </p>
    </main>
</body>
</html>
