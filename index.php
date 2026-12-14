<?php
session_start();
require_once 'koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: auth.php");
    exit;
}

$cari = isset($_GET['cari']) && is_string($_GET['cari']) ? trim($_GET['cari']) : '';
$kategoriFilter = isset($_GET['kategori']) && is_string($_GET['kategori']) ? $_GET['kategori'] : '';
if (!in_array($kategoriFilter, $daftar_kategori, true)) {
    $kategoriFilter = '';
}

$cariLike = '%' . $cari . '%';
$stmt = $conn->prepare(
    "SELECT id, kode_alat, nama_alat, kategori, jumlah, kondisi, perlengkapan, tanggal_pinjam, jam_pinjam
     FROM peminjaman
     WHERE (? = '' OR kode_alat LIKE ? OR nama_alat LIKE ? OR kategori LIKE ? OR kondisi LIKE ?)
       AND (? = '' OR kategori = ?)
     ORDER BY created_at DESC, id DESC"
);
$stmt->bind_param(
    "sssssss",
    $cari,
    $cariLike,
    $cariLike,
    $cariLike,
    $cariLike,
    $kategoriFilter,
    $kategoriFilter
);
$stmt->execute();
$dataPeminjaman = $stmt->get_result();

$pesanStatus = [
    'tambah' => 'Data peminjaman berhasil ditambahkan.',
    'edit' => 'Data peminjaman berhasil diperbarui.',
    'hapus' => 'Data peminjaman berhasil dihapus.'
];
$status = isset($_GET['status']) && is_string($_GET['status']) ? $_GET['status'] : '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Peminjaman - SIM-LAB</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header id="main-header">
        <div class="brand">
            <img src="assets/logo.jpg" alt="Logo Laboratorium" width="44" height="44">
            <div>
                <h1>SIM-LAB</h1>
                <p>Petugas: <strong><?= htmlspecialchars($_SESSION['nama'], ENT_QUOTES, 'UTF-8') ?></strong></p>
            </div>
        </div>
        <nav>
            <ul>
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="index.php" class="active">Data Peminjaman</a></li>
                <li><a href="tambah.php">Catat Peminjaman</a></li>
                <li><a href="logout.php" class="btn-logout">Logout</a></li>
            </ul>
        </nav>
    </header>

    <main class="container">
        <section class="card">
            <div class="section-header">
                <h2>Data Peminjaman Inventaris</h2>
                <a href="tambah.php" class="btn btn-primary">+ Catat Peminjaman</a>
            </div>

            <?php if (isset($pesanStatus[$status])): ?>
                <div class="alert alert-success"><?= htmlspecialchars($pesanStatus[$status], ENT_QUOTES, 'UTF-8') ?></div>
            <?php endif; ?>

            <form action="index.php" method="GET" class="filter-bar">
                <input type="search" name="cari" value="<?= htmlspecialchars($cari, ENT_QUOTES, 'UTF-8') ?>" placeholder="Cari kode, nama alat, kategori, atau kondisi" aria-label="Cari data peminjaman">
                <select name="kategori" aria-label="Filter kategori">
                    <option value="">Semua kategori</option>
                    <?php foreach ($daftar_kategori as $kategori): ?>
                        <option value="<?= htmlspecialchars($kategori, ENT_QUOTES, 'UTF-8') ?>" <?= $kategoriFilter === $kategori ? 'selected' : '' ?>>
                            <?= htmlspecialchars($kategori, ENT_QUOTES, 'UTF-8') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <button type="submit" class="btn btn-secondary">Cari / Filter</button>
                <a href="index.php" class="btn btn-outline">Reset</a>
            </form>

            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Kode Alat</th>
                            <th>Nama Alat</th>
                            <th>Kategori</th>
                            <th>Jumlah</th>
                            <th>Kondisi</th>
                            <th>Kelengkapan</th>
                            <th>Waktu Pinjam</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($dataPeminjaman->num_rows > 0): ?>
                            <?php while ($row = mysqli_fetch_assoc($dataPeminjaman)): ?>
                                <tr>
                                    <td><?= nomorUrut() ?></td>
                                    <td><?= htmlspecialchars($row['kode_alat'], ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><?= htmlspecialchars($row['nama_alat'], ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><?= htmlspecialchars($row['kategori'], ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><?= (int) $row['jumlah'] ?></td>
                                    <td>
                                        <span class="status-pill <?= $row['kondisi'] === 'Baik' ? 'pill-ok' : 'pill-warn' ?>">
                                            <?= htmlspecialchars($row['kondisi'], ENT_QUOTES, 'UTF-8') ?>
                                        </span>
                                    </td>
                                    <td><?= htmlspecialchars($row['perlengkapan'], ENT_QUOTES, 'UTF-8') ?></td>
                                    <td>
                                        <?= htmlspecialchars($row['tanggal_pinjam'], ENT_QUOTES, 'UTF-8') ?><br>
                                        <?= htmlspecialchars(substr($row['jam_pinjam'], 0, 5), ENT_QUOTES, 'UTF-8') ?>
                                    </td>
                                    <td>
                                        <div class="action-cell">
                                            <a href="edit.php?id=<?= (int) $row['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                                            <a href="hapus.php?id=<?= (int) $row['id'] ?>" class="btn btn-danger btn-sm btn-hapus">Hapus</a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="9" class="text-center">Belum ada data yang cocok.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </main>

    <footer>
        <p>&copy; 2026 <?= htmlspecialchars(NAMA_LAB, ENT_QUOTES, 'UTF-8') ?></p>
    </footer>
    <script src="script.js"></script>
</body>
</html>
<?php
$stmt->close();
?>