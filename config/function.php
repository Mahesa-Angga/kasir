<?php

    function rupiah($angka) {
    // Jika input bukan angka, kembalikan teks asli atau error
    if (!is_numeric($angka)) {
        return $angka; // Atau return "Invalid number";
    }
    return "Rp " . number_format((float)$angka, 0, ',', '.');
}

?> 