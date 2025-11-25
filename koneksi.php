<?php
// Konfigurasi koneksi database Laragon default
$host = "localhost";
$user = "root";
$password = ""; // Password default Laragon kosong
$database = "manejemenrumahsakit"; // Pastikan nama database sudah Anda buat

$koneksi = mysqli_connect($host, $user, $password, $database);

// Cek koneksi
if (mysqli_connect_errno()) {
    echo "Koneksi database gagal : " . mysqli_connect_error();
    exit();
}

// Jika berhasil, variabel $koneksi siap digunakan
?>