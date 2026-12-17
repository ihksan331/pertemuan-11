<?php
require_once __DIR__ . '/src/Database.php';
require_once __DIR__ . '/src/BukuRepository.php';

$db = (new Database())->getConnection();
$repo = new BukuRepository($db);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['tambah'])) {
    $judul = trim($_POST['judul'] ?? '');
    $penulis = trim($_POST['penulis'] ?? '');
    $tahun = (int)($_POST['tahun'] ?? 0);

    if ($judul !== '' && $penulis !== '' && $tahun > 0) {
        $repo->create($judul, $penulis, $tahun);
    }
    header('Location: index.php');
    exit;
}

if (isset($_GET['hapus'])) {
    $repo->delete((int)$_GET['hapus']);
    header('Location: index.php');
    exit;
}

$daftarBuku = $repo->findAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Buku - Lab 11 PDO</title>
    <style>
        body { font-family: sans-serif; max-width: 750px; margin: 30px auto; padding: 0 15px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        th { background: #f4f4f4; }
        form { display: flex; gap: 8px; flex-wrap: wrap; margin-bottom: 20px; }
        input, button { padding: 8px; }
    </style>
</head>
<body>
    <h2>Manajemen Buku (PDO CRUD)</h2>

    <form method="POST">
        <input type="text" name="judul" placeholder="Judul Buku" required>
        <input type="text" name="penulis" placeholder="Penulis" required>
        <input type="number" name="tahun" placeholder="Tahun" required>
        <button type="submit" name="tambah">Tambah Buku</button>
    </form>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Judul</th>
                <th>Penulis</th>
                <th>Tahun</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($daftarBuku as $b): ?>
            <tr>
                <td><?= htmlspecialchars((string)$b['id']) ?></td>
                <td><?= htmlspecialchars($b['judul']) ?></td>
                <td><?= htmlspecialchars($b['penulis']) ?></td>
                <td><?= htmlspecialchars((string)$b['tahun']) ?></td>
                <td><a href="?hapus=<?= (int)$b['id'] ?>" onclick="return confirm('Hapus buku ini?')">Hapus</a></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>