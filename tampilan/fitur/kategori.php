<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Kategori - DompetKu</title>
    <?php require "../tampilan/komponen/head_tema.php"; ?>
</head>
<body class="app-page">
    <div class="app-shell">
        <?php require "../tampilan/komponen/navbar.php"; ?>

        <main class="main-content">
            <header class="page-header">
                <div>
                    <h1>Kelola Kategori</h1>
                    <p>Tambah atau hapus kategori transaksi pada dropdown</p>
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
                <!-- Kolom kiri: Daftar kategori -->
                <section class="card">
                    <div class="card-header-line">
                        <h2>Daftar Kategori Tersimpan</h2>
                        <span>Kategori yang masih dipakai transaksi tidak bisa dihapus</span>
                    </div>

                    <?php if ($daftar_kategori_db && mysqli_num_rows($daftar_kategori_db) > 0): ?>
                        <div class="kategori-list">
                            <?php while ($row = mysqli_fetch_assoc($daftar_kategori_db)): ?>
                                <div class="kategori-row">
                                    <div class="kategori-row-info">
                                        <span class="badge-kategori"><?= htmlspecialchars($row['nama_kategori']) ?></span>
                                        <span class="kategori-count"><?= (int) $row['jml_transaksi'] ?> transaksi</span>
                                    </div>

                                    <?php if ((int) $row['jml_transaksi'] > 0): ?>
                                        <span class="badge-terpakai">Dipakai</span>
                                    <?php else: ?>
                                        <button
                                            type="button"
                                            class="btn-aksi btn-hapus btn-trigger-hapus"
                                            data-url="kategori.php?hapus=<?= (int) $row['id'] ?>"
                                            data-judul="Konfirmasi Hapus Kategori"
                                            data-pesan="Yakin ingin menghapus kategori '<?= htmlspecialchars($row['nama_kategori'], ENT_QUOTES) ?>' dari dropdown?"
                                        >Hapus</button>
                                    <?php endif; ?>
                                </div>
                            <?php endwhile; ?>
                        </div>
                    <?php else: ?>
                        <p class="empty-state">Belum ada kategori tersimpan.</p>
                    <?php endif; ?>
                </section>

                <!-- Kolom kanan: Form tambah kategori -->
                <section class="card">
                    <div class="card-header-line">
                        <h2>Tambah Kategori Baru</h2>
                        <span>Otomatis muncul di halaman Tambah &amp; Edit</span>
                    </div>

                    <form action="kategori.php" method="POST" class="form-stack">
                        <div class="form-group">
                            <label for="nama_kategori">Nama Kategori</label>
                            <input
                                type="text"
                                id="nama_kategori"
                                name="nama_kategori"
                                value="<?= htmlspecialchars($nama_input) ?>"
                                placeholder="Contoh: Kesehatan, Kos, atau Investasi"
                                maxlength="50"
                                required
                            >
                        </div>

                        <button type="submit" class="btn btn-primary btn-full">Simpan Kategori</button>
                    </form>
                </section>
            </div>
        </main>
    </div>

    <!-- Modal konfirmasi hapus kategori -->
    <div id="modalHapus" class="modal-overlay" role="dialog" aria-modal="true" aria-labelledby="judulModalHapus" hidden>
        <div class="modal-box">
            <h3 id="judulModalHapus">Konfirmasi Hapus</h3>
            <p id="pesanModalHapus"></p>
            <div class="modal-actions">
                <button type="button" id="btnBatalHapus" class="btn btn-secondary">Batal</button>
                <a href="#" id="btnKonfirmasiHapus" class="btn btn-danger">Ya, Hapus</a>
            </div>
        </div>
    </div>
</body>
</html>
