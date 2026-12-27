<?php

class Owner extends Pengguna
{
    private ?int $idOwner = null;
    private ?string $googleId = null;

    public function getIdOwner(): ?int
    {
        return $this->idOwner;
    }

    public function getGoogleId(): ?string
    {
        return $this->googleId;
    }

    public function setIdOwner(?int $idOwner): void
    {
        if ($idOwner !== null && $idOwner <= 0) {
            throw new InvalidArgumentException("ID owner tidak valid.");
        }
        $this->idOwner = $idOwner;
    }

    public function setGoogleId(?string $googleId): void
    {
        // String kosong disimpan NULL agar tidak bentrok dengan UNIQUE KEY
        $bersih = trim((string) $googleId);
        $this->googleId = $bersih === '' ? null : $bersih;
    }

    public function peran(): string
    {
        return 'Owner';
    }

    // Overriding
    public function tampilkanInfo(): string
    {
        $login = $this->googleId === null ? 'belum terhubung' : 'terhubung';
        return "Pemilik toko: " . parent::tampilkanInfo() . " | Akun Google {$login}";
    }

    public function cariById(int $id): ?array
    {
        $stmt = $this->conn->prepare("SELECT * FROM owner WHERE id_owner = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch() ?: null;
    }

    // --- CRUD ---
    public function tambah(string $nama, string $email, ?string $googleId = null): bool
    {
        $this->setNama($nama);
        $this->setEmail($email);
        $this->setGoogleId($googleId);

        $sql = "INSERT INTO owner (nama, email, google_id) VALUES (:nama, :email, :google_id)";
        $stmt = $this->conn->prepare($sql);
        $hasil = $stmt->execute([
            ':nama'      => $this->nama,
            ':email'     => $this->email,
            ':google_id' => $this->googleId,
        ]);

        if ($hasil) {
            $this->idOwner = (int) $this->conn->lastInsertId();
        }
        return $hasil;
    }

    public function semua(): array
    {
        $stmt = $this->conn->query("SELECT * FROM owner ORDER BY id_owner ASC");
        return $stmt->fetchAll();
    }

    public function cari(string $keyword): array
    {
        $sql = "SELECT * FROM owner WHERE nama LIKE :keyword OR email LIKE :keyword ORDER BY id_owner ASC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':keyword' => '%' . trim($keyword) . '%']);
        return $stmt->fetchAll();
    }

    public function ubah(int $idOwner, string $nama, string $email, ?string $googleId = null): bool
    {
        $this->setIdOwner($idOwner);
        $this->setNama($nama);
        $this->setEmail($email);
        $this->setGoogleId($googleId);

        $sql = "UPDATE owner SET nama = :nama, email = :email, google_id = :google_id WHERE id_owner = :id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            ':id'        => $this->idOwner,
            ':nama'      => $this->nama,
            ':email'     => $this->email,
            ':google_id' => $this->googleId,
        ]);
    }

    public function hapus(int $idOwner): bool
    {
        $this->setIdOwner($idOwner);
        $sql = "DELETE FROM owner WHERE id_owner = :id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([':id' => $this->idOwner]);
    }
}
