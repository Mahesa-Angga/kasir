<?php
include '../config/koneksi.php'; // Sesuaikan path file koneksi

if (isset($_GET['idPelanggan'])) {
    $id_pelanggan = $_GET['idPelanggan'];
    $tanggal_hari_ini = date('Y-m-d');

    // Ubah status semua pesanan pelanggan hari ini menjadi "Sudah" (1)
    $query = "UPDATE pesanan 
              SET status = '1' 
              WHERE idPelanggan = ?
              AND DATE(tanggal_pesanan) = ?";

    $stmt = mysqli_prepare($koneksi, $query);
    mysqli_stmt_bind_param($stmt, "ss", $id_pelanggan, $tanggal_hari_ini);

    if (mysqli_stmt_execute($stmt)) {
        header("Location: ../index.php?p=pesan&status=sukses");
        exit;
    } else {
        echo "Gagal mengubah status pesanan.";
    }
} else {
    echo "ID pelanggan tidak ditemukan.";
}
?>
