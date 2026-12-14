<?php
session_start();
require_once 'koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: auth.php");
    exit;
}

$id = isset($_GET['id']) ? filter_var($_GET['id'], FILTER_VALIDATE_INT) : false;
if ($id === false || $id < 1) {
    header("Location: index.php");
    exit;
}

$stmt = $conn->prepare(
    "SELECT kode_alat, nama_alat, kategori, jumlah, kondisi, perlengkapan, tanggal_pinjam, jam_pinjam
     FROM peminjaman WHERE id = ?"
);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$formData = $result->fetch_assoc();
$stmt->close();

if (!$formData) {
    header("Location: index.php");
    exit;
}

$error = '';
$opsiPerlengkapan = ['Kabel Power', 'Tas/Case', 'Manual Book', 'Kabel HDMI/LAN'];
$kategori = $formData['kategori'];
$jumlah = (int) $formData['jumlah'];
$kondisi = $formData['kondisi'];
$perlengkapanDipilih = $formData['perlengkapan'] === 'Tidak ada'
    ? []
    : explode(', ', $formData['perlengkapan']);
$tanggalPinjam = $formData['tanggal_pinjam'];
$jamPinjam = substr($formData['jam_pinjam'], 0, 5);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kodeAlat = isset($_POST['kode_alat']) && is_string($_POST['kode_alat']) ? trim($_POST['kode_alat']) : '';
    $namaAlat = isset($_POST['nama_alat']) && is_string($_POST['nama_alat']) ? trim($_POST['nama_alat']) : '';
    $kategori = isset($_POST['kategori']) && is_string($_POST['kategori']) ? $_POST['kategori'] : '';
    $jumlah = isset($_POST['jumlah']) ? (int) $_POST['jumlah'] : 0;
    $kondisi = isset($_POST['kondisi']) && is_string($_POST['kondisi']) ? $_POST['kondisi'] : '';
    $tanggalPinjam = isset($_POST['tanggal_pinjam']) && is_string($_POST['tanggal_pinjam']) ? $_POST['tanggal_pinjam'] : '';
    $jamPinjam = isset($_POST['jam_pinjam']) && is_string($_POST['jam_pinjam']) ? $_POST['jam_pinjam'] : '';
    $perlengkapanTerkirim = isset($_POST['perlengkapan']) && is_array($_POST['perlengkapan'])
        ? array_filter($_POST['perlengkapan'], 'is_string')
        : [];
    $perlengkapanDipilih = array_values(array_intersect($opsiPerlengkapan, $perlengkapanTerkirim));
    $perlengkapan = $perlengkapanDipilih ? implode(", ", $perlengkapanDipilih) : 'Tidak ada';

    if (
        $kodeAlat === '' ||
        $namaAlat === '' ||
        !in_array($kategori, $daftar_kategori, true) ||
        $jumlah < 1 ||
        !in_array($kondisi, ['Baik', 'Perlu Kalibrasi'], true) ||
        $tanggalPinjam === '' ||
        $jamPinjam === ''
    ) {
        $error = 'Mohon lengkapi semua data dengan nilai yang valid.';
    } else {
        $stmt = $conn->prepare(
            "UPDATE peminjaman
             SET kode_alat = ?, nama_alat = ?, kategori = ?, jumlah = ?, kondisi = ?,
                 perlengkapan = ?, tanggal_pinjam = ?, jam_pinjam = ?
             WHERE id = ?"
        );
        $stmt->bind_param(
            "sssissssi",
            $kodeAlat,
            $namaAlat,
            $kategori,
            $jumlah,
            $kondisi,
            $perlengkapan,
            $tanggalPinjam,
            $jamPinjam,
            $id
        );

        if ($stmt->execute()) {
            $stmt->close();
            header("Location: index.php?status=edit");
            exit;
        }

        $error = 'Gagal memperbarui data peminjaman.';
        $stmt->close();
    }
} else {
    $kodeAlat = $formData['kode_alat'];
    $namaAlat = $formData['nama_alat'];
    $perlengkapan = $formData['perlengkapan'];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Peminjaman - SIM-LAB</title>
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
                <li><a href="index.php">Data Peminjaman</a></li>
                <li><a href="tambah.php">Catat Peminjaman</a></li>
                <li><a href="logout.php" class="btn-logout">Logout</a></li>
            </ul>
        </nav>
    </header>

    <main class="container">
        <section class="card">
            <h2>Edit Data Peminjaman</h2>
            <?php if ($error !== ''): ?>
                <div class="alert alert-error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
            <?php endif; ?>

            <form action="edit.php?id=<?= (int) $id ?>" method="POST">
                <fieldset>
                    <legend>Perbarui Transaksi Peminjaman</legend>
                    <input type="hidden" name="petugas_pencatat" value="<?= htmlspecialchars($_SESSION['nama'], ENT_QUOTES, 'UTF-8') ?>">

                    <div class="form-grid">
                        <div class="form-group">
                            <label for="kode_alat">Kode Alat</label>
                            <input type="text" id="kode_alat" name="kode_alat" list="kode-list" value="<?= htmlspecialchars($kodeAlat, ENT_QUOTES, 'UTF-8') ?>" required>
                            <datalist id="kode-list">
                                <option value="LAB-PRJ-01">
                                <option value="LAB-RTR-02">
                                <option value="LAB-KBL-03">
                                <option value="LAB-MLT-04">
                                <option value="LAB-AUD-05">
                            </datalist>
                        </div>
                        <div class="form-group">
                            <label for="nama_alat">Nama Alat / Perangkat</label>
                            <input type="text" id="nama_alat" name="nama_alat" value="<?= htmlspecialchars($namaAlat, ENT_QUOTES, 'UTF-8') ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="kategori">Kategori Perangkat</label>
                            <select id="kategori" name="kategori" required>
                                <?php foreach ($daftar_kategori as $itemKategori): ?>
                                    <option value="<?= htmlspecialchars($itemKategori, ENT_QUOTES, 'UTF-8') ?>" <?= $kategori === $itemKategori ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($itemKategori, ENT_QUOTES, 'UTF-8') ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="jumlah">Jumlah Unit</label>
                            <input type="number" id="jumlah" name="jumlah" min="1" max="50" value="<?= (int) $jumlah ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="tanggal_pinjam">Tanggal Pinjam</label>
                            <input type="date" id="tanggal_pinjam" name="tanggal_pinjam" value="<?= htmlspecialchars($tanggalPinjam, ENT_QUOTES, 'UTF-8') ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="jam_pinjam">Jam Pinjam</label>
                            <input type="time" id="jam_pinjam" name="jam_pinjam" value="<?= htmlspecialchars($jamPinjam, ENT_QUOTES, 'UTF-8') ?>" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Kondisi Alat Saat Dipinjam</label>
                        <div class="inline-options">
                            <label><input type="radio" name="kondisi" value="Baik" <?= $kondisi === 'Baik' ? 'checked' : '' ?> required> Baik</label>
                            <label><input type="radio" name="kondisi" value="Perlu Kalibrasi" <?= $kondisi === 'Perlu Kalibrasi' ? 'checked' : '' ?>> Perlu Kalibrasi</label>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Kelengkapan Tambahan</label>
                        <div class="inline-options">
                            <?php foreach ($opsiPerlengkapan as $opsi): ?>
                                <label>
                                    <input type="checkbox" name="perlengkapan[]" value="<?= htmlspecialchars($opsi, ENT_QUOTES, 'UTF-8') ?>" <?= in_array($opsi, $perlengkapanDipilih, true) ? 'checked' : '' ?>>
                                    <?= htmlspecialchars($opsi, ENT_QUOTES, 'UTF-8') ?>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                        <a href="index.php" class="btn btn-outline">Batal</a>
                    </div>
                </fieldset>
            </form>
        </section>
    </main>

    <footer>
        <p>&copy; 2026 <?= htmlspecialchars(NAMA_LAB, ENT_QUOTES, 'UTF-8') ?></p>
    </footer>
</body>
</html>