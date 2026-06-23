<?php
session_start();
include "../config/koneksi.php";

/* === CEK LOGIN === */
if (!isset($_SESSION['id_pelanggan'])) {
    header("Location: ../login.php");
    exit;
}

$id_pembayaran = $_GET['id'] ?? null;
if (!$id_pembayaran) {
    echo "ID Pembayaran tidak valid";
    exit;
}

/* === AMBIL DATA PEMBAYARAN === */
$q = mysqli_query($conn,
"SELECT 
    pby.id_pembayaran,
    pby.tanggal_pembayaran,
    pby.biaya_admin,
    pby.total_bayar,
    t.bulan,
    t.tahun,
    t.jumlah_meter,
    pl.nama_pelanggan,
    pl.id_pelanggan,
    tr.tarifperkwh
 FROM pembayaran pby
 JOIN tagihan t ON pby.id_tagihan = t.id_tagihan
 JOIN penggunaan pg ON t.id_penggunaan = pg.id_penggunaan
 JOIN pelanggan pl ON pg.id_pelanggan = pl.id_pelanggan
 JOIN tarif tr ON pl.id_tarif = tr.id_tarif
 WHERE pby.id_pembayaran='$id_pembayaran'");

$data = mysqli_fetch_assoc($q);

if (!$data) {
    echo "Data pembayaran tidak ditemukan";
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Receipt Pembayaran</title>
    <link rel="stylesheet" href="../assets/style.css">
    <style>
        .receipt {
            max-width: 600px;
            margin: 40px auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0,0,0,.15);
        }
        .receipt h2 {
            text-align: center;
            margin-bottom: 20px;
        }
        .receipt table {
            width: 100%;
        }
        .receipt td {
            padding: 8px 0;
        }
        .receipt .total {
            font-size: 20px;
            font-weight: bold;
            color: #1e3c72;
        }
        .badge {
            background: #10b981;
            color: white;
            padding: 5px 10px;
            border-radius: 6px;
            font-size: 13px;
        }
    </style>
</head>
<body>

<div class="receipt">
    <h2>🧾 Bukti Pembayaran Listrik</h2>

    <table>
        <tr>
            <td>ID Pembayaran</td>
            <td>: <?= $data['id_pembayaran']; ?></td>
        </tr>
        <tr>
            <td>Nama Pelanggan</td>
            <td>: <?= $data['nama_pelanggan']; ?></td>
        </tr>
        <tr>
            <td>ID Pelanggan</td>
            <td>: <?= $data['id_pelanggan']; ?></td>
        </tr>
        <tr>
            <td>Bulan</td>
            <td>: <?= $data['bulan'].' '.$data['tahun']; ?></td>
        </tr>
        <tr>
            <td>Pemakaian</td>
            <td>: <?= $data['jumlah_meter']; ?> kWh</td>
        </tr>
        <tr>
            <td>Tarif / kWh</td>
            <td>: Rp <?= number_format($data['tarifperkwh']); ?></td>
        </tr>
        <tr>
            <td>Biaya Admin</td>
            <td>: Rp <?= number_format($data['biaya_admin']); ?></td>
        </tr>
        <tr>
            <td>Status</td>
            <td>: <span class="badge">LUNAS</span></td>
        </tr>
        <tr>
            <td>Total Bayar</td>
            <td class="total">: Rp <?= number_format($data['total_bayar']); ?></td>
        </tr>
        <tr>
            <td>Tanggal Bayar</td>
            <td>: <?= date('d M Y H:i', strtotime($data['tanggal_pembayaran'])); ?></td>
        </tr>
    </table>

    <br>
    <a href="dashboard.php">⬅ Kembali ke Dashboard</a>
</div>

</body>
</html>
