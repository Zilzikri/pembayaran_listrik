<?php
$conn = mysqli_connect("localhost", "root", "", "pembayaran_listrik");

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
