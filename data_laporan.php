<?php

// Data bersama untuk halaman laporan dan versi cetaknya.
$tglValid = fn (string $k, string $bawaan) => is_string($_GET[$k] ?? null) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $_GET[$k]) ? $_GET[$k] : $bawaan;
$dari = $tglValid('dari', date('Y-m-01'));
$sampai = $tglValid('sampai', date('Y-m-d'));

$sparepart = (new Sparepart($db))->semua();
$mutasi = array_filter((new MutasiStok($db))->semua(), fn ($m) => $m['tanggal'] >= $dari && $m['tanggal'] <= $sampai);
$jumlahJenis = fn (string $jenis) => array_sum(array_column(array_filter($mutasi, fn ($m) => $m['jenis_mutasi'] === $jenis), 'jumlah'));
$stokTerkini = array_sum(array_column($sparepart, 'stok'));
$masuk = $jumlahJenis('masuk');
$keluar = $jumlahJenis('keluar');
$pengiriman = (new Faktur($db))->riwayatPengiriman($dari, $sampai);
