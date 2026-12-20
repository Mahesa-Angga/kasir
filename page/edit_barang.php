<?php
    @$id_menu = $_GET['id_menu'];
    if(empty($id_menu)) {
        ?>
            <script>
                window.location.href="?p=list_barang";
            </script>
        <?php
    }

    $sql = "SELECT * FROM menu WHERE id_menu='$id_menu'";
    $query = mysqli_query($koneksi, $sql);
    $cek = mysqli_num_rows($query);
    if($cek > 0) {
        $data = mysqli_fetch_array($query);
    } else {
        $data = NULL;
    }
?>

<div class="row">
    <h2>Edit Menu</h2>
    <div class="col-lg-4">
        <form action="" method="post" class="form">
            <div class="form-group">
                <label>Nama Menu</label>
                <input type="text" name="nama_menu" class="form-control" placeholder="Masukkan nama menu"
                value="<?= $data['nama_menu'] ?>">
            </div>

            <div class="form-group">
                <label>Harga</label>
                <input type="number" name="harga" class="form-control"
                value="<?= $data['harga'] ?>">
            </div>

            <div class="form-group">
                <input type="submit" name="simpan" class="btn btn-md btn-primary" value="Simpan">
                <a href="?p=list_barang" class="btn btn-md btn-default">Kembali</a>
            </div>
        </form>

        <?php
            if(isset($_POST['simpan'])) {
                $nama_menu = $_POST['nama_menu'];
                $harga = $_POST['harga'];
                $sql_update = "UPDATE menu SET nama_menu = '$nama_menu', harga = '$harga' WHERE id_menu = '$id_menu'";
                $q = mysqli_query($koneksi, $sql_update);
                if($q) {
                    ?>
                        <script>
                            window.location.href="?p=list_barang";
                        </script>
                    <?php
                } else {
                    ?>
                        <div class="alert alert-danger">
                            Gagal Menyimpan.
                        </div>
                    <?php
                }
            }
        ?>
    </div>
</div>