<?php
include "../config/koneksi.php";

$username = $_POST['username'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);
$nama = $_POST['nama_pelanggan'];
$alamat = $_POST['alamat'];
$nomor_kwh = $_POST['nomor_kwh'];
$id_tarif = $_POST['id_tarif'];

mysqli_query($conn,
    "INSERT INTO pelanggan 
    (username, password, nama_pelanggan, alamat, nomor_kwh, id_tarif)
    VALUES
    ('$username', '$password', '$nama', '$alamat', '$nomor_kwh', '$id_tarif')"
);

header("Location: pelanggan.php");
