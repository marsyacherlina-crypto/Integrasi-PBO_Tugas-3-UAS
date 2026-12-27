<?php

require_once __DIR__ . '/../includes/bootstrap.php';
require_once __DIR__ . '/../includes/layout.php';
wajibLogin();

$model = new Faktur($db);
$barang = array_column((new Sparepart($db))->semua(), null, 'id_sparepart');

// Baris barang dari form
$baris = [];
foreach ((array) ($_POST['item'] ?? []) as $i => $id) {
    $jml = $_POST['jumlah'][$i] ?? '';
    $baris[] = ['id' => is_string($id) ? $id : '', 'jumlah' => is_string($jml) ? $jml : ''];
}

/** Mengubah baris form menjadi item transaksi yang valid. */
function ambilItem(array $baris): array
{
    $item = [];
    foreach ($baris as $b) {
        if ($b['id'] !== '') {
            $item[] = ['id_sparepart' => $b['id'], 'jumlah' => bilangan($b['jumlah'], 'Jumlah barang', 1)];
        }
    }
    if (!$item) {
        throw new InvalidArgumentException('Minimal pilih 1 barang.');
    }
    return $item;
}

// Total jumlah per barang, untuk status stok
$diminta = [];
foreach ($baris as $b) {
    $diminta[$b['id']] = ($diminta[$b['id']] ?? 0) + max(0, (int) $b['jumlah']);
}
$kurang = false;
foreach ($diminta as $id => $jml) {
    if (isset($barang[$id]) && $jml > $barang[$id]['stok']) {
        $kurang = true;
    }
}

$aksi = input('aksi');
$ringkasan = null;
$error = null;

if (in_array($aksi, ['cek', 'tambah_baris', 'simpan'], true) || str_starts_with($aksi, 'buang:')) {
    // Aksi pratinjau: belum ada data yang disimpan
    if (!hash_equals(csrfToken(), input('csrf'))) {
        $error = 'Token CSRF tidak valid. Muat ulang halaman.';
    } elseif ($aksi === 'tambah_baris') {
        $baris[] = ['id' => '', 'jumlah' => ''];
    } elseif (str_starts_with($aksi, 'buang:')) {
        unset($baris[(int) substr($aksi, 6)]);
        $baris = array_values($baris);
    } elseif ($aksi === 'simpan') {
        try {
            wajib('toko', 'Nama toko pembeli', 100);
            tanggal('tanggal');
            $item = ambilItem($baris);
            if (!$kurang) {
                $subtotal = 0;
                foreach ($item as $it) {
                    $b = $barang[$it['id_sparepart']] ?? throw new RuntimeException('Sparepart tidak ditemukan.');
                    $subtotal += $b['harga'] * $it['jumlah'];
                }
                $diskon = max(0, (float) input('diskon', '0'));
                $ringkasan = ['subtotal' => $subtotal, 'diskon' => $diskon, 'total' => max(0, $subtotal - $diskon)];
            }
        } catch (InvalidArgumentException | RuntimeException $ex) {
            $error = $ex->getMessage();
        }
    }
} else {
    $error = prosesPost(function (string $aksi) use ($model, $baris): string {
        if ($aksi === 'hapus') {
            $model->hapus(input('id'));
            return 'Faktur dibatalkan, stok dikembalikan.';
        }
        $toko = wajib('toko', 'Nama toko pembeli', 100);
        $tgl = tanggal('tanggal');
        $diskon = uang('diskon', 'Diskon');
        if ($aksi === 'ubah') {
            $model->ubah(wajib('no_faktur', 'Nomor faktur', 30), $tgl, $toko, $diskon);
            return 'Faktur diubah.';
        }
        // Cetak Faktur: simpan transaksi dan kurangi stok. Nomor dibuat oleh sistem.
        $no = $model->nomorBaru();
        $model->tambah($no, idOwner(), $tgl, $toko, ambilItem($baris), $diskon);
        $_SESSION['tujuan'] = 'faktur.php?sukses=' . urlencode($no);
        return "Faktur {$no} disimpan.";
    });
}

