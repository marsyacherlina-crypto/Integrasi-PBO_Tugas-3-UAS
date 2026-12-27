<?php

require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/layout.php';
wajibLogin('');

$sparepart = (new Sparepart($db))->semua();
$laporan = new LaporanStok($sparepart);
$menipis = $laporan->stokMenipis();
$ringkasan = [
    'Jenis Barang' => count($sparepart),
    'Total Stok' => array_sum(array_column($sparepart, 'stok')),
    'Stok Kritis' => count($menipis),
    'Nilai Persediaan' => rupiah($laporan->totalNilai()),
];

kepala('Menu Utama', '');
?>
<section class="sambutan">
    <i class="avatar besar"></i>
    <div><h2>Selamat Datang !</h2><div><?= e($_SESSION['owner']['nama']) ?> - Owner</div></div>
    <form method="post" action="logout.php"><?= csrfInput() ?><button>Keluar</button></form>
</section>
<div class="grid">
    <?php foreach ($ringkasan as $judul => $nilai): ?>
        <section><h2><?= e($judul) ?></h2><p class="angka"><?= e($nilai) ?></p></section>
    <?php endforeach; ?>
</div>
<section>
    <h2>Barang Perlu Segera Restock</h2>
    <table>
        <tr><th>ID Sparepart</th><th>Nama Sparepart</th><th>Jenis</th><th>Sisa</th><th>Status</th></tr>
        <?php foreach ($menipis as $m): ?>
            <tr>
                <td><?= e($m['id']) ?></td><td><?= e($m['nama']) ?></td><td><?= e($m['jenis']) ?></td><td><?= e($m['stok']) ?></td>
                <td><span class="status kritis">Kritis (segera restock)</span></td>
            </tr>
        <?php endforeach; ?>
        <?php if (!$menipis): ?><tr><td colspan="5">Semua stok aman.</td></tr><?php endif; ?>
    </table>
</section>
<?php kaki(); ?>
