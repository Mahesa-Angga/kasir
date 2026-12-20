<?php
// Ambil data menu berdasarkan id_menu
if (empty($_GET['id_menu'])) {
    echo "<script>window.location='?p=list_barang';</script>";
    return;
}
$id_menu = $_GET['id_menu'];
$sql = "SELECT * FROM menu WHERE id_menu = '$id_menu'";
$query = mysqli_query($koneksi, $sql);
$data = mysqli_fetch_array($query);

// Proses penambahan stok
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tambah_stok = (int) $_POST['tambah_stok'];
    $stok_baru = $data['stok'] + $tambah_stok;

    $update = mysqli_query($koneksi, "UPDATE menu SET stok = '$stok_baru', updated_at = NOW() WHERE id_menu = '$id_menu'");
    if ($update) {
        echo "<script>alert('Stok berhasil ditambahkan'); window.location='?p=list_barang';</script>";
    } else {
        echo "<script>alert('Gagal menambahkan stok');</script>";
    }
}
?>

<h2>Tambah Stok</h2>
<form method="post">
    <div class="form-group">
        <label>Nama Menu:</label>
        <input type="text" class="form-control" value="<?= $data['nama_menu'] ?>" readonly>
    </div>
    <div class="form-group">
        <label>Jumlah Stok yang Ditambahkan:</label>
        <input type="number" name="tambah_stok" class="form-control" required min="1">
    </div>
    <button type="submit" class="btn btn-primary">Simpan</button>
    <a href="?p=list_barang" class="btn btn-default">Kembali</a>
</form>
