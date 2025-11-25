<?php
include 'koneksi.php';

if (isset($_POST['simpan'])) {
    
    $no_rm = $_POST['no_rm'];
    $nama = $_POST['nama'];
    $tgl_lahir = $_POST['tgl_lahir'];
    $alamat = $_POST['alamat'];
    $jenis_kelamin = $_POST['jenis_kelamin'];
    $no_telepon = $_POST['no_telepon'];

    // Validasi Minimal
    if (empty($no_rm) || empty($nama) || empty($tgl_lahir) || empty($alamat) || empty($jenis_kelamin) || empty($no_telepon)) {
        echo "<script>alert('Semua field wajib diisi!'); window.location='tambah.php';</script>";
        exit();
    } 

    // Menggunakan Prepared Statement untuk INSERT (Keamanan)
    $query = "INSERT INTO pasien (no_rm, nama, tgl_lahir, alamat, jenis_kelamin, no_telepon) 
              VALUES (?, ?, ?, ?, ?, ?)";
    
    $stmt = mysqli_prepare($koneksi, $query);

    if ($stmt) {
        // 'ssssss' menunjukkan 6 parameter bertipe string
        mysqli_stmt_bind_param($stmt, 'ssssss', $no_rm, $nama, $tgl_lahir, $alamat, $jenis_kelamin, $no_telepon);
        
        $simpan = mysqli_stmt_execute($stmt);

        if ($simpan) {
            echo "<script>alert('Data pasien berhasil ditambahkan!'); window.location='index.php';</script>";
        } else {
            echo "<script>alert('Gagal menambahkan data!'); window.location='tambah.php';</script>";
        }

        mysqli_stmt_close($stmt);

    } else {
         echo "<script>alert('Gagal mempersiapkan query!'); window.location='tambah.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Data Pasien</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
</head>
<body>

<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header bg-success text-white">
            <h4 class="mb-0">Tambah Data Pasien Baru</h4>
        </div>
        <div class="card-body">
            <form method="POST" action="">
                <div class="mb-3">
                    <label for="no_rm" class="form-label">Nomor Rekam Medis (RM):</label>
                    <input type="text" id="no_rm" name="no_rm" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label for="nama" class="form-label">Nama Pasien:</label>
                    <input type="text" id="nama" name="nama" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label for="tgl_lahir" class="form-label">Tanggal Lahir:</label>
                    <input type="date" id="tgl_lahir" name="tgl_lahir" class="form-control" required>
                </div>
                
                <div class="mb-3">
                    <label for="alamat" class="form-label">Alamat:</label>
                    <textarea id="alamat" name="alamat" class="form-control" required></textarea>
                </div>

                <div class="mb-3">
                    <label for="jenis_kelamin" class="form-label">Jenis Kelamin:</label>
                    <select id="jenis_kelamin" name="jenis_kelamin" class="form-select" required>
                        <option value="" selected disabled>-- Pilih Jenis Kelamin --</option>
                        <option value="Laki-laki">Laki-laki</option>
                        <option value="Perempuan">Perempuan</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="no_telepon" class="form-label">Nomor Telepon:</label>
                    <input type="text" id="no_telepon" name="no_telepon" class="form-control" required>
                </div>

                <button type="submit" name="simpan" class="btn btn-success">Simpan Data</button>
                <a href="index.php" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>