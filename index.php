<?php
include 'koneksi.php';

$keyword = "";
$where_clause = "";

// Logika Pencarian
if (isset($_GET['cari'])) {
    $keyword = mysqli_real_escape_string($koneksi, $_GET['keyword']);
    if (!empty($keyword)) {
        // Menggunakan LIKE untuk mencari di No. RM atau Nama
        $where_clause = "WHERE no_rm LIKE '%$keyword%' OR nama LIKE '%$keyword%'";
    }
}

$query_select = "SELECT * FROM pasien $where_clause ORDER BY id DESC";
$data_pasien = mysqli_query($koneksi, $query_select);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>SIM Rumah Sakit - Data Pasien</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
</head>
<body>

<div class="container mt-5">
    <h2 class="mb-4">Data Pasien SIM Rumah Sakit</h2>
    
    <a href="tambah.php" class="btn btn-success mb-3">+ Tambah Data Pasien Baru</a>

    <form method="GET" action="index.php" class="row g-3 mb-4">
        <div class="col-md-5">
            <input type="text" class="form-control" name="keyword" placeholder="Cari No. RM atau Nama Pasien" value="<?php echo htmlspecialchars($keyword); ?>">
        </div>
        <div class="col-md-auto">
            <button type="submit" name="cari" class="btn btn-primary">Cari</button>
        </div>
        <?php if (!empty($keyword)): ?>
            <div class="col-md-auto">
                <a href="index.php" class="btn btn-secondary">Reset</a>
            </div>
            <p class="mt-2">Menampilkan hasil pencarian untuk: **<?php echo htmlspecialchars($keyword); ?>**</p>
        <?php endif; ?>
    </form>

    <div class="table-responsive">
        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>No.</th>
                    <th>No. RM</th>
                    <th>Nama Pasien</th>
                    <th>Tgl Lahir</th>
                    <th>Alamat</th>
                    <th>Jenis Kelamin</th>
                    <th>No. Telepon</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                while ($pasien = mysqli_fetch_array($data_pasien)) {
                ?>
                <tr>
                    <td><?php echo $no++; ?></td>
                    <td><?php echo $pasien['no_rm']; ?></td>
                    <td><?php echo $pasien['nama']; ?></td>
                    <td><?php echo $pasien['tgl_lahir']; ?></td>
                    <td><?php echo $pasien['alamat']; ?></td>
                    <td><?php echo $pasien['jenis_kelamin']; ?></td>
                    <td><?php echo $pasien['no_telepon']; ?></td>
                    <td>
                        <a href="edit.php?id=<?php echo $pasien['id']; ?>" class="btn btn-warning btn-sm me-1">Edit</a>
                        <a href="hapus.php?id=<?php echo $pasien['id']; ?>" 
                           onclick="return confirm('Apakah Anda yakin ingin menghapus pasien <?php echo $pasien['nama']; ?>?');"
                           class="btn btn-danger btn-sm">Hapus</a>
                    </td>
                </tr>
                <?php
                }
                if (mysqli_num_rows($data_pasien) == 0) {
                    echo '<tr><td colspan="8" class="text-center">Tidak ada data pasien yang ditemukan.</td></tr>';
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>