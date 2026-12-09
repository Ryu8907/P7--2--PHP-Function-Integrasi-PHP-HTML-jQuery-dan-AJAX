<?php
function perkenalan($nama, $salam = "Assalamualaikum") {
    echo $salam . "<br>";
    echo "Perkenalkan, nama saya " . $nama . "<br>";
    echo "Senang berkenalan dengan Anda<br>";
}

perkenalan("Hamdan", "Hallo");

echo "<hr>";

$saya = "Elok";
perkenalan($saya);
?>
