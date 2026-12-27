<?php

/**
 * Analogi "friend": PHP tidak punya keyword friend, jadi data private hanya
 * dibuka lewat satu method publik yang meminta objek LaporanStok.
 */
final class KartuStok
{
    public function __construct(
        private string $id,
        private string $nama,
        private string $jenis,
        private int $stok,
        private int $stokMinimum,
        private float $harga
    ) {
    }

    public function bukaUntuk(LaporanStok $laporan): array
    {
        return [
            'id' => $this->id,
            'nama' => $this->nama,
            'jenis' => $this->jenis,
            'stok' => $this->stok,
            'stok_minimum' => $this->stokMinimum,
            'harga' => $this->harga,
        ];
    }
}
