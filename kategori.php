<?php

require_once __DIR__ . '/../includes/bootstrap.php';
require_once __DIR__ . '/../includes/layout.php';
wajibLogin();

$model = new Kategori($db);

$error = prosesPost(function (string $aksi) use ($model): string {
    if ($aksi === 'hapus') {
        $model->hapus(bilangan(input('id'), 'ID', 1));
        return 'Kategori dihapus.';
    }
    $nama = wajib('nama', 'Nama kategori', 50);
    if ($aksi === 'ubah') {
        $model->ubah(bilangan(input('id'), 'ID', 1), $nama);
        return 'Kategori diubah.';
    }
    $model->tambah($nama);
    return 'Kategori ditambahkan.';
});

$edit = isset($_GET['edit']) ? $model->cariById((int) $_GET['edit']) : null;
$hapus = isset($_GET['hapus']) ? $model->cariById((int) $_GET['hapus']) : null;

kepala('Jenis Spare Part', '../', $error);
?>
<section>
    <h2><?= $edit ? 'Ubah kategori' : 'Tambah kategori' ?></h2>
    <form method="post" class="isian">
        <?= csrfInput() ?>
        <input type="hidden" name="aksi" value="<?= $edit ? 'ubah' : 'tambah' ?>">
        <input type="hidden" name="id" value="<?= e($edit['id_kategori'] ?? '') ?>">
        <label>Nama kategori <input name="nama" maxlength="50" required value="<?= e(input('nama', $edit['nama_kategori'] ?? '')) ?>"></label>
        <div class="aksi"><button>Simpan</button> <?php if ($edit): ?><a class="tombol gelap" href="kategori.php">Batal</a><?php endif; ?></div>
    </form>
</section>
<section>
    <table>
        <tr><th>ID</th><th>Nama</th><th>Aksi</th></tr>
        <?php foreach ($model->semua() as $k): ?>
            <tr>
                <td><?= e($k['id_kategori']) ?></td>
                <td><?= e($k['nama_kategori']) ?></td>
                <td><a class="tombol" href="?edit=<?= e($k['id_kategori']) ?>">Ubah</a> <a class="tombol gelap" href="?hapus=<?= e($k['id_kategori']) ?>">Hapus</a></td>
            </tr>
        <?php endforeach; ?>
    </table>
</section>
<p><a href="sparepart.php">Kembali ke Data Spare Part</a></p>
<?php
if ($hapus) {
    modalHapus((string) $hapus['id_kategori'], 'kategori.php');
}
kaki();
