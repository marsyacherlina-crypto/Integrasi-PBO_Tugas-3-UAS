<?php

require_once __DIR__ . '/../includes/bootstrap.php';
require_once __DIR__ . '/../includes/layout.php';
wajibLogin();

$model = new Faktur($db);
$faktur = is_string($_GET['no'] ?? null) ? $model->cariById($_GET['no']) : null;
if (!$faktur) {
    header('Location: faktur.php');
    exit;
}

$pembeli = new Pembeli($db);
$pembeli->setNama($faktur['nama_toko_pembeli']);

kepalaCetak('Faktur ' . $faktur['no_faktur']);
?>
<p>Tanggal: <?= e($faktur['tanggal']) ?><br><?= e($pembeli->tampilkanInfo()) ?></p>
<table>
    <tr><th>Barang</th><th>Jumlah</th><th>Harga Satuan</th><th>Jumlah Harga</th></tr>
    <?php foreach ($model->detail($faktur['no_faktur']) as $d): ?>
        <tr><td><?= e($d['nama_sparepart']) ?></td><td><?= e($d['jumlah']) ?></td><td><?= e(rupiah($d['harga_satuan'])) ?></td><td><?= e(rupiah($d['jumlah'] * $d['harga_satuan'])) ?></td></tr>
    <?php endforeach; ?>
</table>
<p>Subtotal: <?= e(rupiah($faktur['subtotal'])) ?><br>Diskon: <?= e(rupiah($faktur['diskon'])) ?><br><strong>Total: <?= e(rupiah($faktur['total'])) ?></strong></p>
<?php kakiCetak('Faktur dicetak'); ?>
