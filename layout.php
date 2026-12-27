<?php

function kepala(string $judul, string $akar = '../', ?string $error = null): void
{
    $pesan = $_SESSION['pesan'] ?? null;
    unset($_SESSION['pesan']);
    $menu = [
        'index.php' => ['Menu Utama', '▦'], 'pages/sparepart.php' => ['Data Spare Part', '⚙'],
        'pages/faktur.php' => ['Faktur', '▤'], 'pages/laporan.php' => ['Laporan Stok', '⛟'],
    ];
    $nama = $_SESSION['owner']['nama'] ?? '';
    ?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($judul) ?> - Rizki Motor</title>
    <link rel="stylesheet" href="<?= e($akar) ?>assets/style.css">
</head>
<body class="aplikasi">
<aside>
    <div class="merek">
        <img src="<?= e($akar) ?>assets/logo.png" alt="" width="64">
        <div><strong>Rizki Motor Cireunghas</strong><small>Inventory &amp; Distribution</small></div>
    </div>
    <h2>MENU</h2>
    <nav>
        <?php foreach ($menu as $url => [$teks, $ikon]): ?>
            <a href="<?= e($akar . $url) ?>"<?= $teks === $judul ? ' class="aktif"' : '' ?>><span><?= $ikon ?></span><?= e($teks) ?></a>
        <?php endforeach; ?>
    </nav>
    <a class="redup kecil" href="<?= e($akar) ?>demo_konsep.php">Demo Konsep PBO</a>
    <div class="profil"><i class="avatar"></i><div><strong><?= e($nama) ?></strong><small>Owner</small></div></div>
</aside>
<div class="isi">
    <header><h1><?= e($judul === 'Laporan Stok' ? 'Laporan Penjualan' : $judul) ?></h1></header>
    <main>
    <?php if ($pesan): ?><p class="notif ok"><?= e($pesan) ?></p><?php endif; ?>
    <?php if ($error): ?><p class="notif gagal"><?= e($error) ?></p><?php endif; ?>
    <?php
}

function kaki(): void
{
    echo "</main></div></body></html>";
}

/** Halaman putih khusus cetak. */
function kepalaCetak(string $judul): void
{
    ?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title><?= e($judul) ?></title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body class="cetak">
    <h1>Rizki Motor Cireunghas</h1>
    <h2><?= e($judul) ?></h2>
    <?php
}

function kakiCetak(string $pesan): void
{
    ?>
    <p class="aksi tanpa-cetak">
        <button onclick="window.print()">Cetak / Simpan PDF</button>
        <a class="tombol gelap" href="../index.php">Kembali ke menu utama</a>
    </p>
<div class="tirai tanpa-cetak" id="selesai" hidden><div class="modal">
        <p><span class="status aman"><?= e($pesan) ?></span></p>
        <a class="tombol" href="../index.php">Kembali ke menu utama</a>
    </div></div>
    <script>window.onafterprint = () => document.getElementById('selesai').hidden = false;</script>
</body></html>
    <?php
}
