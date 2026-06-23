<?php
session_start();
include "../config/koneksi.php";

$id_tagihan = $_GET['id'];
$id_user = $_SESSION['id_user']; // admin login
$biaya_admin = 2500;

// ambil data tagihan + pelanggan
$q = mysqli_query($conn,
"SELECT 
    t.bulan,
    t.jumlah_meter,
    p.id_pelanggan,
    tr.tarif_per_kwh
FROM tagihan t
JOIN penggunaan pg ON t.id_penggunaan = pg.id_penggunaan
JOIN pelanggan p ON pg.id_pelanggan = p.id_pelanggan
JOIN tarif tr ON p.id_tarif = tr.id_tarif
WHERE t.id_tagihan='$id_tagihan'");

$d = mysqli_fetch_assoc($q);

// hitung total
$total_listrik = $d['jumlah_meter'] * $d['tarif_per_kwh'];
$total_bayar = $total_listrik + $biaya_admin;

// simpan pembayaran
mysqli_query($conn,
"INSERT INTO pembayaran
(id_tagihan, id_pelanggan, tanggal_pembayaran, bulan_bayar, biaya_admin, total_bayar, id_user)
VALUES
(
'$id_tagihan',
'{$d['id_pelanggan']}',
NOW(),
'{$d['bulan']}',
'$biaya_admin',
'$total_bayar',
'$id_user'
)");

// update status tagihan
mysqli_query($conn,
"UPDATE tagihan SET status='lunas'
 WHERE id_tagihan='$id_tagihan'");

header("Location: pembayaran.php");
