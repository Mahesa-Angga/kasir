<?php

    $koneksi = mysqli_connect("localhost", "root", "", "kasir");

    if(mysqli_connect_error()) {
        echo "Koneksi error: " . mysqli_connect_error();
}
?>
