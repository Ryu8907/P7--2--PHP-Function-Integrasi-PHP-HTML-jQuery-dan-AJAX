<?php
$nama = $_POST['nama'] ?? '';
$usia = $_POST['usia'] ?? '';
echo "Nama: " . htmlspecialchars($nama) . "<br>";
echo "Usia: " . htmlspecialchars($usia) . " tahun";
?>