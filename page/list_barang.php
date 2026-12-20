<h2>Daftar Barang</h2>
<br>

<a class="btn btn-primary btn-md" href="?p=tambah_barang"><span class="glyphicon glyphicon-plus"></span></a>

<div style="float: right;">
    <form method="get" class="form-inline">
      <input type="hidden" name="p" value="list_barang">
        <input placeholder="Cari Disini" type="text" name="cari" class="form-control">
        <button type="submit" class="btn btn-sm btn-primary"><span class="glyphicon glyphicon-search"></span></button>
    </form>
</div>

<br>
<table class="table table-striped table-bordered">
    <thead>
        <tr>
            <th>No</th>
            <th>Nama Menu</th>
            <th>Stok</th>
            <th>Harga</th>
            <th>Kadaluarsa</th>
            <th>Tanggal Ditambahkan</th>
            <th>Dirubah</th>
            <th>Opsi</th>
        </tr>
    </thead>

    <tbody>

        <?php

          @$cari = $_GET['cari'];
          $q_cari = "";
          if(!empty($cari)) {
            $q_cari .= " and nama_menu like '%".$cari."%'";
          }

          $pembagian = 5;
          $page = isset($_GET['halaman']) ? (int) $_GET['halaman'] : 1;
          $mulai = $page > 1 ? $page * $pembagian - $pembagian : 0;

          $sql = "SELECT * FROM menu WHERE 1=1 $q_cari LIMIT $mulai,$pembagian";  
          $query = mysqli_query($koneksi, $sql);

          $cek = mysqli_num_rows($query);
          // Cari Total
          $sql_total = "SELECT * FROM menu";
          $q_total = mysqli_query($koneksi, $sql_total);
          $total = mysqli_num_rows($q_total);
          $jumlahHalaman = ceil($total / $pembagian);
          if($cek > 0){
            $no = $mulai + 1;
            while($data = mysqli_fetch_array($query)){
              // Set Kadaluarsa date to today's date
              $kadaluarsa_value = date('Y-m-d'); // Always show today's date

            ?>
              <tr>
                <td> <?= $no++ ?> </td>
                <td> <?= htmlspecialchars($data['nama_menu']) ?> </td>
                <td> <?= htmlspecialchars($data['stok'] ?? '0' ) ?> </td>
                <td> <?= rupiah($data['harga']) ?> </td>
                <td>
                  <input type="date" value="<?= $kadaluarsa_value ?>" onchange="updateDate(<?= $data['id_menu'] ?>, this.value)" style="border:none; background:transparent;">
                </td>
                <td> <?= htmlspecialchars($data['created_at']) ?> </td>
                <td> <?= htmlspecialchars($data['updated_at'] ?? '') ?> </td>
                <td>
                  <a onclick="return confirm('Yakin Akan Anda Hapus?')" class="btn btn-danger btn-sm" href="page/hapus_barang.php?id_menu=<?= $data['id_menu'] ?>"><span class="glyphicon glyphicon-trash"></span></a> |
                  <a class="btn btn-info btn-sm" href="?p=edit_barang&id_menu=<?= $data['id_menu'] ?>"><span class="glyphicon glyphicon-edit"></span></a> |
                  <a class="btn btn-success btn-sm" href="?p=tambah_stok&id_menu=<?= $data['id_menu'] ?>" title="Tambah Stok"><span class="glyphicon glyphicon-plus-sign"></span></a> 
                </td>
              </tr>
            <?php
            }
          } else {
            ?>
              <tr>
                <td colspan="8">Tidak ada data.</td>
              </tr>
            <?php
          }
        ?>
    </tbody>
</table>

<div class="float-left">
    Jumlah : <?= $total ?>
</div>

<div style="float: right">
<nav aria-label="Page navigation">
  <ul class="pagination">
    <li>
      <a href="?p=list_barang&halaman=<?= max(1, $page - 1) ?>" aria-label="Previous">
        <span aria-hidden="true">&laquo;</span>
      </a>
    </li>

      <?php
        for ($i = 1; $i <= $jumlahHalaman; $i++) {
        $active = ($i == $page) ? 'active' : '';
        echo '<li class="'.$active.'"><a href="?p=list_barang&halaman='.$i.'"> '.$i.' </a></li>';
      }
      ?>

    <li>
      <a href="?p=list_barang&halaman=<?= min($jumlahHalaman, $page + 1) ?>" aria-label="Next">
        <span aria-hidden="true">&raquo;</span>
      </a>
    </li>
  </ul>
</nav>
</div>

<script>
function updateDate(id_menu, value) {
    var xhr = new XMLHttpRequest();
    xhr.open("POST", "page/update_kadaluarsa.php", true);
    xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    xhr.onreadystatechange = function () {
        if (xhr.readyState === 4) {
            if (xhr.status === 200) {
                alert("Tanggal kadaluarsa berhasil diperbarui!");
            } else {
                alert("Terjadi kesalahan saat memperbarui tanggal kadaluarsa.");
            }
        }
    };
    xhr.send("id_menu=" + id_menu + "&kadaluarsa=" + encodeURIComponent(value));
}
</script>
