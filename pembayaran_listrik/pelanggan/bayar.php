<?php
session_start();
include "../config/koneksi.php";

/* === CEK LOGIN PELANGGAN === */
if (!isset($_SESSION['id_pelanggan'])) {
    header("Location: ../login.php");
    exit;
}

$id_tagihan = $_GET['id'] ?? null;

if (!$id_tagihan) {
    echo "ID Tagihan tidak valid";
    exit;
}

/* === AMBIL DATA TAGIHAN === */
$q = mysqli_query($conn,
"SELECT 
    t.id_tagihan,
    t.bulan,
    t.tahun,
    t.jumlah_meter,
    (t.jumlah_meter * tr.tarifperkwh) AS total_bayar
 FROM tagihan t
 JOIN penggunaan pg ON t.id_penggunaan = pg.id_penggunaan
 JOIN pelanggan p ON pg.id_pelanggan = p.id_pelanggan
 JOIN tarif tr ON p.id_tarif = tr.id_tarif
 WHERE t.id_tagihan='$id_tagihan'");

$data = mysqli_fetch_assoc($q);

if (!$data) {
    echo "Tagihan tidak ditemukan";
    exit;
}

/* === PROSES BAYAR === */
if (isset($_POST['bayar'])) {

    // simpan ke tabel pembayaran
    mysqli_query($conn,
    "INSERT INTO pembayaran
     (id_tagihan, tanggal_pembayaran, bulan_bayar, biaya_admin, total_bayar, id_user)
     VALUES
     ('$id_tagihan', NOW(), '{$data['bulan']}', 2500, '{$data['total_bayar']}', 1)");

    // update status tagihan
    mysqli_query($conn,
    "UPDATE tagihan SET status='lunas'
     WHERE id_tagihan='$id_tagihan'");

    header("Location: dashboard.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Bayar Tagihan</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<div class="content-inner">
    <h2>💳 Konfirmasi Pembayaran</h2>

    <div class="card">
        <p><b>Bulan:</b> <?= $data['bulan'].' '.$data['tahun']; ?></p>
        <p><b>kWh:</b> <?= $data['jumlah_meter']; ?></p>
        <p><b>Total Bayar:</b> Rp <?= number_format($data['total_bayar']); ?></p>

        <form method="POST">
            <button type="submit" name="bayar">Bayar Sekarang</button>
            <a href="dashboard.php" style="margin-left:10px;">Batal</a>
        </form>
    </div>
</div>

</body>
</html>
