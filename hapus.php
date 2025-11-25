<?php
include 'koneksi.php';

if (isset($_GET['id'])) {
    $id_pasien = $_GET['id'];
    
    // Menggunakan Prepared Statement untuk DELETE (Keamanan)
    $query_delete = "DELETE FROM pasien WHERE id = ?";
    $stmt = mysqli_prepare($koneksi, $query_delete);

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, 'i', $id_pasien); // 'i' untuk integer (ID)
        
        $hapus = mysqli_stmt_execute($stmt);

        if ($hapus) {
            echo "<script>alert('Data pasien berhasil dihapus!'); window.location='index.php';</script>";
        } else {
            echo "<script>alert('Gagal menghapus data!'); window.location='index.php';</script>";
        }

        mysqli_stmt_close($stmt);
    } else {
        echo "<script>alert('Gagal mempersiapkan query DELETE!'); window.location='index.php';</script>";
    }

} else {
    echo "<script>alert('Akses ilegal!'); window.location='index.php';</script>";
}
?>