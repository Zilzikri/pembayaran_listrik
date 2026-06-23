<?php
include "header.php";
include "../config/koneksi.php";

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


$q = mysqli_query(
    $conn,
    "SELECT 
    t.id_tagihan,
    p.nama_pelanggan,
    t.bulan,
    t.tahun,
    t.jumlah_meter,
    (t.jumlah_meter * tr.tarifperkwh) AS total_bayar,
    t.status
 FROM tagihan t
 JOIN penggunaan pg ON t.id_penggunaan = pg.id_penggunaan
 JOIN pelanggan p ON pg.id_pelanggan = p.id_pelanggan
 JOIN tarif tr ON p.id_tarif = tr.id_tarif
 ORDER BY t.id_tagihan DESC"
);
?>

<div class="dashboard">
    <?php include "sidebar.php"; ?>
    <div class="content">

        <div class="topbar">
            <h3>Data Tagihan</h3>
        </div>

        <div class="card">
            <table width="100%" cellpadding="10">
                <tr style="background:#f4f6f9">
                    <th>Pelanggan</th>
                    <th>Bulan</th>
                    <th>Tahun</th>
                    <th>kWh</th>
                    <th>Total Bayar</th>
                    <th>Status</th>
                </tr>

                <?php while ($t = mysqli_fetch_assoc($q)) { ?>
                    <tr>
                        <td><?= $t['nama_pelanggan'] ?></td>
                        <td><?= $namaBulan[$t['bulan']] ?></td>
                        <td><?= $t['tahun'] ?></td>
                        <td><?= $t['jumlah_meter'] ?></td>
                        <td>Rp <?= number_format($t['total_bayar']) ?></td>
                        <td>
                            <?php if ($t['status'] == 'lunas') { ?>
                                <span style="color:green;font-weight:bold;">LUNAS</span>
                            <?php } else { ?>
                                <span style="color:red;font-weight:bold;">BELUM</span>
                            <?php } ?>
                        </td>

                    </tr>
                <?php } ?>
            </table>
        </div>

    </div>
</div>