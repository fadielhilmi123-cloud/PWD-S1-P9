<?php
require "config.php";

function aman($teks) {
    return htmlspecialchars((string)$teks, ENT_QUOTES, "UTF-8");
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $aksi = $_POST["aksi"] ?? "";
    $judul = trim($_POST["judul"] ?? "");
    $penulis = trim($_POST["penulis"] ?? "");
    $kategori = trim($_POST["kategori"] ?? "");
    $edisi = trim($_POST["edisi"] ?? "");
    $stok = filter_var($_POST["stok"] ?? null, FILTER_VALIDATE_INT);

    if ($judul !== "" && $penulis !== "" && $kategori !== "" && $edisi !== "" && $stok !== false && $stok >= 0) {
        if ($aksi === "tambah") {
            $stmt = $conn->prepare("INSERT INTO buku (judul, penulis, kategori, edisi, stok) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("ssssi", $judul, $penulis, $kategori, $edisi, $stok);
            $stmt->execute();
            $stmt->close();
        } elseif ($aksi === "edit") {
            $id = (int)($_POST["id"] ?? 0);
            $stmt = $conn->prepare("UPDATE buku SET judul=?, penulis=?, kategori=?, edisi=?, stok=? WHERE id=?");
            $stmt->bind_param("ssssii", $judul, $penulis, $kategori, $edisi, $stok, $id);
            $stmt->execute();
            $stmt->close();
        }
    }
    header("Location: index.php");
    exit;
}

if (isset($_GET["hapus"])) {
    $id = (int)$_GET["hapus"];
    $stmt = $conn->prepare("DELETE FROM buku WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    header("Location: index.php");
    exit;
}

$cari = trim($_GET["cari"] ?? "");
if ($cari !== "") {
    $kata = "%".$cari."%";
    $stmt = $conn->prepare("SELECT * FROM buku WHERE judul LIKE ? OR penulis LIKE ? ORDER BY id DESC");
    $stmt->bind_param("ss", $kata, $kata);
    $stmt->execute();
    $buku = $stmt->get_result();
} else {
    $buku = $conn->query("SELECT * FROM buku ORDER BY id DESC");
}

$totalJudul = (int)$conn->query("SELECT COUNT(*) AS total FROM buku")->fetch_assoc()["total"];
$totalStok = (int)$conn->query("SELECT COALESCE(SUM(stok),0) AS total FROM buku")->fetch_assoc()["total"];

$edit = null;
if (isset($_GET["edit"])) {
    $id = (int)$_GET["edit"];
    $stmt = $conn->prepare("SELECT * FROM buku WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $edit = $stmt->get_result()->fetch_assoc();
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Perpustakaan | Data Buku</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header class="topbar">
    <a class="brand" href="index.php"><span class="brand-mark">✦</span> ARCHIVE<span class="brand-light">/LIBRARY</span></a>
    <span class="system-tag">REPUBLIC ARCHIVE • DATA SYSTEM</span>
</header>

<main class="container">
    <section class="intro">
        <div class="eyebrow">LIBRARY MANAGEMENT SYSTEM</div>
        <h1>Data <span>Buku.</span></h1>
        <p>Kelola koleksi perpustakaan dalam satu sistem sederhana.</p>
    </section>

    <section class="stats">
        <article class="stat-card"><span>TOTAL JUDUL</span><strong><?= $totalJudul ?></strong></article>
        <article class="stat-card"><span>TOTAL STOK</span><strong><?= $totalStok ?></strong></article>
        <article class="stat-card accent-card"><span>STATUS SISTEM</span><strong>ONLINE</strong></article>
    </section>

    <section class="panel">
        <div class="panel-heading">
            <div>
                <div class="eyebrow">DATABASE RECORDS</div>
                <h2><?= $edit ? "Edit Data Buku" : "Tambah Buku" ?></h2>
            </div>
            <span class="panel-code">01 / CRUD</span>
        </div>

        <form method="POST" class="book-form">
            <input type="hidden" name="aksi" value="<?= $edit ? "edit" : "tambah" ?>">
            <?php if ($edit): ?><input type="hidden" name="id" value="<?= (int)$edit["id"] ?>"><?php endif; ?>
            <label>Judul Buku<input name="judul" required placeholder="Masukkan judul buku" value="<?= aman($edit["judul"] ?? "") ?>"></label>
            <label>Penulis<input name="penulis" required placeholder="Nama penulis" value="<?= aman($edit["penulis"] ?? "") ?>"></label>
            <label>Kategori<input name="kategori" required placeholder="Contoh: Teknologi" value="<?= aman($edit["kategori"] ?? "") ?>"></label>
            <label>Edisi<input name="edisi" required placeholder="Contoh: Edisi 1" value="<?= aman($edit["edisi"] ?? "") ?>"></label>
            <label>Stok<input type="number" name="stok" min="0" required placeholder="0" value="<?= aman($edit["stok"] ?? "") ?>"></label>
            <div class="form-buttons">
                <button class="button" type="submit"><?= $edit ? "SIMPAN PERUBAHAN" : "+ TAMBAH BUKU" ?></button>
                <?php if ($edit): ?><a class="button button-muted" href="index.php">BATAL</a><?php endif; ?>
            </div>
        </form>
    </section>

    <section class="panel table-panel">
        <div class="panel-heading table-heading">
            <div><div class="eyebrow">COLLECTION DATABASE</div><h2>Daftar Buku</h2></div>
            <form method="GET" class="search-form">
                <input name="cari" value="<?= aman($cari) ?>" placeholder="Cari judul / penulis...">
                <button class="button button-small">CARI</button>
                <?php if ($cari !== ""): ?><a class="button button-muted button-small" href="index.php">RESET</a><?php endif; ?>
            </form>
        </div>
        <div class="table-scroll">
            <table>
                <thead><tr><th>NO.</th><th>JUDUL & PENULIS</th><th>KATEGORI</th><th>EDISI</th><th>STOK</th><th>AKSI</th></tr></thead>
                <tbody>
                <?php $no=1; if ($buku->num_rows > 0): ?>
                    <?php while ($row = $buku->fetch_assoc()): ?>
                    <tr>
                        <td class="number"><?= $no++ ?></td>
                        <td><b><?= aman($row["judul"]) ?></b><small><?= aman($row["penulis"]) ?></small></td>
                        <td><?= aman($row["kategori"]) ?></td>
                        <td><?= aman($row["edisi"]) ?></td>
                        <td><span class="stock"><?= (int)$row["stok"] ?></span></td>
                        <td class="actions">
                            <a class="edit-link" href="index.php?edit=<?= (int)$row["id"] ?>">EDIT</a>
                            <a class="delete-link" href="index.php?hapus=<?= (int)$row["id"] ?>" onclick="return confirm('Hapus buku ini?')">HAPUS</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="6" class="empty">Belum ada data buku.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>
    <footer>ARCHIVE/LIBRARY <span>•</span> LOCAL DATABASE SYSTEM</footer>
</main>
</body>
</html>
