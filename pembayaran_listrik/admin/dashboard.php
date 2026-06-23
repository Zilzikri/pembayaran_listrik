<?php
include "header.php";
include "../config/koneksi.php";
?>

<?php
// Total pelanggan
$qPelanggan = mysqli_query($conn, "SELECT COUNT(*) AS total FROM pelanggan");
$dataPelanggan = mysqli_fetch_assoc($qPelanggan);

// Total tarif
$qTarif = mysqli_query($conn, "SELECT COUNT(*) AS total FROM tarif");
$dataTarif = mysqli_fetch_assoc($qTarif);

// Tagihan belum dibayar
$qTagihan = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total FROM tagihan WHERE status='Belum'"
);
$dataTagihan = mysqli_fetch_assoc($qTagihan);


// Pembayaran bulan ini
$bulan = date('m');
$tahun = date('Y');

$qPembayaran = mysqli_query(
    $conn,
    "SELECT SUM(total_bayar) AS total
     FROM pembayaran
     WHERE MONTH(tanggal_pembayaran)='$bulan'
     AND YEAR(tanggal_pembayaran)='$tahun'"
);

$dataPembayaran = mysqli_fetch_assoc($qPembayaran);

// pelanggan terbaru
$qPelangganBaru = mysqli_query(
    $conn,
    "SELECT nama_pelanggan, nomor_kwh
 FROM pelanggan
 ORDER BY id_pelanggan DESC
 LIMIT 5"
);

// pelanggan belum bayar
$qBelumBayar = mysqli_query(
    $conn,
    "SELECT p.nama_pelanggan, t.bulan, t.tahun
 FROM tagihan t
 JOIN penggunaan pg ON t.id_penggunaan = pg.id_penggunaan
 JOIN pelanggan p ON pg.id_pelanggan = p.id_pelanggan
 WHERE t.status='belum'
 ORDER BY t.id_tagihan DESC
 LIMIT 5"
);

// pelanggan terbaru
$qPelangganBaru = mysqli_query(
    $conn,
    "SELECT nama_pelanggan, nomor_kwh
 FROM pelanggan
 ORDER BY id_pelanggan DESC
 LIMIT 5"
);

// pelanggan belum bayar
$qBelumBayar = mysqli_query(
    $conn,
    "SELECT p.nama_pelanggan, t.bulan, t.tahun
 FROM tagihan t
 JOIN penggunaan pg ON t.id_penggunaan = pg.id_penggunaan
 JOIN pelanggan p ON pg.id_pelanggan = p.id_pelanggan
 WHERE t.status='belum'
 ORDER BY t.id_tagihan DESC
 LIMIT 5"
);

$namaBulan = [
  1=>'Januari','Februari','Maret','April','Mei','Juni',
  'Juli','Agustus','September','Oktober','November','Desember'
];

?>

<div class="dashboard">

    <?php include "sidebar.php"; ?>

    <div class="content">
        <!-- TOPBAR -->
        <div class="topbar">
            <div>
                <h3>Selamat Datang</h3>
                <span>
                    Sistem Pembayaran Listrik •
                    <?= date('l, d F Y'); ?>
                </span>
            </div>

            <div style="text-align:right">
                <strong style="font-size:14px;">⚡ Sistem Aktif</strong><br>
                <small style="opacity:.8">Semua layanan berjalan normal</small>
            </div>
        </div>

        <h2 style="margin:20px 0; color:#1e3c72;">
            📊 Monitoring Sistem Hari Ini
        </h2>


        <!-- CARDS -->
        <div class="cards">

            <div class="card stat-blue">
                <small>👥 Pelanggan</small>
                <h3>Total Pelanggan</h3>
                <p><?= $dataPelanggan['total']; ?></p>
            </div>

            <div class="card stat-orange">
                <small>💡 Tarif</small>
                <h3>Total Tarif</h3>
                <p><?= $dataTarif['total']; ?></p>
            </div>

            <div class="card stat-red">
                <small>⚠️ Belum Bayar</small>
                <h3>Tagihan</h3>
                <p><?= $dataTagihan['total']; ?></p>
            </div>

            <div class="card stat-green">
                <small>💰 Bulan Ini</small>
                <h3>Pemasukan</h3>
                <p>Rp <?= number_format($dataPembayaran['total'] ?? 0, 0, ',', '.'); ?></p>
            </div>
        </div>
        <div class="activity">

            <div class="box">
                <h4>⚡ Sistem Aktif</h4>
                <p>Semua layanan pembayaran berjalan normal.</p>
            </div>

            <div class="box">
                <h4>📅 Bulan Aktif</h4>
                <p><?= date('F Y'); ?></p>
            </div>

            <div class="box">
                <h4>🕒 Update Terakhir</h4>
                <p><?= date('d M Y H:i'); ?></p>
            </div>

        </div>
        <h2 style="margin:30px 0 15px; color:#1e3c72;">
            👥 Monitoring Pelanggan
        </h2>

        <div style="display:grid; grid-template-columns:2fr 1fr; gap:20px;">

            <div class="card">
                <h3>👤 Pelanggan Terdaftar</h3>
                <table width="100%" cellpadding="10">
                    <?php while ($p = mysqli_fetch_assoc($qPelangganBaru)) { ?>
                        <tr>
                            <td><?= $p['nama_pelanggan']; ?></td>
                            <td align="right"><?= $p['nomor_kwh']; ?></td>
                        </tr>
                    <?php } ?>
                </table>
            </div>

            <div class="card">
                <h3 style="color:#ef4444">⚠️ Belum Bayar</h3>
                <table width="100%" cellpadding="10">
                    <?php while ($b = mysqli_fetch_assoc($qBelumBayar)) { ?>
                        <tr>
                            <td><?= $b['nama_pelanggan']; ?></td>
                            <td align="right">
                                <?= $namaBulan[$b['bulan']].' '.$b['tahun']; ?>
                            </td>
                        </tr>
                    <?php } ?>
                </table>
            </div>
        </div>
        <div class="content-inner">
    </div>

    <?php include "footer.php"; ?>