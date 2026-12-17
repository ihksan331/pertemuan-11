<?php

class BukuRepository
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    // READ: Ambil semua data
    public function findAll(): array
    {
        $stmt = $this->db->query("SELECT * FROM buku ORDER BY id DESC");
        return $stmt->fetchAll();
    }

    // READ: Ambil 1 data berdasarkan ID
    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM buku WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    // READ: Cari berdasarkan judul (Aman dari SQL Injection)
    public function findByJudul(string $judul): array
    {
        $stmt = $this->db->prepare("SELECT * FROM buku WHERE judul = :judul");
        $stmt->execute([':judul' => $judul]);
        return $stmt->fetchAll();
    }

    // CREATE: Tambah data baru
    public function create(string $judul, string $penulis, int $tahun): bool
    {
        $stmt = $this->db->prepare(
            "INSERT INTO buku (judul, penulis, tahun) VALUES (:judul, :penulis, :tahun)"
        );
        return $stmt->execute([
            ':judul' => $judul,
            ':penulis' => $penulis,
            ':tahun' => $tahun,
        ]);
    }

    // UPDATE: Ubah data
    public function update(int $id, string $judul, string $penulis, int $tahun): bool
    {
        $stmt = $this->db->prepare(
            "UPDATE buku SET judul = :judul, penulis = :penulis, tahun = :tahun WHERE id = :id"
        );
        return $stmt->execute([
            ':id' => $id,
            ':judul' => $judul,
            ':penulis' => $penulis,
            ':tahun' => $tahun,
        ]);
    }

    // DELETE: Hapus data
    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM buku WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }
}