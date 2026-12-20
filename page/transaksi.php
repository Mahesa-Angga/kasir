<div class="col-lg-8">
    <div class="panel panel-default">
        <div class="panel-heading">Data Pesanan Yang Belum Lunas</div>
        <div class="panel-body">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Pelanggan</th>
                        <th>Menu</th>
                        <th>Jumlah</th>
                        <th>Total Menu</th>
                        <th>Status</th>
                        <th>Opsi</th>
                    </tr>
                </thead>

                <tbody>
                    <?php
                    $d_pesanan = "SELECT 
                        p.idPelanggan,
                        p.nama_pelanggan,
                        GROUP_CONCAT(m.nama_menu ORDER BY ps.id_pesanan SEPARATOR '<br>') AS daftar_menu,
                        GROUP_CONCAT(ps.jumlah ORDER BY ps.id_pesanan SEPARATOR '<br>') AS daftar_jumlah,
                        SUM(ps.jumlah) AS total_menu,
                        ps.status
                      FROM pesanan ps
                      LEFT JOIN pelanggan p ON p.idPelanggan = ps.idPelanggan
                      LEFT JOIN menu m ON m.id_menu = ps.id_menu
                      WHERE ps.status = '1'
                      GROUP BY p.idPelanggan, p.nama_pelanggan, ps.status
                      ORDER BY p.nama_pelanggan";
                    $d_query = mysqli_query($koneksi, $d_pesanan);
                    $cek = mysqli_num_rows($d_query);
                    if ($cek > 0) {
                        $no = 1;
                        while ($data_d = mysqli_fetch_array($d_query)) {
                            ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= htmlspecialchars($data_d['nama_pelanggan']) ?></td>
                                <td><?= $data_d['daftar_menu'] ?></td>
                                <td><?= $data_d['daftar_jumlah'] ?></td>
                                <td><?= $data_d['total_menu'] ?></td>
                                <td><label class='label label-success'>Sudah</label></td>
                                <td>
                                    <a href="?p=detail_transaksi&idPelanggan=<?= urlencode($data_d['idPelanggan']) ?>"
                                        class="btn btn-sm btn-primary">Proses</a>
                                </td>
                            </tr>
                            <?php
                        }
                    } else {
                        ?>
                        <tr>
                            <td colspan="7">Tidak Ada Data!</td>
                        </tr>
                        <?php
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>