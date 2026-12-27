<?php

require_once __DIR__ . '/../includes/bootstrap.php';
$config = require __DIR__ . '/../config/google.php';

$state = $_SESSION['oauth_state'] ?? '';
unset($_SESSION['oauth_state']);

try {
    if ($state === '' || !is_string($_GET['state'] ?? null) || !hash_equals($state, $_GET['state'])
        || !is_string($_GET['code'] ?? null)) {
        throw new RuntimeException('Login dibatalkan atau tidak valid.');
    }
    $profil = (new GoogleAuth($config))->profil($_GET['code']);
    if (!in_array(strtolower($profil['email']), array_map('strtolower', $config['email_diizinkan']), true)) {
        throw new RuntimeException('Akun ini tidak diizinkan mengakses sistem.');
    }

    $owner = new Owner($db);
    $cocok = fn () => current(array_filter($owner->semua(), fn ($o) => strcasecmp($o['email'], $profil['email']) === 0));
    $data = $cocok();
    if (!$data) {
        // registrasi otomatis saat login pertama
        $owner->tambah(mb_substr($profil['name'] ?? 'Owner', 0, 30), $profil['email'], $profil['sub']);
        $data = $cocok();
    } elseif ($data['google_id'] !== $profil['sub']) {
        $owner->ubah((int) $data['id_owner'], $data['nama'], $data['email'], $profil['sub']);
    }
    masukSebagai($data);
    header('Location: ../index.php');
} catch (Exception $ex) {
    $_SESSION['gagal_login'] = $ex instanceof PDOException ? 'Terjadi kesalahan database.' : $ex->getMessage();
    header('Location: ../login.php');
}
