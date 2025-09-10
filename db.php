<?php
$host = "localhost";
$user = "xiirpl3-11";     // ganti kalau pakai user lain
$pass = "0067594906";
$db   = "db_xiirpl3-11_2";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
