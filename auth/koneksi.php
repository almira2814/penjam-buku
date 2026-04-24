<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "pinjam_buku";

// Membuat koneksi
$conn = mysqli_connect($host, $user, $pass, $db);

// Cek koneksi
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>