<?php
include "header.php";
include "../config/koneksi.php";

$q = mysqli_query(
    $conn,
    "SELECT 
    t.id_tagihan,
    p.id_pelanggan,
    p.nama_pelanggan,
    t.bulan,
    t.tahun,
    t.jumlah_meter,
    (t.jumlah_meter * tr.tarifperkwh) AS total_listrik,
    t.status
FROM tagihan t
JOIN penggunaan pg ON t.id_penggunaan = pg.id_penggunaan
JOIN pelanggan p ON pg.id_pelanggan = p.id_pelanggan
JOIN tarif tr ON p.id_tarif = tr.id_tarif
WHERE t.status = 'belum'
ORDER BY t.id_tagihan DESC"
);
?>

<div class="dashboard">
    <?php include "sidebar.php"; ?>
    <div class="content">

        <div class="topbar">
            <h3>Pembayaran Listrik</h3>
        </div>

        <div class="card">
            <table width="100%" cellpadding="10">
                <tr style="background:#f4f6f9">
                    <th>Pelanggan</th>
                    <th>Bulan</th>
                    <th>Tahun</th>
                    <th>Total</th>
                    <th>Aksi</th>
                </tr>

                <?php while ($t = mysqli_fetch_assoc($q)) { ?>
                    <tr>
                        <td><?= $t['nama_pelanggan'] ?></td>
                        <td><?= $t['bulan'] ?></td>
                        <td><?= $t['tahun'] ?></td>
                        <td>Rp <?= number_format($t['total_listrik']) ?></td>
                        <td>
                            <a href="pembayaran_proses.php?id=<?= $t['id_tagihan'] ?>"
                                onclick="return confirm('Konfirmasi pembayaran?')">
                                💰 Bayar
                            </a>
                        </td>
                    </tr>
                <?php } ?>
            </table>
        </div>

    </div>
</div>