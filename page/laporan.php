<?php
    $hari_ini = date('Y-m-d');

?>

<div class="col-lg-8">
    <div class="panel panel-default">
        <div class="panel-heading">Data Transaksi</div>
        <div class="panel-body">
            <form action="" method="get" class="form-inline">
                <input type="hidden" name="p" value="laporan">
                <div class="form-group">
                    <label>Tanggal Awal</label> <br>
                    <input id="tgl_awal" type="date" name="tglDari" class="form-control" value="<?= !empty($_GET['tglDari']) ? $_GET['tglDari'] : $hari_ini ?>">
                </div>

                <div class="form-group">
                    <label>Tanggal Sampai</label> <br>
                    <input id="tgl_sampai" type="date" name="tglSampai" class="form-control" value="<?= !empty($_GET['tglSampai']) ? $_GET['tglSampai'] : $hari_ini ?>">
                </div>

                <div class="form-group">
                    <br>
                    <input type="submit" name="cari" value="Filter" class="btn btn-sm btn-primary">
                    <button type="button" id="cetak" class="btn btn-sm btn-success">Cetak</button>
                </div>
            </form>

            <br>
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Menu</th>
                        <th>Jumlah</th>
                        <th>Total Menu</th>
                        <th>Tanggal</th>
                        <th>Total</th>
                    </tr>
                </thead>

                <tbody>
                    <?php

                        $cari = "";
                        @$tglDari = $_GET['tglDari'];
                        @$tglSampai = $_GET['tglSampai'];
                        if(!empty($tglDari)) {
                            $cari .= " and date(transaksi.created_at) >= '".$tglDari."'"; 
                        }

                        if(!empty($tglSampai)) {
                            $cari .= " and date(transaksi.created_at) <= '".$tglSampai."'"; 
                        }

                        if(empty($tglDari) && empty($tglSampai)) {
                            $cari .= " and date(transaksi.created_at) >= '".$hari_ini."' and date(transaksi.created_at) >= '".$hari_ini."'"; 
                        }

                        $sql = "SELECT transaksi.id_transaksi, transaksi.total, transaksi.created_at AS tgl,
                            pelanggan.nama_pelanggan,
                            GROUP_CONCAT(menu.nama_menu ORDER BY pesanan.id_pesanan SEPARATOR '<br>') AS nama_menu,
                            GROUP_CONCAT(pesanan.jumlah ORDER BY pesanan.id_pesanan SEPARATOR '<br>') AS jumlah,
                            SUM(pesanan.jumlah) AS total_menu
                            FROM transaksi
                            LEFT JOIN pelanggan ON pelanggan.idPelanggan = transaksi.idPelanggan
                            LEFT JOIN pesanan ON (
                            pesanan.id_pesanan = transaksi.id_pesanan
                            OR (transaksi.id_pesanan IS NULL
                            AND pesanan.idPelanggan = transaksi.idPelanggan
                            AND pesanan.status IN ('1','2'))
                            )
                            LEFT JOIN menu ON menu.id_menu = pesanan.id_menu
                            WHERE 1=1 $cari
                            GROUP BY transaksi.id_transaksi, transaksi.total, transaksi.created_at, pelanggan.nama_pelanggan";
                        $query = mysqli_query($koneksi, $sql);
                        $cek = mysqli_num_rows($query);
                        if($cek > 0){
                            $no = 1;
                            while($data = mysqli_fetch_array($query)) {
                                ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><?= $data['nama_pelanggan'] ?></td>
                                    <td><?= $data['nama_menu'] ?></td>
                                    <td><?= $data['jumlah'] ?></td>
                                    <td><?= $data['total_menu'] ?></td>
                                    <td><?= $data['tgl'] ?></td>
                                    <td><?= rupiah($data['total']) ?></td>
                                </tr>
                                <?php
                            } 
                        }else {
                            ?>
                            <tr>
                                <td colspan="6">Tidak Ada Data!</td>
                           </tr>
                            <?php
                        }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="col-lg-4">
    <div class="panel panel-success">
        <div class="panel-heading">Total Hari Ini</div>
        <div class="panel-body">
            <h2>
                <?php
                    $total = "SELECT sum(total) as jumlah FROM transaksi WHERE date(created_at)='".$hari_ini."' ";
                    $q = mysqli_query($koneksi, $total);
                    $data = mysqli_fetch_array($q);
                    echo rupiah($data['jumlah']);
                ?>
            </h2>
        </div>
    </div>

    <div class="panel panel-success">
        <div class="panel-heading">Total 28 Hari Terakhir</div>
        <div class="panel-body">
            <h2>
                <?php
                    $tgl_awal = mktime(0, 0, 0, date("m"), date("d")-27, date("Y"));
                    $tgl_awal = date('Y-m-d', $tgl_awal);
                    $total = "SELECT sum(total) as jumlah FROM transaksi WHERE date(created_at)>='".$tgl_awal."' and date(created_at) <= '".$hari_ini."'";
                    $q = mysqli_query($koneksi, $total);
                    $data = mysqli_fetch_array($q);
                    echo rupiah($data['jumlah']);
                ?>
            </h2>
        </div>
    </div>

    <div class="panel panel-success">
        <div class="panel-heading">Selama Ini</div>
        <div class="panel-body">
            <h2>
                <?php
                    $total = "SELECT sum(total) as jumlah FROM transaksi";
                    $q = mysqli_query($koneksi, $total);
                    $data = mysqli_fetch_array($q);
                    echo rupiah($data['jumlah']);
                ?>
            </h2>
        </div>
    </div>
</div>

