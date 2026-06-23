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


$pelanggan = mysqli_query(
    $conn,
    "SELECT id_pelanggan, nama_pelanggan FROM pelanggan"
);

$data = mysqli_query(
    $conn,
    "SELECT pg.*, p.nama_pelanggan
     FROM penggunaan pg
     JOIN pelanggan p ON pg.id_pelanggan = p.id_pelanggan
     ORDER BY pg.id_penggunaan DESC"
);
?>

<div class="dashboard">
    <?php include "sidebar.php"; ?>
    <div class="content">

        <div class="topbar">
            <h3>Input Penggunaan</h3>
        </div>

        <div class="card" style="margin-bottom:20px">
            <form method="POST" action="penggunaan_simpan.php">
                <select name="id_pelanggan" required>
                    <option value="">-- Pilih Pelanggan --</option>
                    <?php while ($p = mysqli_fetch_assoc($pelanggan)) { ?>
                        <option value="<?= $p['id_pelanggan'] ?>">
                            <?= $p['nama_pelanggan'] ?>
                        </option>
                    <?php } ?>
                </select>

                <select name="bulan" required>
                    <option value="">-- Pilih Bulan --</option>
                    <option value="1">Januari</option>
                    <option value="2">Februari</option>
                    <option value="3">Maret</option>
                    <option value="4">April</option>
                    <option value="5">Mei</option>
                    <option value="6">Juni</option>
                    <option value="7">Juli</option>
                    <option value="8">Agustus</option>
                    <option value="9">September</option>
                    <option value="10">Oktober</option>
                    <option value="11">November</option>
                    <option value="12">Desember</option>
                </select>
                <input type="number" name="tahun" placeholder="Tahun" required>
                <input type="number" name="meter_awal" placeholder="Meter Awal" required>
                <input type="number" name="meter_akhir" placeholder="Meter Akhir" required>

                <button type="submit">Simpan & Generate Tagihan</button>
            </form>
        </div>

        <div class="card">
            <table width="100%" cellpadding="10">
                <tr style="background:#f4f6f9">
                    <th>Pelanggan</th>
                    <th>Bulan</th>
                    <th>Tahun</th>
                    <th>Pemakaian</th>
                </tr>
                <?php while ($d = mysqli_fetch_assoc($data)) { ?>
                    <tr>
                        <td><?= $d['nama_pelanggan'] ?></td>
                        <td><?= $namaBulan[$d['bulan']] ?></td>
                        <td><?= $d['tahun'] ?></td>
                        <td><?= $d['meter_akhir'] - $d['meter_awal'] ?> kWh</td>
                    </tr>
                <?php } ?>
            </table>
        </div>

    </div>
</div>