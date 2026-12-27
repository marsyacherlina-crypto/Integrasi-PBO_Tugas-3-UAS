<?php

require_once __DIR__ . '/../includes/bootstrap.php';
require_once __DIR__ . '/../includes/layout.php';
wajibLogin();
require __DIR__ . '/data_laporan.php';

$periode = http_build_query(['dari' => $dari, 'sampai' => $sampai]);

kepala('Laporan Stok');
?>
<div class="aksi">
    <form method="get" class="cari">
        <label>Dari <input type="date" name="dari" value="<?= e($dari) ?>"></label>
        <label>Sampai <input type="date" name="sampai" value="<?= e($sampai) ?>"></label>
        <button>Filter</button>
    </form>
    <a class="tombol" href="?<?= e($periode) ?>&amp;konfirmasi=1">Cetak Laporan</a>
</div>
<div class="grid">
    <section><h2>Stok Terkini</h2><p class="angka"><?= e($stokTerkini) ?></p></section>
    <section><h2>Barang Masuk</h2><p class="angka"><?= e($masuk) ?></p></section>
    <section><h2>Barang Keluar</h2><p class="angka"><?= e($keluar) ?></p></section>
</div>
<section>
    <h2>Stok per Barang (saat ini)</h2>
    <table>
        <tr><th>ID Sparepart</th><th>Nama Sparepart</th><th>Jenis</th><th>Stok</th><th>Stok Minimum</th></tr>
        <?php foreach ($sparepart as $s): ?>
            <tr><td><?= e($s['id_sparepart']) ?></td><td><?= e($s['nama_sparepart']) ?></td><td><?= e($s['nama_kategori']) ?></td><td><?= e($s['stok']) ?></td><td><?= e($s['stok_minimum']) ?></td></tr>
        <?php endforeach; ?>
    </table>
</section>
<section>
    <h2>Riwayat Pengiriman</h2>
    <table>
        <tr><th>Tanggal</th><th>Toko Tujuan</th><th>Nama Barang</th><th>Jumlah</th></tr>
        <?php foreach ($pengiriman as $p): ?>
            <tr><td><?= e($p['tanggal']) ?></td><td><?= e($p['nama_toko_pembeli']) ?></td><td><?= e($p['nama_sparepart']) ?></td><td><?= e($p['jumlah']) ?></td></tr>
        <?php endforeach; ?>
        <?php if (!$pengiriman): ?><tr><td colspan="4">Belum ada pengiriman pada periode ini.</td></tr><?php endif; ?>
    </table>
</section>
<section>
    <h2>Riwayat Mutasi Stok</h2>
    <table>
        <tr><th>Tanggal</th><th>Barang</th><th>Jenis</th><th>Jumlah</th><th>Keterangan</th></tr>
        <?php foreach ($mutasi as $m): ?>
            <tr><td><?= e($m['tanggal']) ?></td><td><?= e($m['nama_sparepart']) ?></td><td><?= e($m['jenis_mutasi']) ?></td><td><?= e($m['jumlah']) ?></td><td><?= e($m['keterangan']) ?></td></tr>
        <?php endforeach; ?>
    </table>
</section>
<?php if (isset($_GET['konfirmasi'])): ?>
    <div class="tirai"><div class="modal">
        <p>Apakah Anda yakin akan mencetak laporan stok?</p>
        <div class="aksi tengah">
            <a class="tombol" href="cetak_laporan.php?<?= e($periode) ?>">Ya, Cetak</a>
            <a class="tombol gelap" href="../index.php">Tidak, kembali ke menu utama</a>
        </div>
    </div></div>
<?php endif; ?>
<?php kaki(); ?>
