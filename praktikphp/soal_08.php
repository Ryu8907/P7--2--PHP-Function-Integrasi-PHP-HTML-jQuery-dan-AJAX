<?php
function hitungUmur($thn_lahir, $thn_sekarang) {
    return $thn_sekarang - $thn_lahir;
}

function perkenalan($nama, $salam = "Assalamualaikum") {
    echo $salam . "<br>";
    echo "Perkenalkan, nama saya " . $nama . "<br>";
    echo "Saya berusia " . hitungUmur(1988, 2023) . " tahun<br>";
    echo "Senang berkenalan dengan Anda<br>";
}

perkenalan("Elok");
?>
