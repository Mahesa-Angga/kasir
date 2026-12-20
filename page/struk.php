<?php
    $id_transaksi = $_GET['id_transaksi'];
    include "../config/koneksi.php";
    include "../config/function.php";
    $sql = "SELECT * FROM transaksi left join pesanan on pesanan.id_pesanan=transaksi.id_pesanan left join pelanggan on pesanan.idPelanggan = pelanggan.idPelanggan left join menu on pesanan.id_menu = menu.id_menu WHERE id_transaksi='$id_transaksi'";
    $query = mysqli_query($koneksi, $sql);
    $cek = mysqli_num_rows($query);

    if($cek > 0){
        $data = mysqli_fetch_array($query);
    } else {
        ?> 
            <script>
                window.location.href="index.php?p=transaksi";
            </script>
        <?php
    }
    // print_r($data);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Struk</title>
    <style type="text/css">
        body {
            font-family: monospace;
        }

        .cetak {
            width: 40%;
            height: auto;
            border: 1px solid #000;
            padding: 20px;
        }
    </style>
</head>
<body style="margin: 0">
    <center>
        <div class="cetak">
            <h2 style="margin: 0;">E-KASIR</h2> <br>
            <span> <?= date('d-m-Y') . ", " . date('H:i:s') ?> </span>
            <br>
            <table style="float: none;" width="100%" border="0" cellpadding="10" cellspacing="0">
                <tr>
                    <td colspan="4">Nama : <?= $data['nama_pelanggan'] ?></td>
                </tr>

                <tr>
                    <td style="border-bottom: 1px solid #999"> <?= rupiah($data['nama_menu']) ?> </td>
                    <td style="border-bottom: 1px solid #999"> <?= $data['harga'] ?> </td>
                    <td style="border-bottom: 1px solid #999"> <?= $data['jumlah'] ?>x </td>
                    <td style="border-bottom: 1px solid #999"> <?= rupiah($data['total']) ?> </td>
                </tr>

                <tr>
                    <td colspan="3">Uang Bayar</td>
                    <td> <?= rupiah($data['bayar']) ?> </td>
                </tr>

                <tr>
                    <td colspan="3">Kembalian</td>
                    <td> <?= rupiah($data['kembalian']) ?> </td>
                </tr>

                <tr>
                    <td colspan="4" style="text-align: center"> Terima Kasih Atas Pembelian Anda! </td>
                </tr>
            </table>
        </div>
    </center>

    <script>
        window.print();
    </script>
    
</body>
</html>