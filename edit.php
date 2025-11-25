<?php
include 'koneksi.php';

$pasien = []; // Inisialisasi array pasien

if (isset($_GET['id'])) {
    $id_pasien = $_GET['id'];
    
    // Menggunakan Prepared Statement untuk SELECT
    $query_select = "SELECT * FROM pasien WHERE id = ?";
    $stmt_select = mysqli_prepare($koneksi, $query_select);

    if ($stmt_select) {
        mysqli_stmt_bind_param($stmt_select, 'i', $id_pasien); // 'i' untuk integer (ID)
        mysqli_stmt_execute($stmt_select);
        $result = mysqli_stmt_get_result($stmt_select);
        
        if ($pasien = mysqli_fetch_array($result)) {
            // Data pasien ditemukan
        } else {
            echo "<script>alert('Data pasien tidak ditemukan!'); window.location='index.php';</script>";
            exit();
        }
        mysqli_stmt_close($stmt_select);
    } else {
        echo "<script>alert('Gagal mempersiapkan query SELECT!'); window.location='index.php';</script>";
        exit();
    }
} else {
    echo "<script>alert('Akses ilegal!'); window.location='index.php';</script>";
    exit();
}

// Proses UPDATE
if (isset($_POST['update'])) {
    
    $no_rm = $_POST['no_rm'];
    $nama = $_POST['nama'];
    $tgl_lahir = $_POST['tgl_lahir'];
    $alamat = $_POST['alamat'];
    $jenis_kelamin = $_POST['jenis_kelamin'];
    $no_telepon = $_POST['no_telepon'];

    // Validasi Minimal
    if (empty($no_rm) || empty($nama) || empty($tgl_lahir) || empty($alamat) || empty($jenis_kelamin) || empty($no_telepon)) {
        echo "<script>alert('Semua field wajib diisi!');</script>";
    } else {
        // Menggunakan Prepared Statement untuk UPDATE
        $query_update = "UPDATE pasien SET 
                         no_rm = ?,
                         nama = ?,
                         tgl_lahir = ?,
                         alamat = ?,
                         jenis_kelamin = ?,
                         no_telepon = ?
                         WHERE id = ?";
        
        $stmt_update = mysqli_prepare($koneksi, $query_update);

        if ($stmt_update) {
            // 'ssssssi' menunjukkan 6 string dan 1 integer (ID)
            mysqli_stmt_bind_param($stmt_update, 'ssssssi', $no_rm, $nama, $tgl_lahir, $alamat, $jenis_kelamin, $no_telepon, $id_pasien);
            
            $update = mysqli_stmt_execute($stmt_update);

            if ($update) {
                echo "<script>alert('Data pasien berhasil diperbarui!'); window.location='index.php';</script>";
            } else {
                echo "<script>alert('Gagal memperbarui data!'); window.location='edit.php?id=$id_pasien';</script>";
            }
            mysqli_stmt_close($stmt_update);
        } else {
             echo "<script>alert('Gagal mempersiapkan query UPDATE!'); window.location='edit.php?id=$id_pasien';</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Data Pasien</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
</head>
<body>

<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header bg-warning text-dark">
            <h4 class="mb-0">Edit Data Pasien (ID: <?php echo $pasien['id']; ?>)</h4>
        </div>
        <div class="card-body">
            <form method="POST" action="">
                <div class="mb-3">
                    <label for="no_rm" class="form-label">Nomor Rekam Medis (RM):</label>
                    <input type="text" id="no_rm" name="no_rm" class="form-control" value="<?php echo htmlspecialchars($pasien['no_rm']); ?>" required>
                </div>

                <div class="mb-3">
                    <label for="nama" class="form-label">Nama Pasien:</label>
                    <input type="text" id="nama" name="nama" class="form-control" value="<?php echo htmlspecialchars($pasien['nama']); ?>" required>
                </div>

                <div class="mb-3">
                    <label for="tgl_lahir" class="form-label">Tanggal Lahir:</label>
                    <input type="date" id="tgl_lahir" name="tgl_lahir" class="form-control" value="<?php echo htmlspecialchars($pasien['tgl_lahir']); ?>" required>
                </div>
                
                <div class="mb-3">
                    <label for="alamat" class="form-label">Alamat:</label>
                    <textarea id="alamat" name="alamat" class="form-control" required><?php echo htmlspecialchars($pasien['alamat']); ?></textarea>
                </div>

                <div class="mb-3">
                    <label for="jenis_kelamin" class="form-label">Jenis Kelamin:</label>
                    <select id="jenis_kelamin" name="jenis_kelamin" class="form-select" required>
                        <option value="Laki-laki" <?php if ($pasien['jenis_kelamin'] == 'Laki-laki') echo 'selected'; ?>>Laki-laki</option>
                        <option value="Perempuan" <?php if ($pasien['jenis_kelamin'] == 'Perempuan') echo 'selected'; ?>>Perempuan</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="no_telepon" class="form-label">Nomor Telepon:</label>
                    <input type="text" id="no_telepon" name="no_telepon" class="form-control" value="<?php echo htmlspecialchars($pasien['no_telepon']); ?>" required>
                </div>

                <button type="submit" name="update" class="btn btn-warning">Update Data</button>
                <a href="index.php" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>