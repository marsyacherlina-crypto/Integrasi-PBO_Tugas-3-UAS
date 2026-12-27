<?php

require_once __DIR__ . '/../includes/bootstrap.php';
$config = require __DIR__ . '/../config/google.php';

if ($config['client_id'] === '') {
    header('Location: ../login.php');
    exit;
}
$_SESSION['oauth_state'] = bin2hex(random_bytes(16));
header('Location: ' . (new GoogleAuth($config))->urlLogin($_SESSION['oauth_state']));