$gagalStok = ($aksi === 'simpan' || $aksi === 'cetak') && $kurang;
$baris = $baris ?: [['id' => '', 'jumlah' => '']];
$edit = is_string($_GET['edit'] ?? null) ? $model->cariById($_GET['edit']) : null;
$lihat = is_string($_GET['detail'] ?? null) ? $model->cariById($_GET['detail']) : null;
$hapus = is_string($_GET['hapus'] ?? null) ? $model->cariById($_GET['hapus']) : null;
$sukses = is_string($_GET['sukses'] ?? null) ? $model->cariById($_GET['sukses']) : null;

kepala('Faktur', '../', $error);
?>
<?php if ($edit): ?>
<section>
    <h2>Ubah Faktur <?= e($edit['no_faktur']) ?></h2>
    <form method="post" class="isian">
        <?= csrfInput() ?>
        <input type="hidden" name="aksi" value="ubah">
        <input type="hidden" name="no_faktur" value="<?= e($edit['no_faktur']) ?>">
        <label>Tanggal <input type="date" name="tanggal" required value="<?= e($edit['tanggal']) ?>"></label>
        <label>Nama Toko Pembeli <input name="toko" maxlength="100" required value="<?= e($edit['nama_toko_pembeli']) ?>"></label>
        <label>Diskon (Rp) <input type="number" name="diskon" min="0" required value="<?= e((float) $edit['diskon']) ?>"></label>
        <div class="aksi"><button>Simpan Perubahan</button><a class="tombol gelap" href="faktur.php">Batal</a></div>
    </form>
