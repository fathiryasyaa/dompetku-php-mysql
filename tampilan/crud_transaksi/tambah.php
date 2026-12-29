<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Transaksi - DompetKu</title>
    <?php require "../tampilan/komponen/head_tema.php"; ?>
</head>
<body class="app-page">
    <div class="app-shell">
        <?php require "../tampilan/komponen/navbar.php"; ?>

        <main class="main-content">
            <header class="page-header">
                <div>
                    <h1>Tambah Transaksi</h1>
                    <p>Catat pemasukan atau pengeluaran baru ke akun Anda</p>
                </div>
                <div class="page-header-actions">
                    <a href="dashboard.php" class="btn btn-secondary">&larr; Kembali ke Dashboard</a>
                </div>
            </header>

            <?php if ($error !== ''): ?>
                <div class="alert alert-gagal" role="alert">
                    <span><?= htmlspecialchars($error) ?></span>
                    <button type="button" class="alert-close" aria-label="Tutup">&times;</button>
                </div>
            <?php endif; ?>

            <section class="card form-card-wrap">
                <div class="card-header-line">
                    <h2>Detail Transaksi Baru</h2>
                    <span>Kode otomatis terisi &amp; tetap bisa diubah</span>
                </div>

                <form action="tambah.php" method="POST" class="form-grid">
                    <div class="form-group">
                        <label for="kode_transaksi">Kode Transaksi (Unik)</label>
                        <input
                            type="text"
                            id="kode_transaksi"
                            name="kode_transaksi"
                            value="<?= htmlspecialchars($kode_transaksi) ?>"
                            placeholder="Contoh: TRX-001"
                            maxlength="30"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="tanggal">Tanggal</label>
                        <input
                            type="date"
                            id="tanggal"
                            name="tanggal"
                            value="<?= htmlspecialchars($tanggal) ?>"
                            required
                        >
                    </div>

                    <div class="form-group form-group-full">
                        <label for="keterangan">Keterangan Transaksi</label>
                        <input
                            type="text"
                            id="keterangan"
                            name="keterangan"
                            value="<?= htmlspecialchars($keterangan) ?>"
                            placeholder="Contoh: Beli Makan Siang atau Uang Saku"
                            maxlength="150"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="jenis">Jenis Transaksi</label>
                        <select id="jenis" name="jenis" required>
                            <option value="">-- Pilih Jenis --</option>
                            <option value="Pemasukan" <?= $jenis === 'Pemasukan' ? 'selected' : '' ?>>Pemasukan</option>
                            <option value="Pengeluaran" <?= $jenis === 'Pengeluaran' ? 'selected' : '' ?>>Pengeluaran</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="nominal">Nominal (Rupiah)</label>
                        <div class="nominal-input-wrap">
                            <span class="nominal-prefix">Rp</span>
                            <input
                                type="number"
                                id="nominal"
                                name="nominal"
                                value="<?= htmlspecialchars($nominal) ?>"
                                placeholder="50000"
                                min="1"
                                step="1"
                                required
                            >
                        </div>
                    </div>

                    <div class="form-group form-group-full">
                        <div class="label-with-link">
                            <label for="kategori_pilih">Kategori</label>
                            <a href="../fitur/kategori.php" class="link-kecil">Kelola Kategori</a>
                        </div>
                        <select id="kategori_pilih" name="kategori_pilih" required>
                            <option value="">-- Pilih Kategori --</option>
                            <?php foreach ($daftar_kategori as $item): ?>
                                <option value="<?= htmlspecialchars($item) ?>" <?= $kategori_pilih === $item ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($item) ?>
                                </option>
                            <?php endforeach; ?>
                            <option value="Lainnya" <?= $kategori_pilih === 'Lainnya' ? 'selected' : '' ?>>Lainnya (Ketik Manual)</option>
                        </select>

                        <input
                            type="text"
                            id="kategori_manual"
                            name="kategori_manual"
                            class="input-manual"
                            value="<?= htmlspecialchars($kategori_manual) ?>"
                            placeholder="Ketik nama kategori baru..."
                            maxlength="50"
                            <?= $kategori_pilih === 'Lainnya' ? 'required' : 'hidden' ?>
                        >
                    </div>

                    <div class="form-actions form-group-full">
                        <a href="dashboard.php" class="btn btn-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary">Simpan Transaksi</button>
                    </div>
                </form>
            </section>
        </main>
    </div>
</body>
</html>
