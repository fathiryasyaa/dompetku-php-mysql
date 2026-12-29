<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil &amp; Akun - DompetKu</title>
    <?php require "../tampilan/komponen/head_tema.php"; ?>
</head>
<body class="app-page">
    <div class="app-shell">
        <?php require "../tampilan/komponen/navbar.php"; ?>

        <main class="main-content">
            <header class="page-header">
                <div>
                    <h1>Profil &amp; Akun</h1>
                    <p>Informasi akun aktif dan pengaturan kata sandi</p>
                </div>
                <div class="page-header-actions">
                    <a href="../crud_transaksi/dashboard.php" class="btn btn-secondary">&larr; Kembali ke Dashboard</a>
                </div>
            </header>

            <?php tampil_pesan(); ?>

            <?php if ($error !== ''): ?>
                <div class="alert alert-gagal" role="alert">
                    <span><?= htmlspecialchars($error) ?></span>
                    <button type="button" class="alert-close" aria-label="Tutup">&times;</button>
                </div>
            <?php endif; ?>

            <div class="profil-layout">
                <!-- Kolom kiri: Informasi akun -->
                <section class="card">
                    <div class="card-header-line">
                        <h2>Informasi Akun</h2>
                        <span class="badge-jenis badge-masuk">Akun Aktif</span>
                    </div>

                    <div class="profil-header-box">
                        <div class="profil-avatar">
                            <?= htmlspecialchars(strtoupper(substr($_SESSION['username'], 0, 2))) ?>
                        </div>
                        <div>
                            <h3><?= htmlspecialchars($_SESSION['username']) ?></h3>
                            <p class="profil-sub">ID Akun #<?= $user_id ?></p>
                        </div>
                    </div>

                    <div class="profil-grid">
                        <div class="profil-stat-box">
                            <span>Sisa Saldo</span>
                            <strong class="<?= $sisa_saldo < 0 ? 'teks-keluar' : '' ?>"><?= htmlspecialchars(format_rupiah($sisa_saldo)) ?></strong>
                        </div>
                        <div class="profil-stat-box">
                            <span>Total Transaksi</span>
                            <strong><?= (int) $ringkasan['total_transaksi'] ?> catatan</strong>
                        </div>
                        <div class="profil-stat-box">
                            <span>Total Pemasukan</span>
                            <strong class="teks-masuk"><?= htmlspecialchars(format_rupiah($ringkasan['total_masuk'])) ?></strong>
                        </div>
                        <div class="profil-stat-box">
                            <span>Total Pengeluaran</span>
                            <strong class="teks-keluar"><?= htmlspecialchars(format_rupiah($ringkasan['total_keluar'])) ?></strong>
                        </div>
                    </div>
                </section>

                <!-- Kolom kanan: Form ganti password -->
                <section class="card">
                    <div class="card-header-line">
                        <h2>Ganti Password</h2>
                        <span>Perbarui kata sandi akun</span>
                    </div>

                    <form action="profil.php" method="POST" class="form-stack">
                        <div class="form-group">
                            <label for="password_lama">Password Saat Ini</label>
                            <div class="input-password-wrap">
                                <input
                                    type="password"
                                    id="password_lama"
                                    name="password_lama"
                                    placeholder="Masukkan password saat ini"
                                    autocomplete="current-password"
                                    required
                                >
                                <button type="button" class="btn-toggle-sandi" data-target="password_lama">Lihat</button>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="password_baru">Password Baru</label>
                            <div class="input-password-wrap">
                                <input
                                    type="password"
                                    id="password_baru"
                                    name="password_baru"
                                    placeholder="Minimal 6 karakter"
                                    autocomplete="new-password"
                                    required
                                >
                                <button type="button" class="btn-toggle-sandi" data-target="password_baru">Lihat</button>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="konfirmasi_baru">Konfirmasi Password Baru</label>
                            <div class="input-password-wrap">
                                <input
                                    type="password"
                                    id="konfirmasi_baru"
                                    name="konfirmasi_baru"
                                    placeholder="Ulangi password baru"
                                    autocomplete="new-password"
                                    required
                                >
                                <button type="button" class="btn-toggle-sandi" data-target="konfirmasi_baru">Lihat</button>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary btn-full">Simpan Password Baru</button>
                    </form>
                </section>
            </div>
        </main>
    </div>
</body>
</html>
