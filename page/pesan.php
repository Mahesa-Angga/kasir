<?php
$sql = "SELECT max(idPelanggan) as maxKode FROM pelanggan";
$query = mysqli_query($koneksi, $sql);
$data = mysqli_fetch_array($query);
@$idPelanggan = $data['maxKode'];
@$noUrut = (int) substr($idPelanggan, 3, 3);
$noUrut++;
$char = "PLG";
$kodePelanggan = $char . sprintf("%03s", $noUrut);
?>

<div class="row">
    <center>
        <h2>Pesanan</h2>
    </center>

    <div class="col-lg-5">
        <div class="panel panel-primary">
            <div class="panel-heading">Form Pesanan</div>
            <div class="panel-body">
                <form action="" method="post">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>ID Pelanggan</label>
                            <input type="text" name="idPelanggan" class="form-control" readonly
                                value="<?= $kodePelanggan ?>">
                        </div>
                        <div class="form-group">
                            <label>Nama Pelanggan</label>
                            <input type="text" name="nama_pelanggan" class="form-control" placeholder="Nama Pelanggan"
                                required>
                        </div>
                        <div class="form-group">
                            <label>Jenis Kelamin</label>
                            <select name="jenis_kelamin" class="form-control" required>
                                <option value="">- Jenis Kelamin -</option>
                                <option value="L">Laki-Laki</option>
                                <option value="P">Perempuan</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>No HP</label>
                            <input type="number" name="no_hp" class="form-control" placeholder="Nomor Telepon" required>
                        </div>
                        <div class="form-group">
                            <label>Alamat</label>
                            <textarea name="alamat" class="form-control" placeholder="Alamat" required></textarea>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div id="menuContainer">
                            <div class="menuItem">
                                <div class="form-group">
                                    <label>Menu</label>
                                    <select name="id_menu[]" class="form-control" required>
                                        <option value="">- Pilih Menu -</option>
                                        <?php
                                        $sql_menu = "SELECT * FROM menu";
                                        $query_menu = mysqli_query($koneksi, $sql_menu);
                                        while ($menu = mysqli_fetch_array($query_menu)) {
                                            echo "<option value='{$menu['id_menu']}'>{$menu['nama_menu']}</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label>Jumlah</label>
                                    <input type="number" name="jumlah[]" class="form-control" placeholder="Jumlah"
                                        min="1" required>
                                </div>
                                <hr>
                            </div>
                        </div>
                        <button type="button" class="btn btn-sm btn-success" onclick="tambahMenu()">+ Tambah
                            Menu</button>

                        <div class="form-group" style="margin-top:15px;">
                            <input type="submit" name="simpan" class="btn btn-md btn-primary" value="Simpan">
                        </div>
                    </div>
                </form>
            </div>

            <?php
            if (isset($_POST['simpan'])) {
                $idPelanggan = $kodePelanggan;
                $nama_pelanggan = $_POST['nama_pelanggan'];
                $jenis_kelamin = $_POST['jenis_kelamin'];
                $no_hp = $_POST['no_hp'];
                $alamat = $_POST['alamat'];
                $id_menus = $_POST['id_menu'];
                $jumlahs = $_POST['jumlah'];

                // Simpan pelanggan dulu
                foreach ($id_menus as $i => $id_menu) {
                    $q = mysqli_query($koneksi, "SELECT stok FROM menu WHERE id_menu = '$id_menu'");
                    $d = mysqli_fetch_assoc($q);

                    if ($d['stok'] < $jumlahs[$i]) {
                        echo "<script>alert('Stok tidak mencukupi!'); window.location='?p=pesan';</script>";
                        exit;
                    }
                }

                $sql_pelanggan = "INSERT INTO pelanggan SET idPelanggan='$idPelanggan', nama_pelanggan='$nama_pelanggan', jenis_kelamin='$jenis_kelamin', no_hp='$no_hp', alamat='$alamat'";
                $query_input = mysqli_query($koneksi, $sql_pelanggan);

                if ($query_input) {
                    // Proses tiap menu yang dipesan
                    foreach ($id_menus as $i => $id_menu) {
                        $jumlah = $jumlahs[$i];

                        // Cek stok menu
                        $sql_stok = "SELECT stok FROM menu WHERE id_menu = '$id_menu'";
                        $query_stok = mysqli_query($koneksi, $sql_stok);
                        $data_stok = mysqli_fetch_array($query_stok);

                        if ($data_stok['stok'] < $jumlah) {
                            echo "<script>alert('Stok tidak mencukupi untuk salah satu menu!'); window.location='?p=pesan';</script>";
                            exit;
                        }

                        // Simpan pesanan menu
                        $sql_pesanan = "INSERT INTO pesanan SET id_menu='$id_menu', idPelanggan='$idPelanggan', jumlah='$jumlah', id_user='$id_user', status='0'";
                        mysqli_query($koneksi, $sql_pesanan);

                        // Update stok menu
                        $sisa_stok = $data_stok['stok'] - $jumlah;
                        mysqli_query($koneksi, "UPDATE menu SET stok = '$sisa_stok', updated_at = NOW() WHERE id_menu = '$id_menu'");
                    }

                    echo "<script>window.location.href='?p=pesan';</script>";
                } else {
                    echo '<div class="alert alert-danger">Gagal Menyimpan!</div>';
                }
            }
            ?>
        </div>
    </div>

    <!-- Daftar Pesanan Hari Ini, gabung per pelanggan -->
    <div class="col-lg-7">
        <div class="panel panel-default">
            <div class="panel-heading">Daftar Pesanan Hari Ini</div>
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
                        $hari_ini = date('Y-m-d');
                        $sql = "SELECT 
                            p.idPelanggan,
                            p.nama_pelanggan,
                            GROUP_CONCAT(m.nama_menu ORDER BY ps.id_pesanan SEPARATOR '<br>') AS daftar_menu,
                            GROUP_CONCAT(ps.jumlah ORDER BY ps.id_pesanan SEPARATOR '<br>') AS daftar_jumlah,
                            SUM(ps.jumlah) AS total_menu,
                            ps.status
                            FROM pesanan ps
                            LEFT JOIN pelanggan p ON ps.idPelanggan = p.idPelanggan
                            LEFT JOIN menu m ON ps.id_menu = m.id_menu
                            WHERE DATE(ps.tanggal_pesanan) = '$hari_ini'
                            GROUP BY p.idPelanggan, p.nama_pelanggan, ps.status
                            ORDER BY p.nama_pelanggan";

                        $query = mysqli_query($koneksi, $sql);
                        if (mysqli_num_rows($query) > 0) {
                            $no = 1;
                            while ($row = mysqli_fetch_assoc($query)) {
                                echo "<tr>";
                                echo "<td>" . $no++ . "</td>";
                                echo "<td>" . htmlspecialchars($row['nama_pelanggan']) . "</td>";
                                echo "<td>" . $row['daftar_menu'] . "</td>";
                                echo "<td>" . $row['daftar_jumlah'] . "</td>";
                                echo "<td>" . $row['total_menu'] . "</td>";
                                echo "<td>";
                                if ($row['status'] == '0') {
                                    echo "<label class='label label-primary'>Belum</label>";
                                } elseif ($row['status'] == '1') {
                                    echo "<label class='label label-success'>Sudah</label>";
                                } else {
                                    echo "<label class='label label-info'>Lunas</label>";
                                }
                                echo "</td>";
                                echo "<td>";
                                if ($row['status'] == '0') {
                                    echo "<a href='page/tandai.php?idPelanggan=" . urlencode($row['idPelanggan']) . "' class='btn btn-sm btn-primary' onclick='return confirm(\"Yakin?\")'>Tandai</a>";
                                }
                                echo "</td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='6'>Tidak Ada Data!</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- JavaScript Tambah Menu -->
<script>
    function tambahMenu() {
        const menuContainer = document.getElementById('menuContainer');
        const menuItem = document.querySelector('.menuItem');
        const clone = menuItem.cloneNode(true);

        // Kosongkan pilihan dan jumlah agar input baru kosong
        clone.querySelector('select').value = "";
        clone.querySelector('input[type=number]').value = "";

        menuContainer.appendChild(clone);
    }
</script>