<!-- Navbar atas -->
<header class="site-header">
    <div class="header-inner">
        <a href="../crud_transaksi/dashboard.php" class="site-brand">
            <span class="brand-mark" aria-hidden="true">Rp</span>
            <span class="brand-wordmark">dompetku</span>
        </a>

        <nav class="site-nav" aria-label="Navigasi utama">
            <button type="button" id="btnMenuNav" class="menu-button" aria-expanded="false" aria-controls="site-menu">Menu</button>

            <ul id="site-menu" class="site-menu">
                <li>
                    <a href="../crud_transaksi/dashboard.php" class="top-nav-link" <?= $halaman_aktif === 'dashboard' ? 'aria-current="page"' : '' ?>>Dashboard</a>
                </li>
                <li>
                    <a href="../crud_transaksi/tambah.php" class="top-nav-link" <?= $halaman_aktif === 'tambah' ? 'aria-current="page"' : '' ?>>Tambah Transaksi</a>
                </li>
                <li>
                    <a href="../fitur/kategori.php" class="top-nav-link" <?= $halaman_aktif === 'kategori' ? 'aria-current="page"' : '' ?>>Kategori</a>
                </li>
                <li>
                    <a href="../fitur/profil.php" class="top-nav-link" <?= $halaman_aktif === 'profil' ? 'aria-current="page"' : '' ?>>Profil &amp; Akun</a>
                </li>
            </ul>
        </nav>

        <div class="header-actions">
            <a href="../fitur/profil.php" class="nav-user-pill"><?= htmlspecialchars($_SESSION['username']) ?></a>
            <a href="../autentikasi/logout.php" class="btn-nav-keluar">Keluar</a>
        </div>
    </div>
</header>
