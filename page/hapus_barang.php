<?php
    include "../config/koneksi.php";

    $id_menu = $_GET['id_menu'];

    $sql = "DELETE FROM menu WHERE id_menu= '$id_menu'";
    $query = mysqli_query($koneksi, $sql);
    if($query) {
        ?>
            <script>
                window.location.href="../index.php?p=list_barang";
            </script>
        <?php
    } else {
        ?>
            <script>
                alert('Terjadi Kesalahan!');
                window.location.href="../index.php?p=list_barang";
            </script>
        <?php
    }
?>