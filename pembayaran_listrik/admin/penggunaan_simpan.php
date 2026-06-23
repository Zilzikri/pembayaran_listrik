<?php
include "../config/koneksi.php";

$id_pelanggan = $_POST['id_pelanggan'];
$bulan = $_POST['bulan'];
$tahun = $_POST['tahun'];
$awal = $_POST['meter_awal'];
$akhir = $_POST['meter_akhir'];

$jumlah_meter = $akhir - $awal;

// simpan penggunaan
mysqli_query($conn,
"INSERT INTO penggunaan
(id_pelanggan, bulan, tahun, meter_awal, meter_akhir)
VALUES
('$id_pelanggan','$bulan','$tahun','$awal','$akhir')");

$id_penggunaan = mysqli_insert_id($conn);

// simpan tagihan (TANPA total_bayar)
mysqli_query($conn,
"INSERT INTO tagihan
(id_penggunaan, jumlah_meter, bulan, tahun, status)
VALUES
('$id_penggunaan','$jumlah_meter','$bulan','$tahun','belum')");

header("Location: penggunaan.php");
