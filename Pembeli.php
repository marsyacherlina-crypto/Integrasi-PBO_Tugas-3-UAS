<?php

/** Toko pembeli pada faktur. Bukan pengguna yang login (proposal: hanya Owner). */
class Pembeli extends Pengguna
{
    // Overriding: nama toko boleh sampai 100 karakter, sesuai kolom nama_toko_pembeli
    public function setNama(string $nama): void
    {
        $bersih = trim($nama);
        if ($bersih === '' || mb_strlen($bersih) > 100) {
            throw new InvalidArgumentException('Nama toko pembeli wajib diisi, maksimal 100 karakter.');
        }
        $this->nama = $bersih;
    }

    public function peran(): string
    {
        return 'Pembeli';
    }

    // Overriding: pembeli tidak punya email dan akun Google
    public function tampilkanInfo(): string
    {
        return "Toko pembeli: {$this->nama}";
    }
}
