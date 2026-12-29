// Modal konfirmasi hapus satuan, massal, dan kategori
const modalHapus = document.getElementById('modalHapus');
const judulModal = document.getElementById('judulModalHapus');
const pesanModal = document.getElementById('pesanModalHapus');
const btnKonfirmasiHapus = document.getElementById('btnKonfirmasiHapus');
const btnSubmitHapusMassal = document.getElementById('btnSubmitHapusMassal');

if (modalHapus) {
    const btnBatalHapus = document.getElementById('btnBatalHapus');
    const isiDefault = pesanModal.innerHTML;

    document.querySelectorAll('.btn-trigger-hapus').forEach(function (tombol) {
        tombol.addEventListener('click', function () {
            btnKonfirmasiHapus.hidden = false;
            if (btnSubmitHapusMassal) btnSubmitHapusMassal.hidden = true;

            if (this.dataset.url) {
                judulModal.textContent = this.dataset.judul || 'Konfirmasi Hapus';
                pesanModal.textContent = this.dataset.pesan || 'Yakin ingin menghapus data ini?';
                btnKonfirmasiHapus.href = this.dataset.url;
            } else {
                judulModal.textContent = 'Konfirmasi Hapus Transaksi';
                pesanModal.innerHTML = isiDefault;
                document.getElementById('hapusKet').textContent = this.dataset.ket;
                document.getElementById('hapusKode').textContent = this.dataset.kode;
                btnKonfirmasiHapus.href = 'hapus.php?id=' + encodeURIComponent(this.dataset.id);
            }
            modalHapus.hidden = false;
        });
    });

    btnBatalHapus.addEventListener('click', function () {
        modalHapus.hidden = true;
    });

    modalHapus.addEventListener('click', function (e) {
        if (e.target === modalHapus) modalHapus.hidden = true;
    });
}

// Checkbox pilih banyak dan hapus massal di tabel transaksi
const formHapusMassal = document.getElementById('formHapusMassal');
const pilihSemuaCb = document.getElementById('pilihSemuaTransaksi');
const barHapusMassal = document.getElementById('barHapusMassal');
const jumlahTerpilihEl = document.getElementById('jumlahTerpilih');
const btnBatalPilih = document.getElementById('btnBatalPilih');
const btnHapusMassal = document.getElementById('btnHapusMassal');

if (formHapusMassal && barHapusMassal) {
    const daftarCb = document.querySelectorAll('.cb-transaksi');

    function perbaruiStatusPilih() {
        let jml = 0;
        daftarCb.forEach(function (cb) {
            const baris = cb.closest('tr');
            if (cb.checked) {
                jml++;
                baris.classList.add('baris-terpilih');
            } else {
                baris.classList.remove('baris-terpilih');
            }
        });

        jumlahTerpilihEl.textContent = jml;
        barHapusMassal.hidden = (jml === 0);
        pilihSemuaCb.checked = (daftarCb.length > 0 && jml === daftarCb.length);
    }

    pilihSemuaCb.addEventListener('change', function () {
        daftarCb.forEach(function (cb) { cb.checked = pilihSemuaCb.checked; });
        perbaruiStatusPilih();
    });

    daftarCb.forEach(function (cb) {
        cb.addEventListener('change', perbaruiStatusPilih);
    });

    btnBatalPilih.addEventListener('click', function () {
        daftarCb.forEach(function (cb) { cb.checked = false; });
        perbaruiStatusPilih();
    });

    btnHapusMassal.addEventListener('click', function () {
        let jml = 0;
        daftarCb.forEach(function (cb) { if (cb.checked) jml++; });
        if (jml === 0) return;

        judulModal.textContent = 'Konfirmasi Hapus Massal';
        pesanModal.textContent = 'Anda yakin ingin menghapus ' + jml + ' transaksi yang dipilih sekaligus?';
        btnKonfirmasiHapus.hidden = true;
        btnSubmitHapusMassal.hidden = false;
        modalHapus.hidden = false;
    });

    btnSubmitHapusMassal.addEventListener('click', function () {
        formHapusMassal.submit();
    });
}

// Buka tutup menu navbar di layar HP
const btnMenuNav = document.getElementById('btnMenuNav');
const siteMenu = document.getElementById('site-menu');
if (btnMenuNav && siteMenu) {
    btnMenuNav.addEventListener('click', function () {
        const terbuka = siteMenu.classList.toggle('terbuka');
        btnMenuNav.setAttribute('aria-expanded', terbuka ? 'true' : 'false');
    });
}

// Tampilkan kolom ketik manual saat opsi Kategori "Lainnya" dipilih
const selectKategori = document.getElementById('kategori_pilih');
const inputKategori = document.getElementById('kategori_manual');
if (selectKategori && inputKategori) {
    function cekKategoriManual() {
        const lainnya = (selectKategori.value === 'Lainnya');
        inputKategori.hidden = !lainnya;
        inputKategori.required = lainnya;
        if (!lainnya) inputKategori.value = '';
    }

    selectKategori.addEventListener('change', cekKategoriManual);
    cekKategoriManual();
}

// Tombol Lihat/Tutup password dan tutup kotak notifikasi
document.querySelectorAll('.btn-toggle-sandi').forEach(function (tombol) {
    tombol.addEventListener('click', function () {
        const input = document.getElementById(this.dataset.target);
        if (!input) return;
        const sembunyi = (input.type === 'password');
        input.type = sembunyi ? 'text' : 'password';
        this.textContent = sembunyi ? 'Tutup' : 'Lihat';
    });
});

document.querySelectorAll('.alert-close').forEach(function (tombol) {
    tombol.addEventListener('click', function () {
        this.closest('.alert').remove();
    });
});
