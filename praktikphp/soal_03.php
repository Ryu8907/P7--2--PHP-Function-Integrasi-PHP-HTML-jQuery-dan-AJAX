<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Multidimensional Array</title>
    <style>
        table { border-collapse: collapse; width: 70%; }
        th, td { border: 1px solid #333; padding: 10px; text-align: left; }
        th { background: #d9edf7; }
        tr:nth-child(even) { background: #f2f2f2; }
    </style>
</head>
<body>
    <h2>Multidimensional Array</h2>
    <table>
        <tr><th>Judul Film</th><th>Tahun</th><th>Rating</th></tr>
        <?php
        $movie = [
            ["Avengers: Infinity War", 2018, 8.7],
            ["The Avengers", 2012, 8.1],
            ["Guardians of the Galaxy", 2014, 8.0],
            ["Iron Man", 2008, 7.9]
        ];

        for ($i = 0; $i < count($movie); $i++) {
            echo "<tr>";
            for ($j = 0; $j < count($movie[$i]); $j++) {
                echo "<td>" . htmlspecialchars((string)$movie[$i][$j]) . "</td>";
            }
            echo "</tr>";
        }
        ?>
    </table>
</body>
</html>
