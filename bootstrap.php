<?php

session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Lax', 'use_strict_mode' => true]);

require_once __DIR__ . '/../config/Database.php';
foreach (['CatatanSiklus', 'Pengguna', 'Owner', 'Pembeli', 'Kategori', 'Sparepart', 'MutasiStok', 'Faktur', 'KartuStok', 'LaporanStok', 'GoogleAuth'] as $kelas) {
    require_once __DIR__ . "/../classes/{$kelas}.php";
}

try {
    $db = (new Database())->getKoneksi();
} catch (RuntimeException $e) {
    error_log($e->getMessage());
    exit('Koneksi database gagal. Pastikan MySQL aktif, schema.sql sudah diimpor, dan config/Database.php sesuai.');
}

/** Escaping keluaran */
function e(mixed $teks): string
{
    return htmlspecialchars((string) $teks, ENT_QUOTES, 'UTF-8');
}

function rupiah(mixed $angka): string
{
    return 'Rp' . number_format((float) $angka, 0, ',', '.');
}

function csrfToken(): string
{
    return $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
}

function csrfInput(): string
{
    return '<input type="hidden" name="csrf" value="' . e(csrfToken()) . '">';
}

function input(string $kunci, string $bawaan = ''): string
{
    $nilai = $_POST[$kunci] ?? $bawaan;
    return is_string($nilai) ? trim($nilai) : '';
}

// ---- Validasi server-side ----
function wajib(string $kunci, string $label, int $maks): string
{
    $nilai = input($kunci);
    if ($nilai === '' || mb_strlen($nilai) > $maks) {
        throw new InvalidArgumentException("{$label} wajib diisi, maksimal {$maks} karakter.");
    }
    return $nilai;
}

function bilangan(string $nilai, string $label, int $min = 0): int
{
    $hasil = filter_var($nilai, FILTER_VALIDATE_INT, ['options' => ['min_range' => $min]]);
    if ($hasil === false) {
        throw new InvalidArgumentException("{$label} harus bilangan bulat minimal {$min}.");
    }
    return $hasil;
}

function uang(string $kunci, string $label): float
{
    $nilai = input($kunci);
    if (!is_numeric($nilai) || (float) $nilai < 0) {
        throw new InvalidArgumentException("{$label} harus angka dan tidak negatif.");
    }
    return (float) $nilai;
}

function tanggal(string $kunci): string
{
    $nilai = input($kunci);
    $d = DateTime::createFromFormat('Y-m-d', $nilai);
    if (!$d || $d->format('Y-m-d') !== $nilai) {
        throw new InvalidArgumentException("Tanggal tidak valid.");
    }
    return $nilai;
}

/**
 * Memproses form POST: cek CSRF, jalankan aksi, lalu redirect (Post/Redirect/Get).
 * Mengembalikan pesan error bila gagal, agar halaman bisa menampilkannya.
 */
function prosesPost(callable $aksi): ?string
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        return null;
    }
    if (!hash_equals(csrfToken(), input('csrf'))) {
        http_response_code(403);
        return 'Token CSRF tidak valid. Muat ulang halaman lalu coba lagi.';
    }
    try {
        $_SESSION['pesan'] = $aksi(input('aksi'));
        $tujuan = $_SESSION['tujuan'] ?? basename($_SERVER['SCRIPT_NAME']);
        unset($_SESSION['tujuan']);
        header('Location: ' . $tujuan);
        exit;
    } catch (PDOException $ex) {
        error_log($ex->getMessage());
        return match ((int) ($ex->errorInfo[1] ?? 0)) {
            1062 => 'Data dengan ID/email tersebut sudah ada.',
            1451 => 'Data tidak bisa dihapus karena masih dipakai riwayat stok, faktur, atau data lain.',
            1452 => 'Data referensi tidak ditemukan.',
            default => 'Terjadi kesalahan database.',
        };
    } catch (InvalidArgumentException | RuntimeException $ex) {
        return $ex->getMessage();
    }
}

// ---- Login ----
function wajibLogin(string $akar = '../'): void
{
    if (empty($_SESSION['owner'])) {
        header("Location: {$akar}login.php");
        exit;
    }
}

function masukSebagai(array $owner): void
{
    session_regenerate_id(true);
    $_SESSION['owner'] = ['id' => (int) $owner['id_owner'], 'nama' => $owner['nama']];
}

function idOwner(): int
{
    return (int) $_SESSION['owner']['id'];
}

/** Mode demo hanya untuk laptop sendiri selama Client ID Google belum diisi. */
function bolehModeDemo(array $google): bool
{
    return $google['client_id'] === '' && in_array($_SERVER['REMOTE_ADDR'] ?? '', ['127.0.0.1', '::1'], true);
}

/** Jendela konfirmasi hapus sesuai wireframe (tanpa JavaScript). */
function modalHapus(string $id, string $batal, string $pesan = 'Data yang telah dihapus tidak akan bisa dipulihkan kembali!'): void
{
    ?>
    <div class="tirai"><div class="modal">
        <p><?= e($pesan) ?></p>
        <form method="post" action="<?= e($batal) ?>" class="aksi tengah">
            <?= csrfInput() ?>
            <input type="hidden" name="aksi" value="hapus">
            <input type="hidden" name="id" value="<?= e($id) ?>">
            <a class="tombol" href="<?= e($batal) ?>">Batalkan</a>
            <button class="gelap">Hapus</button>
        </form>
    </div></div>
    <?php
}
