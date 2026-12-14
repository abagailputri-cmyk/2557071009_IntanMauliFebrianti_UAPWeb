<?php
session_start();
require_once 'koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: auth.php");
    exit;
}

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kode_alat      = trim($_POST['kode_alat']);
    $nama_alat      = trim($_POST['nama_alat']);
    $kategori       = trim($_POST['kategori']);
    $jumlah         = (int) $_POST['jumlah'];
    $kondisi        = isset($_POST['kondisi']) ? $_POST['kondisi'] : 'Baik';
    $perlengkapan   = isset($_POST['perlengkapan']) ? implode(", ", $_POST['perlengkapan']) : 'Tidak ada';
    $tanggal_pinjam = $_POST['tanggal_pinjam'];
    $jam_pinjam     = $_POST['jam_pinjam'];

    if (empty($kode_alat) || empty($nama_alat) || $jumlah < 1) {
        $error = "Kode alat, nama alat, dan jumlah unit minimal 1 wajib diisi.";
    } else {
        $stmt = $conn->prepare("INSERT INTO peminjaman (kode_alat, nama_alat, kategori, jumlah, kondisi, perlengkapan, tanggal_pinjam, jam_pinjam) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssissss", $kode_alat, $nama_alat, $kategori, $jumlah, $kondisi, $perlengkapan, $tanggal_pinjam, $jam_pinjam);

        if ($stmt->execute()) {
            header("Location: index.php?status=tambah");
            exit;
        } else {
            $error = "Gagal menyimpan data peminjaman.";
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catat Peminjaman - SIM-LAB</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header id="main-header">
        <div class="brand">
            <img src="assets/logo.jpg" alt="Logo Laboratorium" width="44" height="44">
            <div>
                <h1>SIM-LAB</h1>
                <p>Petugas: <strong><?= htmlspecialchars($_SESSION['nama']) ?></strong></p>
            </div>
        </div>
        <nav>
            <ul>
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="index.php">Data Peminjaman</a></li>
                <li><a href="tambah.php" class="active">Catat Peminjaman</a></li>
                <li><a href="logout.php" class="btn-logout">Logout</a></li>
            </ul>
        </nav>
    </header>

    <main class="container">
        <section class="card">
            <h2>Catat Peminjaman Inventaris Baru</h2>

            <?php if (!empty($error)): ?>
                <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <form action="tambah.php" method="POST">
                <fieldset>
                    <legend>Formulir Transaksi Peminjaman Alat</legend>

                    <input type="hidden" name="petugas_pencatat" value="<?= htmlspecialchars($_SESSION['nama']) ?>">

                    <div class="form-grid">
                        <div class="form-group">
                            <label for="kode_alat">Kode Alat (Pilih/Ketik)</label>
                            <input type="text" id="kode_alat" name="kode_alat" list="kode-list" placeholder="Contoh: LAB-PRJ-01" required>
                            <datalist id="kode-list">
                                <option value="LAB-PRJ-01">Proyektor Epson</option>
                                <option value="LAB-RTR-02">Router MikroTik</option>
                                <option value="LAB-KBL-03">Kabel LAN UTP Cat6</option>
                                <option value="LAB-MLT-04">Multimeter Digital</option>
                                <option value="LAB-AUD-05">Sound System Portable</option>
                            </datalist>
                        </div>

                        <div class="form-group">
                            <label for="nama_alat">Nama Alat / Perangkat</label>
                            <input type="text" id="nama_alat" name="nama_alat" placeholder="Nama lengkap perangkat" required>
                        </div>

                        <div class="form-group">
                            <label for="kategori">Kategori Perangkat</label>
                            <select id="kategori" name="kategori" required>
                                <?php foreach ($daftar_kategori as $kat): ?>
                                    <option value="<?= htmlspecialchars($kat) ?>"><?= htmlspecialchars($kat) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="jumlah">Jumlah Unit</label>
                            <input type="number" id="jumlah" name="jumlah" min="1" max="50" value="1" required>
                        </div>

                        <div class="form-group">
                            <label for="tanggal_pinjam">Tanggal Pinjam</label>
                            <input type="date" id="tanggal_pinjam" name="tanggal_pinjam" value="<?= date('Y-m-d') ?>" required>
                        </div>

                        <div class="form-group">
                            <label for="jam_pinjam">Jam Pinjam</label>
                            <input type="time" id="jam_pinjam" name="jam_pinjam" value="<?= date('H:i') ?>" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Kondisi Alat Saat Dipinjam</label>
                        <div class="inline-options">
                            <label><input type="radio" name="kondisi" value="Baik" checked required> Baik</label>
                            <label><input type="radio" name="kondisi" value="Perlu Kalibrasi"> Perlu Kalibrasi</label>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Kelengkapan Tambahan</label>
                        <div class="inline-options">
                            <label><input type="checkbox" name="perlengkapan[]" value="Kabel Power"> Kabel Power</label>
                            <label><input type="checkbox" name="perlengkapan[]" value="Tas/Case"> Tas/Case</label>
                            <label><input type="checkbox" name="perlengkapan[]" value="Manual Book"> Manual Book</label>
                            <label><input type="checkbox" name="perlengkapan[]" value="Kabel HDMI/LAN"> Kabel HDMI/LAN</label>
                        </div>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">Simpan Data</button>
                        <a href="index.php" class="btn btn-outline">Batal</a>
                    </div>
                </fieldset>
            </form>
        </section>
    </main>

    <footer>
        <p>&copy; 2026 <?= NAMA_LAB ?></p>
    </footer>
</body>
</html>