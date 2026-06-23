<?php
session_start();
include "../config/koneksi.php";

/* ===== PROTEKSI LOGIN ===== */
if (!isset($_SESSION['id_pelanggan'])) {
    header("Location: ../login.php");
    exit;
}

$id = $_SESSION['id_pelanggan'];

/* ===== JUMLAH TAGIHAN BELUM BAYAR ===== */
$qBelum = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total
 FROM tagihan t
 JOIN penggunaan pg ON t.id_penggunaan = pg.id_penggunaan
 JOIN pelanggan p ON pg.id_pelanggan = p.id_pelanggan
 WHERE p.id_pelanggan='$id'
 AND t.status='belum'"
);
$jumlah_belum = mysqli_fetch_assoc($qBelum)['total'];

/* ===== TOTAL NOMINAL TAGIHAN BELUM BAYAR ===== */
$qTotal = mysqli_query(
    $conn,
    "SELECT SUM(t.jumlah_meter * tr.tarifperkwh) AS total
 FROM tagihan t
 JOIN penggunaan pg ON t.id_penggunaan = pg.id_penggunaan
 JOIN pelanggan p ON pg.id_pelanggan = p.id_pelanggan
 JOIN tarif tr ON p.id_tarif = tr.id_tarif
 WHERE p.id_pelanggan='$id'
 AND t.status='belum'"
);
$total_tagihan = mysqli_fetch_assoc($qTotal)['total'] ?? 0;

/* ===== TAGIHAN AKTIF ===== */
$qTagihan = mysqli_query(
    $conn,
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
 WHERE p.id_pelanggan='$id'
 AND t.status='belum'"
);

/* ===== RIWAYAT PEMBAYARAN ===== */
$qRiwayat = mysqli_query(
    $conn,
    "SELECT 
    t.bulan,
    t.tahun,
    t.jumlah_meter,
    (t.jumlah_meter * tr.tarifperkwh) AS total_bayar,
    pby.tanggal_pembayaran,
    pby.id_pembayaran
 FROM pembayaran pby
 JOIN tagihan t ON pby.id_tagihan = t.id_tagihan
 JOIN penggunaan pg ON t.id_penggunaan = pg.id_penggunaan
 JOIN pelanggan pl ON pg.id_pelanggan = pl.id_pelanggan
 JOIN tarif tr ON pl.id_tarif = tr.id_tarif
 WHERE pl.id_pelanggan='$id'
 ORDER BY pby.tanggal_pembayaran DESC"
);

$namaBulan = [
    1 => 'Januari',
    2 => 'Februari',
    3 => 'Maret',
    4 => 'April',
    5 => 'Mei',
    6 => 'Juni',
    7 => 'Juli',
    8 => 'Agustus',
    9 => 'September',
    10 => 'Oktober',
    11 => 'November',
    12 => 'Desember'
];

?>

<!DOCTYPE html>
<html>

<head>
    <title>Dashboard Pelanggan</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>

<body>

    <!-- TOPBAR -->
    <div class="topbar-user">
        <div>
            <h2>👋 Halo, <?= $_SESSION['nama_pelanggan']; ?></h2>
            <span>ID Pelanggan: <?= $_SESSION['id_pelanggan']; ?></span>
        </div>

        <div class="topbar-right">
            <span class="badge info">Pelanggan Aktif</span>
            <a href="../logout.php" class="btn-logout">Logout</a>
        </div>
    </div>

    <div class="container">

        <!-- SUMMARY -->
        <div class="summary">
            <div class="card red">
                <p>Tagihan Aktif</p>
                <h3><?= $jumlah_belum; ?></h3>
            </div>

            <div class="card orange">
                <p>Total Tagihan</p>
                <h3>Rp <?= number_format($total_tagihan); ?></h3>
            </div>

            <div class="card green">
                <p>Status</p>
                <h3>
                    <?= $jumlah_belum > 0
                        ? '<span class="badge danger">BELUM LUNAS</span>'
                        : '<span class="badge success">LUNAS</span>' ?>
                </h3>
            </div>

            <div class="card blue">
                <p>Bulan Aktif</p>
                <h3><?= date('F Y'); ?></h3>
            </div>
        </div>

        <!-- INFO -->
        <div class="info-box">
            ⚡ Harap lakukan pembayaran sebelum tanggal <b>20</b> setiap bulan untuk menghindari denda.
        </div>

        <!-- TAGIHAN AKTIF -->
        <h3>💳 Tagihan Aktif</h3>

        <?php if ($jumlah_belum == 0) { ?>
            <div class="empty-box">
                🎉 Tidak ada tagihan aktif. Terima kasih sudah membayar!
            </div>
        <?php } else { ?>
            <table class="table">
                <tr>
                    <th>Bulan</th>
                    <th>kWh</th>
                    <th>Total</th>
                    <th>Aksi</th>
                </tr>

                <?php while ($row = mysqli_fetch_assoc($qTagihan)) { ?>
                    <tr>
                        <td><?= $namaBulan[$row['bulan']] . ' ' . $row['tahun']; ?></td>
                        <td><?= $row['jumlah_meter']; ?></td>
                        <td>Rp <?= number_format($row['total_bayar']); ?></td>
                        <td>
                            <a href="bayar.php?id=<?= $row['id_tagihan']; ?>" class="btn-bayar">
                                Bayar
                            </a>
                        </td>
                    </tr>
                <?php } ?>
            </table>
        <?php } ?>

        <!-- RIWAYAT -->
        <h3>📄 Riwayat Pembayaran</h3>

        <table class="table">
            <tr>
                <th>Bulan</th>
                <th>Total</th>
                <th>Tanggal Bayar</th>
                <th>Status</th>
                <th>Bukti</th>
            </tr>

            <?php while ($r = mysqli_fetch_assoc($qRiwayat)) { ?>
                <tr>
                    <td><?= $namaBulan[$r['bulan']] . ' ' . $r['tahun']; ?></td>
                    <td>Rp <?= number_format($r['total_bayar']); ?></td>
                    <td><?= date('d M Y', strtotime($r['tanggal_pembayaran'])); ?></td>
                    <td><span class="badge success">LUNAS</span></td>
                    <td>
                        <a href="receipt.php?id=<?= $r['id_pembayaran']; ?>">🧾 Receipt</a>
                    </td>
                </tr>
            <?php } ?>
        </table>

    </div>
</body>

</html>