<?php

require_once __DIR__ . '/includes/bootstrap.php';
$google = require __DIR__ . '/config/google.php';

$error = $_SESSION['gagal_login'] ?? null;
unset($_SESSION['gagal_login']);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && bolehModeDemo($google) && hash_equals(csrfToken(), input('csrf'))) {
    $owner = new Owner($db);
    if (!$owner->semua()) {
        $owner->tambah('Cepi Sunarya', 'owner@example.com');
    }
    masukSebagai($owner->semua()[0]);
    header('Location: index.php');
    exit;
}
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk - Rizki Motor</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body class="login">
    <div class="kartu-login">
        <img src="assets/logo.png" alt="Logo Rizki Motor" width="84">
        <h1>Masuk ke Sistem</h1>
        <p>Login atau registrasi menggunakan akun Google.</p>
        <?php if ($error): ?><p class="notif gagal"><?= e($error) ?></p><?php endif; ?>
        <?php if ($google['client_id'] !== ''): ?>
            <a class="tombol lebar" href="auth/google.php">Masuk dengan Google</a>
        <?php elseif (bolehModeDemo($google)): ?>
            <form method="post">
                <?= csrfInput() ?>
                <button class="lebar">Masuk mode demo (lokal)</button>
            </form>
            <p class="redup">Login Google aktif setelah config/google.php diisi.</p>
        <?php else: ?>
            <p class="notif gagal">Login Google belum dikonfigurasi.</p>
        <?php endif; ?>
    </div>
</body>
</html>
