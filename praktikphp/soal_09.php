<?php
// Contoh sesuai jobsheet: fungsi memanggil dirinya sendiri tanpa kondisi berhenti.
// Jalankan hanya untuk mengamati konsep; program dapat berakhir dengan error batas rekursi.
function tampilkanHaloDunia() {
    echo "Halo dunia!<br>";
    tampilkanHaloDunia();
}

tampilkanHaloDunia();
?>
