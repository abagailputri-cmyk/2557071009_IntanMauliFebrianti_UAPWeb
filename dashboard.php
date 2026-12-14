<?php
session_start();
require_once 'koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: auth.php");
    exit;
}

$total_peminjaman = hitungTotalData('peminjaman');
$total_asisten    = hitungTotalData('users');

$q_unit = mysqli_query($conn, "SELECT COALESCE(SUM(jumlah), 0) AS total_unit FROM peminjaman");
$total_unit = mysqli_fetch_assoc($q_unit)['total_unit'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - SIM-LAB</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header id="main-header">
        <div class="brand">
            <img src="assets/logo.jpg" alt="Logo Laboratorium" width="44" height="44">
            <div>
                <h1>SIM-LAB</h1>
                <p>Halo, <strong><?= htmlspecialchars($_SESSION['nama']) ?></strong></p>
            </div>
        </div>
        <nav>
            <ul>
                <li><a href="dashboard.php" class="active">Dashboard</a></li>
                <li><a href="index.php">Data Peminjaman</a></li>
                <li><a href="tambah.php">Catat Peminjaman</a></li>
                <li><a href="#tata-tertib">Tata Tertib</a></li>
                <li><a href="https://www.unila.ac.id" target="_blank">Unila</a></li>
                <li><a href="logout.php" class="btn-logout">Logout</a></li>
            </ul>
        </nav>
    </header>

    <main class="container">
        <section class="stats-grid">
            <article class="card stat-card">
                <span class="badge">Aktif</span>
                <h3>Total Transaksi</h3>
                <p class="stat-number"><?= $total_peminjaman ?></p>
                <p class="stat-desc">Catatan peminjaman inventaris</p>
            </article>
            <article class="card stat-card">
                <span class="badge">Inventaris</span>
                <h3>Unit Dipinjam</h3>
                <p class="stat-number"><?= $total_unit ?></p>
                <p class="stat-desc">Total perangkat sedang keluar</p>
            </article>
            <article class="card stat-card">
                <span class="badge">Petugas</span>
                <h3>Asisten Terdaftar</h3>
                <p class="stat-number"><?= $total_asisten ?></p>
                <p class="stat-desc">Akun pengelola laboratorium</p>
            </article>
        </section>

        <section class="card">
            <h2>Jadwal Piket Asisten Laboratorium</h2>
            <table class="data-table">
                <thead>
                    <tr>
                        <th rowspan="2">Hari</th>
                        <th colspan="2">Waktu Operasional Layanan</th>
                        <th rowspan="2">Penanggung Jawab</th>
                    </tr>
                    <tr>
                        <th>Sesi Pagi</th>
                        <th>Sesi Siang</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Senin - Rabu</td>
                        <td>08:00 - 11:30 WIB</td>
                        <td>13:00 - 16:00 WIB</td>
                        <td>Asisten Divisi Jaringan</td>
                    </tr>
                    <tr>
                        <td>Kamis</td>
                        <td>08:00 - 11:00 WIB</td>
                        <td>13:30 - 16:00 WIB</td>
                        <td rowspan="2">Asisten Divisi Pemrograman</td>
                    </tr>
                    <tr>
                        <td>Jumat</td>
                        <td>08:00 - 11:00 WIB</td>
                        <td>13:30 - 16:00 WIB</td>
                    </tr>
                    <tr>
                        <td colspan="4" class="table-note">
                            Catatan: Peminjaman di luar jam operasional wajib izin Kepala Lab
                        </td>
                    </tr>
                </tbody>
            </table>
        </section>

        <section id="tata-tertib" class="card clearfix">
            <article class="info-left">
                <h2>Tata Tertib Peminjaman Alat</h2>
                <ol class="styled-list">
                    <li>Peminjam wajib melapor kepada asisten piket yang bertugas.</li>
                    <li>Periksa kondisi fisik dan kelengkapan kabel sebelum menandatangani log.</li>
                    <li>Alat praktikum wajib dikembalikan maksimal pukul 16:00 WIB di hari yang sama.</li>
                    <li>Kerusakan akibat kelalaian penggunaan menjadi tanggung jawab peminjam.</li>
                </ol>
            </article>

            <aside class="info-right">
                <h2>Kategori Inventaris Lab</h2>
                <ul class="styled-list">
                    <?php foreach ($daftar_kategori as $kat): ?>
                        <li><?= htmlspecialchars($kat) ?></li>
                    <?php endforeach; ?>
                </ul>
            </aside>
        </section>
    </main>

    <footer>
        <p>&copy; 2026 <?= NAMA_LAB ?></p>
    </footer>
</body>
</html>