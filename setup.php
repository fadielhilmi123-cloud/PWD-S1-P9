<?php
require "config.php";

$jumlah = (int)$conn->query("SELECT COUNT(*) AS total FROM buku")->fetch_assoc()["total"];

if ($jumlah === 0) {
    $data = [
        ["Laskar Pelangi", "Andrea Hirata", "Fiksi", "Edisi 1", 12],
        ["Bumi Manusia", "Pramoedya Ananta Toer", "Sejarah", "Edisi 2", 8],
        ["Belajar Pemrograman Java", "Abdul Kadir", "Teknologi", "Edisi 3", 5]
    ];

    $stmt = $conn->prepare("INSERT INTO buku (judul, penulis, kategori, edisi, stok) VALUES (?, ?, ?, ?, ?)");
    foreach ($data as $buku) {
        $stmt->bind_param("ssssi", $buku[0], $buku[1], $buku[2], $buku[3], $buku[4]);
        $stmt->execute();
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Setup Perpustakaan</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body class="setup-page">
<main class="setup-card">
    <div class="eyebrow">SYSTEM INITIALIZATION</div>
    <h1>Perpustakaan siap digunakan.</h1>
    <p>Database <b>db_perpustakaan</b> dan tabel buku sudah diperiksa atau dibuat secara otomatis.</p>
    <a class="button" href="index.php">BUKA DASHBOARD →</a>
</main>
</body>
</html>
