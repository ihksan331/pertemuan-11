<?php
require_once __DIR__ . '/src/Database.php';
require_once __DIR__ . '/src/BukuRepository.php';

$db = (new Database())->getConnection();
$repo = new BukuRepository($db);

// Payload serangan SQL Injection
$inputJahat = "' OR '1'='1";

echo "=== 1. VERSI RENTAN (Tanpa Prepared Statement) ===\n";
$queryRentan = "SELECT * FROM buku WHERE judul = '$inputJahat'";
$hasilRentan = $db->query($queryRentan)->fetchAll();
echo "Input: $inputJahat\n";
echo "Jumlah data bocor: " . count($hasilRentan) . " baris (SEMUA data tampil!)\n\n";

echo "=== 2. VERSI AMAN (PDO Prepared Statement) ===\n";
$hasilAman = $repo->findByJudul($inputJahat);
echo "Input: $inputJahat\n";
echo "Jumlah data bocor: " . count($hasilAman) . " baris (AMAN, serangan gagal!)\n";