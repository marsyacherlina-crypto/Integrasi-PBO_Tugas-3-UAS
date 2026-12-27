<?php

require_once __DIR__ . '/../includes/bootstrap.php';
require_once __DIR__ . '/../includes/layout.php';
wajibLogin();
require __DIR__ . '/data_laporan.php';

kepalaCetak('Laporan Persediaan');
?>
<p>Periode <?= e($dari) ?> s.d. <?= e($sampai) ?><br>Stok terkini: <?= e($stokTerkini) ?> | Barang masuk: <?= e($masuk) ?> | Barang keluar: <?= e($keluar) ?></p>
<table>
    <tr><th>ID</th><th>Nama</th><th>Jenis</th><th>Stok</th><th>Stok Minimum</th></tr>
    <?php foreach ($sparepart as $s): ?>
        <tr><td><?= e($s['id_sparepart']) ?></td><td><?= e($s['nama_sparepart']) ?></td><td><?= e($s['nama_kategori']) ?></td><td><?= e($s['stok']) ?></td><td><?= e($s['stok_minimum']) ?></td></tr>
    <?php endforeach; ?>
</table>
<h3>Riwayat Pengiriman</h3>
<table>
    <tr><th>Tanggal</th><th>Toko Tujuan</th><th>Nama Barang</th><th>Jumlah</th></tr>
    <?php foreach ($pengiriman as $p): ?>
        <tr><td><?= e($p['tanggal']) ?></td><td><?= e($p['nama_toko_pembeli']) ?></td><td><?= e($p['nama_sparepart']) ?></td><td><?= e($p['jumlah']) ?></td></tr>
    <?php endforeach; ?>
</table>
<?php kakiCetak('Laporan berhasil dicetak'); ?>
