<?php
// Soal 11: Menampilkan array menu utama
$menu = [
    ["nama" => "Beranda"],
    ["nama" => "Berita"],
    ["nama" => "Tentang"],
    ["nama" => "Kontak"]
];

function tampilkanMenuBertingkat(array $menu) {
    echo "<ul>";
    foreach ($menu as $key => $item) {
        echo "<li>" . $item["nama"] . "</li>";
    }
    echo "</ul>";
}

tampilkanMenuBertingkat($menu);
?>
