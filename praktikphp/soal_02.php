<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Associative Array</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f2f2f2; }
        table { border-collapse: collapse; width: 50%; }
        th, td { border: 1px solid black; padding: 10px; text-align: left; }
        th { background: lightblue; }
        tr:nth-child(even) { background: #ddd; }
    </style>
</head>
<body>
    <h2>Data Dosen</h2>
    <?php
    $dosen = [
        "nama" => "Elok Nur Hamdana",
        "domisili" => "Malang",
        "jenis_kelamin" => "Perempuan"
    ];
    ?>
    <table>
        <tr><th>Keterangan</th><th>Data</th></tr>
        <tr><td>Nama</td><td><?= htmlspecialchars($dosen['nama']); ?></td></tr>
        <tr><td>Domisili</td><td><?= htmlspecialchars($dosen['domisili']); ?></td></tr>
        <tr><td>Jenis Kelamin</td><td><?= htmlspecialchars($dosen['jenis_kelamin']); ?></td></tr>
    </table>
</body>
</html>
