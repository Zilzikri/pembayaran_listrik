<?php
session_start();
include "config/koneksi.php";

$username = $_POST['username'];
$password = $_POST['password'];

/* === CEK ADMIN === */
$qAdmin = mysqli_query($conn,
    "SELECT * FROM user WHERE username='$username'");

if (mysqli_num_rows($qAdmin) == 1) {
    $dataAdmin = mysqli_fetch_assoc($qAdmin);

    if (password_verify($password, $dataAdmin['password'])) {
        $_SESSION['role'] = "admin";
        $_SESSION['username'] = $dataAdmin['username'];
        $_SESSION['id_user'] = $dataAdmin['id_user'];

        header("Location: /pembayaran_listrik/admin/dashboard.php");
        exit;
    }
}

/* === CEK PELANGGAN === */
$qPelanggan = mysqli_query($conn,
    "SELECT * FROM pelanggan WHERE username='$username'");

if (mysqli_num_rows($qPelanggan) == 1) {
    $dataPelanggan = mysqli_fetch_assoc($qPelanggan);

    if (password_verify($password, $dataPelanggan['password'])) {
        $_SESSION['role'] = "pelanggan";
        $_SESSION['username'] = $dataPelanggan['username'];
        $_SESSION['id_pelanggan'] = $dataPelanggan['id_pelanggan'];
        $_SESSION['nama_pelanggan'] = $dataPelanggan['nama_pelanggan']; // 🔥 INI YANG KURANG

        header("Location: /pembayaran_listrik/pelanggan/dashboard.php");
        exit;
    }
}


header("Location: login.php?error=1");
