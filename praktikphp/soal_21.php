<?php
header("Content-Type: application/json; charset=utf-8");
echo json_encode($_SERVER, JSON_PRETTY_PRINT);
?>