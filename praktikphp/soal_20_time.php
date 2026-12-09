<!DOCTYPE html>
<html>
<head>
    <title>Time</title>
</head>
<body>
    <h3>Time</h3>
    <?php
        // Mengatur zona waktu ke Jakarta (WIB)
        date_default_timezone_set("Asia/Jakarta");

        // Menampilkan waktu saat ini dengan format jam:menit:detik AM/PM
        echo date("h:i:sa");
    ?>
</body>
</html>
