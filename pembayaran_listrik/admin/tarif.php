<?php
include "header.php";
include "../config/koneksi.php";

// ambil data tarif
$dataTarif = mysqli_query($conn, "SELECT * FROM tarif ORDER BY daya ASC");
?>

<div class="dashboard">
    <?php include "sidebar.php"; ?>

    <div class="content">

        <div class="topbar">
            <h3>Data Tarif</h3>
            <span>Kelola Tarif Listrik</span>
        </div>

        <!-- FORM TAMBAH TARIF -->
        <div class="card" style="margin-bottom:20px;">
            <h3>Tambah Tarif</h3>

            <form method="POST" action="tarif_simpan.php">
                <input type="number" name="daya" placeholder="Daya (VA)" required>
                <input type="number" name="tarifperkwh" placeholder="Tarif per KWh" required>

                <button type="submit" style="margin-top:10px;">Simpan</button>
            </form>
        </div>

        <!-- TABEL TARIF -->
        <div class="card">
            <h3>Daftar Tarif</h3>

            <table width="100%" cellpadding="10" cellspacing="0">
                <tr style="background:#f4f6f9;">
                    <th>No</th>
                    <th>Daya</th>
                    <th>Tarif / KWh</th>
                    <th>Aksi</th>
                </tr>

                <?php $no=1; while($t = mysqli_fetch_assoc($dataTarif)) { ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= $t['daya']; ?> VA</td>
                    <td>Rp <?= number_format($t['tarifperkwh'],0,',','.'); ?></td>
                    <td>
                        <a href="tarif_hapus.php?id=<?= $t['id_tarif']; ?>"
                           onclick="return confirm('Hapus tarif ini?')">
                           🗑 Hapus
                        </a>
                    </td>
                </tr>
                <?php } ?>
            </table>
        </div>

    </div>
</div>
