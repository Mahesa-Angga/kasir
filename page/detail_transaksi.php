<?php
if (!isset($_GET['idPelanggan']) || $_GET['idPelanggan'] === '') {
    echo "<script>window.location.href='?p=transaksi';</script>";
    return;
}
$idPelanggan = $_GET['idPelanggan'];

// Kode transaksi baru
$sql_kode = "SELECT max(id_transaksi) as maxKode FROM transaksi";
$query_kode = mysqli_query($koneksi, $sql_kode);
$data_kode = mysqli_fetch_array($query_kode);
$noUrut = (int) substr($data_kode['maxKode'] ?? '', 3, 3);
$noUrut++;
$kodeTransaksi = "TRX" . sprintf("%03d", $noUrut);

// Nama pelanggan
$stmt = mysqli_prepare($koneksi, "SELECT nama_pelanggan FROM pelanggan WHERE idPelanggan = ?");
mysqli_stmt_bind_param($stmt, "s", $idPelanggan);
mysqli_stmt_execute($stmt);
$pelanggan = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

// Semua pesanan pelanggan yang siap dibayar (status 1)
$stmt = mysqli_prepare($koneksi,
    "SELECT ps.id_pesanan, m.nama_menu, m.harga, ps.jumlah
     FROM pesanan ps
     JOIN menu m ON m.id_menu = ps.id_menu
     WHERE ps.idPelanggan = ? AND ps.status = '1'");
mysqli_stmt_bind_param($stmt, "s", $idPelanggan);
mysqli_stmt_execute($stmt);
$items = mysqli_fetch_all(mysqli_stmt_get_result($stmt), MYSQLI_ASSOC);

$total = 0;
foreach ($items as $it) {
    $total += $it['harga'] * $it['jumlah'];
}
$sudahBayar = false;
?>

<div class="col-lg-7">
    <div class="panel panel-default">
        <div class="panel-heading">Input Pembayaran</div>
        <div class="panel-body">

            <p><b>Pelanggan:</b> <?= htmlspecialchars($pelanggan['nama_pelanggan'] ?? '-') ?></p>

            <table class="table table-bordered">
                <thead>
                    <tr><th>No</th><th>Menu</th><th>Harga</th><th>Jumlah</th><th>Subtotal</th></tr>
                </thead>
                <tbody>
                    <?php $no = 1; foreach ($items as $it): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= htmlspecialchars($it['nama_menu']) ?></td>
                        <td><?= number_format($it['harga'], 0, ',', '.') ?></td>
                        <td><?= $it['jumlah'] ?></td>
                        <td><?= number_format($it['harga'] * $it['jumlah'], 0, ',', '.') ?></td>
                    </tr>
                    <?php endforeach; ?>
                    <tr>
                        <td colspan="4"><b>Total Bayar</b></td>
                        <td><b><?= number_format($total, 0, ',', '.') ?></b></td>
                    </tr>
                </tbody>
            </table>

            <?php
            if (isset($_POST['simpan']) && count($items) > 0) {
                $bayar = (int) $_POST['bayar'];
                $kode = $_POST['kodeTransaksi'];

                if ($bayar < $total) {
                    echo "<div class='alert alert-danger'>Nominal uang kurang!</div>";
                } else {
                    $kembalian = $bayar - $total;

                    $stmt = mysqli_prepare($koneksi,
                        "INSERT INTO transaksi (id_transaksi, idPelanggan, total, bayar, kembalian)
                         VALUES (?, ?, ?, ?, ?)");
                    mysqli_stmt_bind_param($stmt, "ssiii", $kode, $idPelanggan, $total, $bayar, $kembalian);

                    if (mysqli_stmt_execute($stmt)) {
                        $stmt2 = mysqli_prepare($koneksi,
                            "UPDATE pesanan SET status = '2' WHERE idPelanggan = ? AND status = '1'");
                        mysqli_stmt_bind_param($stmt2, "s", $idPelanggan);
                        mysqli_stmt_execute($stmt2);
                        $sudahBayar = true;
                        ?>
                        <p>Uang Kembalian : <?= rupiah($kembalian) ?></p>
                        <a target="_blank" href="page/struk.php?id_transaksi=<?= urlencode($kode) ?>" class="btn btn-sm btn-primary">Cetak</a>
                        <?php
                    }
                }
            }
            ?>

            <?php if (count($items) > 0 && !$sudahBayar): ?>
            <form action="" method="post">
                <input type="hidden" name="kodeTransaksi" value="<?= $kodeTransaksi ?>">
                <div class="form-group">
                    <label>Uang Pelanggan</label>
                    <input type="number" name="bayar" class="form-control" required>
                </div>
                <input type="submit" name="simpan" value="Simpan" class="btn btn-sm btn-primary">
            </form>
            <?php elseif (count($items) == 0 && !$sudahBayar): ?>
                <div class="alert alert-info">Tidak ada pesanan yang perlu dibayar.</div>
            <?php endif; ?>

            <br>
            <a href="?p=transaksi" class="btn btn-default">Kembali</a>
        </div>
    </div>
</div>