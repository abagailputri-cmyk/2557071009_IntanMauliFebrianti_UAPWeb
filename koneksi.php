<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_uap_simlab";

$conn = mysqli_connect($host,$user, $pass,$db);

if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// Konstanta nama laboratorium
define('NAMA_LAB', 'Laboratorium Komputer Jurusan Ilmu Komputer Unila');

// Tipe data array untuk daftar kategori alat
$daftar_kategori = [
    'Proyektor & Display',
    'Jaringan & Router',
    'Kabel & Konektor',
    'Alat Ukur & Elektronika',
    'Audio & Multimedia'
];

// Fungsi kustom 1: menerapkan variable scope GLOBAL
function hitungTotalData($tabel) {
    global $conn;
    $allowed = ['users', 'peminjaman'];
    if (!in_array($tabel,$allowed)) {
        return 0;
    }
    $query = mysqli_query($conn, "SELECT COUNT(*) AS total FROM $tabel");
    $data = mysqli_fetch_assoc($query);
    return (int) $data['total'];
}

// Fungsi kustom 2: menerapkan variable scope STATIC untuk nomor urut otomatis
function nomorUrut() {
    static $nomor = 0;
    $nomor++;
    return $nomor;
}
?>