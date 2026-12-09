<?php
$nama = $_GET['nama'] ?? '';
$usia = $_GET['usia'] ?? '';
echo "Halo " . htmlspecialchars($nama) .
     "! Apakah benar anda berusia " .
     htmlspecialchars($usia) . " tahun?";
?>