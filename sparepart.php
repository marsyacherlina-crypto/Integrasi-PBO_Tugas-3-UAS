<?php

require_once __DIR__ . '/../includes/bootstrap.php';
require_once __DIR__ . '/../includes/layout.php';
wajibLogin();

$model = new Sparepart($db);
$mutasi = new MutasiStok($db);

$error = prosesPost(function (string $aksi) use ($model, $mutasi): string {
    if ($aksi === 'hapus') {
        $model->hapus(input('id'));
        return 'Sparepart dihapus.';
    }
    $id = wajib('id', 'ID sparepart', 50);
    if ($aksi === 'masuk') {
        $mutasi->tambah($id, idOwner(), 'masuk', bilangan(input('jumlah'), 'Jumlah', 1), mb_substr(input('keterangan'), 0, 255), date('Y-m-d'));
        return 'Barang masuk dicatat.';
    }
    $kategori = bilangan(input('id_kategori'), 'Jenis', 1);
    $nama = wajib('nama', 'Nama sparepart', 100);
    $stok = bilangan(input('stok'), 'Stok');
    $min = bilangan(input('stok_minimum'), 'Stok minimum');
    $harga = uang('harga', 'Harga');

    if ($aksi === 'ubah') {
        $lama = $model->cariById($id) ?? throw new RuntimeException('Sparepart tidak ditemukan.');
        $model->ubah($id, $kategori, $nama, (int) $lama['stok'], $min, $harga);
        // Stok fisik berbeda dengan sistem: dicatat sebagai penyesuaian
        if ($stok !== (int) $lama['stok']) {
            $mutasi->tambah($id, idOwner(), 'penyesuaian', $stok, "Stok opname: {$lama['stok']} menjadi {$stok}", date('Y-m-d'));
        }
        return 'Perubahan disimpan.';
    }
    $model->tambah($id, $kategori, $nama, $stok, $min, $harga);
    return 'Sparepart ditambahkan.';
});

$edit = is_string($_GET['edit'] ?? null) ? $model->cariById($_GET['edit']) : null;
$hapus = is_string($_GET['hapus'] ?? null) ? $model->cariById($_GET['hapus']) : null;
$cari = is_string($_GET['q'] ?? null) ? trim($_GET['q']) : '';
$semua = $model->semua();
$daftar = $semua;
if ($cari !== '') {
    $cocok = array_column($model->cari($cari), 'id_sparepart');
    $daftar = array_filter($semua, fn ($s) => in_array($s['id_sparepart'], $cocok, true));
}
$kategori = (new Kategori($db))->semua();
$dariUbahTambah = in_array(input('aksi'), ['tambah', 'ubah'], true);
$isi = fn (string $pos, string $kolom, mixed $bawaan = '') => $dariUbahTambah ? input($pos) : (string) ($edit[$kolom] ?? $bawaan);

kepala('Data Spare Part', '../', $error);
?>
<section>
    <form method="get" class="cari">
        <input name="q" placeholder="Cari spare part" value="<?= e($cari) ?>"><button>Cari</button>
    </form>
    <table>
        <tr><th>ID Sparepart</th><th>Nama Sparepart</th><th>Jenis</th><th>Stok</th><th>Harga</th><th>Status</th><th>Aksi</th></tr>
        <?php foreach ($daftar as $s): $u = urlencode($s['id_sparepart']); $kritis = $s['stok'] <= $s['stok_minimum']; ?>
            <tr>
                <td><?= e($s['id_sparepart']) ?></td><td><?= e($s['nama_sparepart']) ?></td><td><?= e($s['nama_kategori']) ?></td>
                <td><?= e($s['stok']) ?></td><td><?= e(rupiah($s['harga'])) ?></td>
                <td><span class="status <?= $kritis ? 'kritis' : 'aman' ?>"><?= $kritis ? 'Kritis' : 'Aman' ?></span></td>
                <td><a class="tombol" href="?edit=<?= e($u) ?>">Edit</a> <a class="tombol gelap" href="?hapus=<?= e($u) ?>">Hapus</a></td>
            </tr>
        <?php endforeach; ?>
        <?php if (!$daftar): ?><tr><td colspan="7">Data tidak ditemukan.</td></tr><?php endif; ?>
    </table>
</section>
<section>
    <h2><?= $edit ? 'Edit Data Sparepart' : 'Tambahkan Data Sparepart' ?></h2>
    <form method="post" class="isian">
        <?= csrfInput() ?>
        <input type="hidden" name="aksi" value="<?= $edit ? 'ubah' : 'tambah' ?>">
        <label>ID Sparepart <input name="id" maxlength="50" required <?= $edit ? 'readonly' : '' ?> value="<?= e($isi('id', 'id_sparepart')) ?>"></label>
        <label><span>Jenis (<a href="kategori.php">kelola jenis</a>)</span>
            <select name="id_kategori" required>
                <?php foreach ($kategori as $k): ?>
                    <option value="<?= e($k['id_kategori']) ?>" <?= $isi('id_kategori', 'id_kategori') === (string) $k['id_kategori'] ? 'selected' : '' ?>><?= e($k['nama_kategori']) ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <label>Nama Sparepart <input name="nama" maxlength="100" required value="<?= e($isi('nama', 'nama_sparepart')) ?>"></label>
        <label>Stok <input type="number" name="stok" min="0" required value="<?= e($isi('stok', 'stok', '0')) ?>"></label>
        <label>Harga (Rp) <input type="number" name="harga" min="0" required value="<?= e($isi('harga', 'harga') === '' ? '' : (float) $isi('harga', 'harga')) ?>"></label>
        <label>Stok minimum <input type="number" name="stok_minimum" min="0" required value="<?= e($isi('stok_minimum', 'stok_minimum', '0')) ?>"></label>
        <div class="aksi">
            <button><?= $edit ? 'Simpan Perubahan' : 'Tambahkan Data' ?></button>
            <a class="tombol gelap" href="sparepart.php">Batal</a>
        </div>
    </form>
</section>
<section>
    <h2>Barang Masuk</h2>
    <form method="post" action="sparepart.php" class="isian">
        <?= csrfInput() ?>
        <input type="hidden" name="aksi" value="masuk">
        <label>Sparepart
            <select name="id" required>
                <?php foreach ($semua as $s): ?><option value="<?= e($s['id_sparepart']) ?>"><?= e($s['nama_sparepart']) ?></option><?php endforeach; ?>
            </select>
        </label>
        <label>Jumlah masuk <input type="number" name="jumlah" min="1" required></label>
        <label>Keterangan <input name="keterangan" maxlength="255"></label>
        <div><button>Catat</button></div>
    </form>
</section>
<?php
if ($hapus) {
    modalHapus($hapus['id_sparepart'], 'sparepart.php');
}
kaki();
