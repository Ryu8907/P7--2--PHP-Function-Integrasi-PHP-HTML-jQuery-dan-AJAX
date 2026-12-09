<!DOCTYPE html>
<html>
<head><title>Perbandingan GET dan POST</title></head>
<body>
<h3>Form GET</h3>
<form method="GET" action="">
    Nama: <input type="text" name="nama_get">
    <button type="submit">Kirim GET</button>
</form>

<h3>Form POST</h3>
<form method="POST" action="">
    Nama: <input type="text" name="nama_post">
    <button type="submit">Kirim POST</button>
</form>

<?php
if (isset($_GET['nama_get'])) {
    echo "<p>Data GET: " . htmlspecialchars($_GET['nama_get']) . "</p>";
}
if (isset($_POST['nama_post'])) {
    echo "<p>Data POST: " . htmlspecialchars($_POST['nama_post']) . "</p>";
}
?>
</body>
</html>