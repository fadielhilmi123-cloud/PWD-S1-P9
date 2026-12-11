<?php
$host = "localhost";
$user = "root";
$password = "";
$dbname = "db_perpustakaan";

$conn = new mysqli($host, $user, $password);
if ($conn->connect_error) {
    die("Koneksi MySQL gagal: " . $conn->connect_error);
}

$conn->query("CREATE DATABASE IF NOT EXISTS `$dbname` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
$conn->select_db($dbname);
$conn->set_charset("utf8mb4");

$conn->query("
    CREATE TABLE IF NOT EXISTS buku (
        id INT AUTO_INCREMENT PRIMARY KEY,
        judul VARCHAR(150) NOT NULL,
        penulis VARCHAR(100) NOT NULL,
        kategori VARCHAR(60) NOT NULL,
        edisi VARCHAR(50) NOT NULL,
        stok INT NOT NULL DEFAULT 0
    )
");
?>
