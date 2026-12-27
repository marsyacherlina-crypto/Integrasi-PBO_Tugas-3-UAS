<?php

/**
 * @method array  stokMenipis()
 * @method float  totalNilai()
 * @method array  cariNama(string $kata)
 */
final class LaporanStok
{
    /** nama method virtual => jumlah argumen yang diizinkan */
    private const DIIZINKAN = ['stokMenipis' => 0, 'totalNilai' => 0, 'cariNama' => 1];

    private array $data = [];

    /** @param array $baris hasil Sparepart::semua() */
    public function __construct(array $baris)
    {
        foreach ($baris as $b) {
            $kartu = new KartuStok($b['id_sparepart'], $b['nama_sparepart'], $b['nama_kategori'], (int) $b['stok'], (int) $b['stok_minimum'], (float) $b['harga']);
            $this->data[] = $kartu->bukaUntuk($this);
        }
        CatatanSiklus::catat('LaporanStok dibuat (' . count($this->data) . ' barang)');
    }

    public function __call(string $nama, array $argumen): mixed
    {
        if (!array_key_exists($nama, self::DIIZINKAN)) {
            throw new BadMethodCallException("Method {$nama}() tidak tersedia.");
        }
        if (count($argumen) !== self::DIIZINKAN[$nama]) {
            throw new ArgumentCountError("{$nama}() membutuhkan " . self::DIIZINKAN[$nama] . " argumen.");
        }

        return match ($nama) {
            'stokMenipis' => array_values(array_filter($this->data, fn ($d) => $d['stok'] <= $d['stok_minimum'])),
            'totalNilai'  => (float) array_sum(array_map(fn ($d) => $d['stok'] * $d['harga'], $this->data)),
            'cariNama'    => array_values(array_filter($this->data, fn ($d) => stripos($d['nama'], (string) $argumen[0]) !== false)),
        };
    }

    public function __destruct()
    {
        CatatanSiklus::catat('LaporanStok dihancurkan');
    }
}
