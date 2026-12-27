<?php

/** Induk semua tipe pengguna (inheritance). */
abstract class Pengguna
{
    protected PDO $conn;
    protected string $nama = '';
    protected string $email = '';

    public function __construct(PDO $db)
    {
        $this->conn = $db;
    }

    public function getNama(): string
    {
        return $this->nama;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function setNama(string $nama): void
    {
        $bersih = trim($nama);
        if ($bersih === '' || mb_strlen($bersih) > 30) {
            throw new InvalidArgumentException("Nama wajib diisi, maksimal 30 karakter.");
        }
        $this->nama = $bersih;
    }

    public function setEmail(string $email): void
    {
        $bersih = trim($email);
        if (!filter_var($bersih, FILTER_VALIDATE_EMAIL) || strlen($bersih) > 50) {
            throw new InvalidArgumentException("Format email tidak valid (maksimal 50 karakter).");
        }
        $this->email = $bersih;
    }

    /** Wajib diisi setiap kelas turunan. */
    abstract public function peran(): string;

    /** Di-override kelas turunan. */
    public function tampilkanInfo(): string
    {
        return "{$this->nama} <{$this->email}>";
    }

    /** final: format identitas tidak boleh diubah kelas turunan. */
    final public function identitas(): string
    {
        return '[' . $this->peran() . '] ' . $this->nama;
    }
}