</section>
<?php else: ?>
<form method="post" action="faktur.php">
    <?= csrfInput() ?>
    <button class="tersembunyi" name="aksi" value="cek" tabindex="-1">Cek</button>
    <section>
        <h2>Buat Faktur</h2>
        <div class="isian">
            <label>No Faktur <input readonly value="<?= e($model->nomorBaru()) ?>"></label>
            <label>Tanggal <input type="date" name="tanggal" value="<?= e(input('tanggal', date('Y-m-d'))) ?>"></label>
            <label>Nama Toko Pembeli <input name="toko" maxlength="100" value="<?= e(input('toko')) ?>"></label>
        </div>
        <?php foreach ($baris as $i => $b): $s = $barang[$b['id']] ?? null; $cukup = $s && $diminta[$b['id']] <= $s['stok']; ?>
            <div class="baris">
                <label>Jenis Barang
                    <select name="item[]">
                        <option value="">- pilih -</option>
                        <?php foreach ($barang as $id => $x): ?>
                            <option value="<?= e($id) ?>" <?= $b['id'] === (string) $id ? 'selected' : '' ?>><?= e($x['nama_sparepart']) ?> (stok <?= e($x['stok']) ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </label>
                <label>Jumlah <input type="number" name="jumlah[]" min="1" value="<?= e($b['jumlah']) ?>"></label>
                <label>Harga Satuan <input readonly value="<?= e($s ? rupiah($s['harga']) : 'Rp') ?>"></label>
                <label>Penyesuaian stok
                    <?php if ($s && $b['jumlah'] !== ''): ?>
                        <span class="status <?= $cukup ? 'aman' : 'kritis' ?>"><?= $cukup ? 'Stok Cukup' : 'Stok Tidak Cukup' ?></span>
                    <?php else: ?><span class="status gelap">-</span><?php endif; ?>
                </label>
                <button class="gelap" name="aksi" value="buang:<?= e($i) ?>">Hapus</button>
            </div>
        <?php endforeach; ?>
        <div class="aksi"><button name="aksi" value="tambah_baris">+ Tambah Barang</button><button name="aksi" value="cek">Cek Stok</button></div>
        <div class="aksi"><button name="aksi" value="simpan">Simpan</button><a class="tombol gelap" href="faktur.php">Batal</a></div>
        <p class="redup">Setelah disimpan akan muncul ringkasan.</p>
    </section>
    <?php if ($gagalStok): ?>
        <p class="notif gagal">Data Transaksi GAGAL disimpan! Karena ada stok barang yang tidak cukup. Silakan periksa kembali data yang diinput!</p>
    <?php endif; ?>
    <?php if ($ringkasan): ?>
        <section>
            <h2>Ringkasan</h2>
            <p>Subtotal: <?= e(rupiah($ringkasan['subtotal'])) ?></p>
            <div class="cari"><label>Diskon (Rp) <input type="number" name="diskon" min="0" value="<?= e($ringkasan['diskon']) ?>"></label><button name="aksi" value="simpan">Hitung ulang</button></div>
            <p><strong>Total: <?= e(rupiah($ringkasan['total'])) ?></strong></p>
            <div class="aksi"><button name="aksi" value="cetak">Cetak Faktur</button><a class="tombol gelap" href="faktur.php">Batal</a></div>
        </section>
    <?php endif; ?>
</form>
<?php endif; ?>

<?php if ($lihat): ?>
<section>
    <h2>Detail <?= e($lihat['no_faktur']) ?> - <?= e($lihat['nama_toko_pembeli']) ?></h2>
    <table>
        <tr><th>Barang</th><th>Jumlah</th><th>Harga</th><th>Jumlah harga</th></tr>
        <?php foreach ($model->detail($lihat['no_faktur']) as $d): ?>
            <tr><td><?= e($d['nama_sparepart']) ?></td><td><?= e($d['jumlah']) ?></td><td><?= e(rupiah($d['harga_satuan'])) ?></td><td><?= e(rupiah($d['jumlah'] * $d['harga_satuan'])) ?></td></tr>
        <?php endforeach; ?>
    </table>
    <p>Subtotal <?= e(rupiah($lihat['subtotal'])) ?> | Diskon <?= e(rupiah($lihat['diskon'])) ?> | <strong>Total <?= e(rupiah($lihat['total'])) ?></strong></p>
    <a class="tombol" href="cetak_faktur.php?no=<?= e(urlencode($lihat['no_faktur'])) ?>">Cetak Faktur</a>
</section>
<?php endif; ?>

<section>
    <h2>Daftar Faktur</h2>
    <table>
        <tr><th>No Faktur</th><th>Tanggal</th><th>Toko Pembeli</th><th>Total</th><th>Aksi</th></tr>
        <?php foreach ($model->semua() as $f): $u = urlencode($f['no_faktur']); ?>
            <tr>
                <td><?= e($f['no_faktur']) ?></td><td><?= e($f['tanggal']) ?></td><td><?= e($f['nama_toko_pembeli']) ?></td><td><?= e(rupiah($f['total'])) ?></td>
                <td><a class="tombol gelap" href="?detail=<?= e($u) ?>">Detail</a> <a class="tombol" href="?edit=<?= e($u) ?>">Edit</a> <a class="tombol gelap" href="?hapus=<?= e($u) ?>">Batalkan</a></td>
            </tr>
        <?php endforeach; ?>
    </table>
</section>

<?php if ($sukses): ?>
    <div class="tirai"><div class="modal">
        <p><span class="status aman">Faktur <?= e($sukses['no_faktur']) ?> disimpan</span></p>
        <p>Stok sudah dikurangi otomatis.</p>
        <div class="aksi tengah">
            <a class="tombol" href="cetak_faktur.php?no=<?= e(urlencode($sukses['no_faktur'])) ?>">Cetak sekarang</a>
            <a class="tombol gelap" href="../index.php">Kembali ke menu utama</a>
        </div>
    </div></div>
<?php endif; ?>
<?php
if ($hapus) {
    modalHapus($hapus['no_faktur'], 'faktur.php', 'Batalkan faktur ini? Faktur akan dihapus dan stok dikembalikan.');
}
kaki();
