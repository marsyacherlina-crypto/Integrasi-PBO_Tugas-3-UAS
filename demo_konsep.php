<?php

require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/layout.php';

function coba(callable $f): string
{
    try {
        return (string) $f();
    } catch (Throwable $e) {
        return 'Ditolak (' . get_class($e) . '): ' . preg_replace('/, called in .*/', '', $e->getMessage());
    }
}

wajibLogin('');

$owner = new Owner($db);
$owner->setNama('Rizki');
$owner->setEmail('rizki@example.com');
$pembeli = new Pembeli($db);
$pembeli->setNama('Bengkel Maju Jaya');
$info = [];
$identitas = [];
foreach ([$owner, $pembeli] as $pengguna) {
    $info[] = $pengguna->tampilkanInfo();
    $identitas[] = $pengguna->identitas();
}

$contoh = [['id_sparepart' => 'SP-01', 'nama_sparepart' => 'Kampas Rem', 'nama_kategori' => 'Rem', 'stok' => 2, 'stok_minimum' => 5, 'harga' => 35000]];
$laporan = new LaporanStok($contoh);

$demo = [
    ['Inheritance', 'classes/Owner.php', 'Owner extends Pengguna', 'setNama()',
        'Data dan validasi nama/email cukup ditulis sekali di induk',
        'Owner adalah Pengguna: ' . ($owner instanceof Pengguna ? 'ya' : 'tidak')],
    ['Overriding', 'classes/Owner.php', 'Owner', 'tampilkanInfo()',
        'Informasi tiap tipe pengguna berbeda', $info[0]],
    ['Polimorfisme', 'demo_konsep.php', 'Pengguna', 'tampilkanInfo(), peran()',
        'Satu perulangan memanggil method yang sama, hasil mengikuti tipe objek',
        implode(' | ', $info) . ' || ' . implode(' | ', $identitas)],
    ['Final method', 'classes/Pengguna.php', 'Pengguna', 'identitas()',
        'Format identitas tidak boleh diubah turunan',
        'isFinal() = ' . var_export((new ReflectionMethod(Pengguna::class, 'identitas'))->isFinal(), true)],
    ['Final class', 'classes/LaporanStok.php', 'LaporanStok', '-',
        'Perhitungan laporan tidak boleh diwarisi/diubah',
        'isFinal() = ' . var_export((new ReflectionClass(LaporanStok::class))->isFinal(), true)],
    ['__call (benar)', 'classes/LaporanStok.php', 'LaporanStok', 'cariNama("rem")',
        'Method laporan dibatasi daftar nama dan jumlah argumen',
        coba(fn () => count($laporan->cariNama('rem')) . ' barang ditemukan')],
    ['__call (nama salah)', 'classes/LaporanStok.php', 'LaporanStok', 'hapusSemua()',
        'Nama di luar daftar ditolak', coba(fn () => $laporan->hapusSemua())],
    ['__call (argumen salah)', 'classes/LaporanStok.php', 'LaporanStok', 'cariNama()',
        'Jumlah argumen diperiksa', coba(fn () => $laporan->cariNama())],
    ['Analogi friend', 'classes/KartuStok.php', 'KartuStok, LaporanStok', 'bukaUntuk(LaporanStok)',
        'Data private hanya dibagikan ke objek LaporanStok',
        coba(fn () => (new KartuStok('SP-02', 'Busi', 'Pengapian', 1, 1, 1000))->bukaUntuk($owner))],
];

unset($laporan); // memicu destructor
$demo[] = ['Destructor', 'classes/LaporanStok.php, classes/CatatanSiklus.php', 'LaporanStok', '__destruct()',
    'Mencatat siklus objek (hanya catatan, bukan penyimpanan data)', implode(' -> ', CatatanSiklus::semua())];

kepala('Demo Konsep', '');
?>
<section>
    <table>
        <tr><th>Konsep</th><th>File</th><th>Kelas</th><th>Method</th><th>Alasan</th><th>Hasil</th></tr>
        <?php foreach ($demo as $baris): ?>
            <tr><?php foreach ($baris as $sel): ?><td><?= e($sel) ?></td><?php endforeach; ?></tr>
        <?php endforeach; ?>
    </table>
</section>
<?php kaki(); ?>
