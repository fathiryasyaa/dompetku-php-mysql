<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - DompetKu</title>
    <?php require "../tampilan/komponen/head_tema.php"; ?>
</head>
<body class="app-page">
    <div class="app-shell">
        <?php require "../tampilan/komponen/navbar.php"; ?>

        <main class="main-content">
            <?php tampil_pesan(); ?>

            <!-- Header halaman -->
            <header class="page-header">
                <div>
                    <h1>Ringkasan Keuangan, <?= htmlspecialchars($_SESSION['username']) ?></h1>
                    <p>
                        <?php if ((int) $stat['total_transaksi'] === 0): ?>
                            Belum ada catatan transaksi. Mulai catat pemasukan atau pengeluaran pertama Anda.
                        <?php elseif ($sisa_saldo >= 0): ?>
                            Kondisi kas surplus <?= htmlspecialchars(format_rupiah($sisa_saldo)) ?> dari <?= (int) $stat['total_transaksi'] ?> transaksi &middot; <?= htmlspecialchars(format_tanggal(date('Y-m-d'))) ?>
                        <?php else: ?>
                            Pengeluaran melebihi pemasukan sebesar <?= htmlspecialchars(format_rupiah(abs($sisa_saldo))) ?> &middot; <?= htmlspecialchars(format_tanggal(date('Y-m-d'))) ?>
                        <?php endif; ?>
                    </p>
                </div>
                <div class="page-header-actions">
                    <span class="hero-status-pill <?= $sisa_saldo < 0 ? 'status-defisit' : 'status-surplus' ?>">
                        <?= ((int) $stat['total_transaksi'] === 0) ? 'Belum Ada Data' : ($sisa_saldo >= 0 ? 'Surplus' : 'Defisit') ?>
                    </span>
                    <a href="tambah.php" class="btn btn-primary">+ Tambah Transaksi</a>
                </div>
            </header>

            <!-- 4 Kartu ringkasan statistik -->
            <section class="stats-grid" aria-label="Ringkasan keuangan">
                <article class="stat-card kpi-aksen">
                    <span class="stat-label">Sisa Saldo</span>
                    <strong class="stat-value stat-money <?= $sisa_saldo < 0 ? 'teks-keluar' : '' ?>">
                        <?= htmlspecialchars(format_rupiah($sisa_saldo)) ?>
                    </strong>
                    <span class="stat-sub">Selisih pemasukan &amp; pengeluaran</span>
                </article>

                <article class="stat-card kpi-masuk">
                    <span class="stat-label">Total Pemasukan</span>
                    <strong class="stat-value stat-money teks-masuk">
                        <?= htmlspecialchars(format_rupiah($total_pemasukan)) ?>
                    </strong>
                    <span class="stat-sub"><?= (int) $stat['jumlah_masuk'] ?> transaksi masuk</span>
                </article>

                <article class="stat-card kpi-keluar">
                    <span class="stat-label">Total Pengeluaran</span>
                    <strong class="stat-value stat-money teks-keluar">
                        <?= htmlspecialchars(format_rupiah($total_pengeluaran)) ?>
                    </strong>
                    <span class="stat-sub"><?= (int) $stat['jumlah_keluar'] ?> transaksi keluar</span>
                </article>

                <article class="stat-card kpi-netral">
                    <span class="stat-label">Total Transaksi</span>
                    <strong class="stat-value"><?= (int) $stat['total_transaksi'] ?></strong>
                    <span class="stat-sub">Catatan akun <?= htmlspecialchars($_SESSION['username']) ?></span>
                </article>
            </section>

            <!-- Bar perbandingan arus kas sederhana -->
            <section class="card ratio-card">
                <div class="ratio-header">
                    <span>Proporsi Arus Kas</span>
                    <div class="ratio-legend">
                        <span class="teks-masuk">Pemasukan <?= $persen_masuk ?>%</span>
                        <span>&middot;</span>
                        <span class="teks-keluar">Pengeluaran <?= $persen_keluar ?>%</span>
                    </div>
                </div>
                <div class="ratio-track" role="img" aria-label="Perbandingan pemasukan <?= $persen_masuk ?>% dan pengeluaran <?= $persen_keluar ?>%">
                    <div class="ratio-masuk" style="width: <?= $persen_masuk ?>%;"></div>
                    <div class="ratio-keluar" style="width: <?= $persen_keluar ?>%;"></div>
                </div>
            </section>

            <!-- Pencarian, filter, dan tabel riwayat transaksi -->
            <section class="card">
                <div class="table-toolbar">
                    <div>
                        <h2>Riwayat Transaksi</h2>
                        <p class="table-meta">
                            Menampilkan <?= $jumlah_tampil ?> dari <?= $total_cocok ?> transaksi
                            <?php if ($total_halaman > 1): ?>
                                (Halaman <?= $hal ?> dari <?= $total_halaman ?>)
                            <?php endif; ?>
                        </p>
                    </div>

                    <form action="dashboard.php" method="GET" class="filter-bar">
                        <input
                            type="text"
                            name="q"
                            value="<?= htmlspecialchars($q) ?>"
                            placeholder="Cari kode atau keterangan..."
                            aria-label="Cari kode atau keterangan"
                        >

                        <select name="jenis" aria-label="Filter jenis transaksi">
                            <option value="">Semua Jenis</option>
                            <option value="Pemasukan" <?= $filter_jenis === 'Pemasukan' ? 'selected' : '' ?>>Pemasukan</option>
                            <option value="Pengeluaran" <?= $filter_jenis === 'Pengeluaran' ? 'selected' : '' ?>>Pengeluaran</option>
                        </select>

                        <select name="kategori" aria-label="Filter kategori">
                            <option value="">Semua Kategori</option>
                            <?php while ($k = mysqli_fetch_assoc($opsi_kategori)): ?>
                                <option value="<?= htmlspecialchars($k['kategori']) ?>" <?= $filter_kategori === $k['kategori'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($k['kategori']) ?>
                                </option>
                            <?php endwhile; ?>
                        </select>

                        <select name="urut" aria-label="Urutkan transaksi">
                            <option value="terbaru" <?= $urut === 'terbaru' ? 'selected' : '' ?>>Terbaru</option>
                            <option value="terlama" <?= $urut === 'terlama' ? 'selected' : '' ?>>Terlama</option>
                            <option value="nominal_desc" <?= $urut === 'nominal_desc' ? 'selected' : '' ?>>Nominal Terbesar</option>
                            <option value="nominal_asc" <?= $urut === 'nominal_asc' ? 'selected' : '' ?>>Nominal Terkecil</option>
                        </select>

                        <button type="submit" class="btn btn-primary">Terapkan</button>
                        <?php if ($filter_aktif): ?>
                            <a href="dashboard.php" class="btn btn-secondary">Reset</a>
                        <?php endif; ?>
                    </form>
                </div>

                <!-- Bar aksi saat ada transaksi yang dicentang -->
                <div id="barHapusMassal" class="bulk-bar" hidden>
                    <span class="bulk-info"><strong id="jumlahTerpilih">0</strong> transaksi dipilih</span>
                    <div class="bulk-actions">
                        <button type="button" id="btnBatalPilih" class="btn btn-secondary btn-sm">Batal Pilih</button>
                        <button type="button" id="btnHapusMassal" class="btn btn-danger btn-sm">Hapus Terpilih</button>
                    </div>
                </div>

                <form id="formHapusMassal" action="hapus.php" method="POST">
                    <div class="table-responsive">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th class="col-cek">
                                        <input type="checkbox" id="pilihSemuaTransaksi" class="cek-box" aria-label="Pilih semua transaksi">
                                    </th>
                                    <th>No</th>
                                    <th>Kode</th>
                                    <th>Tanggal</th>
                                    <th>Keterangan</th>
                                    <th>Kategori</th>
                                    <th>Jenis</th>
                                    <th>Nominal</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($jumlah_tampil > 0): ?>
                                    <?php $no = $offset + 1; ?>
                                    <?php while ($row = mysqli_fetch_assoc($hasil_transaksi)): ?>
                                        <?php $is_masuk = ($row['jenis'] === 'Pemasukan'); ?>
                                        <tr>
                                            <td class="col-cek">
                                                <input
                                                    type="checkbox"
                                                    name="ids[]"
                                                    value="<?= (int) $row['id'] ?>"
                                                    class="cek-box cb-transaksi"
                                                    aria-label="Pilih <?= htmlspecialchars($row['kode_transaksi']) ?>"
                                                >
                                            </td>
                                            <td><?= $no++ ?></td>
                                            <td><span class="kode-text"><?= htmlspecialchars($row['kode_transaksi']) ?></span></td>
                                            <td><?= htmlspecialchars(format_tanggal($row['tanggal'])) ?></td>
                                            <td><strong><?= htmlspecialchars($row['keterangan']) ?></strong></td>
                                            <td><span class="badge-kategori"><?= htmlspecialchars($row['kategori']) ?></span></td>
                                            <td>
                                                <span class="badge-jenis <?= $is_masuk ? 'badge-masuk' : 'badge-keluar' ?>">
                                                    <?= htmlspecialchars($row['jenis']) ?>
                                                </span>
                                            </td>
                                            <td>
                                                <span class="nominal-text <?= $is_masuk ? 'teks-masuk' : 'teks-keluar' ?>">
                                                    <?= $is_masuk ? '+' : '-' ?><?= htmlspecialchars(format_rupiah($row['nominal'])) ?>
                                                </span>
                                            </td>
                                            <td>
                                                <div class="aksi-group">
                                                    <a href="edit.php?id=<?= (int) $row['id'] ?>" class="btn-aksi btn-edit">Edit</a>
                                                    <button
                                                        type="button"
                                                        class="btn-aksi btn-hapus btn-trigger-hapus"
                                                        data-id="<?= (int) $row['id'] ?>"
                                                        data-ket="<?= htmlspecialchars($row['keterangan'], ENT_QUOTES) ?>"
                                                        data-kode="<?= htmlspecialchars($row['kode_transaksi'], ENT_QUOTES) ?>"
                                                    >Hapus</button>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="9" class="empty-state">
                                            <div class="empty-box">
                                                <?php if ($filter_aktif): ?>
                                                    <p>Tidak ada transaksi yang cocok dengan pencarian atau filter Anda.</p>
                                                    <a href="dashboard.php" class="btn btn-secondary">Tampilkan Semua</a>
                                                <?php else: ?>
                                                    <p>Belum ada catatan transaksi di akun ini.</p>
                                                    <a href="tambah.php" class="btn btn-primary">+ Tambah Transaksi Pertama</a>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </form>

                <?php if ($total_halaman > 1): ?>
                    <nav class="pagination-bar" aria-label="Halaman transaksi">
                        <?php
                            $base_link = http_build_query([
                                'q'        => $q,
                                'jenis'    => $filter_jenis,
                                'kategori' => $filter_kategori,
                                'urut'     => $urut
                            ]);
                        ?>
                        <?php if ($hal > 1): ?>
                            <a href="dashboard.php?<?= htmlspecialchars($base_link . '&hal=' . ($hal - 1)) ?>" class="page-link">&larr; Sebelumnya</a>
                        <?php else: ?>
                            <span></span>
                        <?php endif; ?>

                        <div class="page-numbers">
                            <?php for ($i = 1; $i <= $total_halaman; $i++): ?>
                                <a href="dashboard.php?<?= htmlspecialchars($base_link . '&hal=' . $i) ?>" class="page-link <?= $i === $hal ? 'active' : '' ?>"><?= $i ?></a>
                            <?php endfor; ?>
                        </div>

                        <?php if ($hal < $total_halaman): ?>
                            <a href="dashboard.php?<?= htmlspecialchars($base_link . '&hal=' . ($hal + 1)) ?>" class="page-link">Berikutnya &rarr;</a>
                        <?php else: ?>
                            <span></span>
                        <?php endif; ?>
                    </nav>
                <?php endif; ?>
            </section>
        </main>
    </div>

    <!-- Modal konfirmasi hapus custom -->
    <div id="modalHapus" class="modal-overlay" role="dialog" aria-modal="true" aria-labelledby="judulModalHapus" hidden>
        <div class="modal-box">
            <h3 id="judulModalHapus">Konfirmasi Hapus Transaksi</h3>
            <p id="pesanModalHapus">
                Anda yakin ingin menghapus transaksi
                <strong id="hapusKet"></strong>
                (Kode: <span id="hapusKode"></span>)?
                Tindakan ini tidak dapat dibatalkan.
            </p>
            <div class="modal-actions">
                <button type="button" id="btnBatalHapus" class="btn btn-secondary">Batal</button>
                <a href="#" id="btnKonfirmasiHapus" class="btn btn-danger">Ya, Hapus</a>
                <button type="button" id="btnSubmitHapusMassal" class="btn btn-danger" hidden>Ya, Hapus Semua</button>
            </div>
        </div>
    </div>
</body>
</html>
