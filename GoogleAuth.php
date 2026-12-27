<?php

/** Login Google (OAuth 2.0). Kata sandi diketik di halaman Google, bukan di aplikasi ini. */
final class GoogleAuth
{
    public function __construct(private array $config)
    {
    }

    public function urlLogin(string $state): string
    {
        return 'https://accounts.google.com/o/oauth2/v2/auth?' . http_build_query([
            'client_id'     => $this->config['client_id'],
            'redirect_uri'  => $this->config['redirect_uri'],
            'response_type' => 'code',
            'scope'         => 'openid email profile',
            'state'         => $state,
            'prompt'        => 'select_account',
        ]);
    }

    /** Menukar kode dari Google menjadi data profil (sub, email, name). */
    public function profil(string $kode): array
    {
        $token = $this->minta('https://oauth2.googleapis.com/token', [
            'method'  => 'POST',
            'header'  => 'Content-Type: application/x-www-form-urlencoded',
            'content' => http_build_query([
                'code'          => $kode,
                'client_id'     => $this->config['client_id'],
                'client_secret' => $this->config['client_secret'],
                'redirect_uri'  => $this->config['redirect_uri'],
                'grant_type'    => 'authorization_code',
            ]),
        ]);
        $profil = $this->minta('https://openidconnect.googleapis.com/v1/userinfo', [
            'header' => 'Authorization: Bearer ' . ($token['access_token'] ?? ''),
        ]);
        if (empty($profil['sub']) || empty($profil['email']) || empty($profil['email_verified'])) {
            throw new RuntimeException('Akun Google tidak dapat diverifikasi.');
        }
        return $profil;
    }

    private function minta(string $url, array $opsi): array
    {
        $hasil = @file_get_contents($url, false, stream_context_create(['http' => $opsi + ['timeout' => 15]]));
        if ($hasil === false) {
            throw new RuntimeException('Tidak dapat menghubungi Google. Periksa koneksi internet.');
        }
        return json_decode($hasil, true) ?: [];
    }
}
