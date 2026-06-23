<?php
include "header.php";
include "../config/koneksi.php";

// ambil data tarif (untuk dropdown)
$qTarif = mysqli_query($conn, "SELECT * FROM tarif");

// ambil data pelanggan
$qPelanggan = mysqli_query($conn,
    "SELECT p.*, t.daya 
     FROM pelanggan p
     JOIN tarif t ON p.id_tarif = t.id_tarif
     ORDER BY p.nama_pelanggan ASC");
?>

<div class="dashboard">
    <?php include "sidebar.php"; ?>

    <div class="content">

        <div class="topbar">
            <h3>Data Pelanggan</h3>
            <span>Kelola Pelanggan</span>
        </div>

        <!-- FORM TAMBAH PELANGGAN -->
        <div class="card" style="margin-bottom:20px;">
            <h3>Tambah Pelanggan</h3>

            <form method="POST" action="pelanggan_simpan.php">
                <input type="text" name="username" placeholder="Username" required>
                <input type="password" name="password" placeholder="Password" required>
                <input type="text" name="nama_pelanggan" placeholder="Nama Pelanggan" required>
                <input type="text" name="alamat" placeholder="Alamat" required>
                <input type="text" name="nomor_kwh" placeholder="Nomor KWH" required>

                <select name="id_tarif" required>
                    <option value="">-- Pilih Daya / Tarif --</option>
                    <?php while($t = mysqli_fetch_assoc($qTarif)) { ?>
                        <option value="<?= $t['id_tarif']; ?>">
                            <?= $t['daya']; ?> VA
                        </option>
                    <?php } ?>
                </select>

                <button type="submit" style="margin-top:10px;">Simpan</button>
            </form>
        </div>

        <!-- TABEL PELANGGAN -->
        <div class="card">
            <h3>Daftar Pelanggan</h3>

            <table width="100%" cellpadding="10" cellspacing="0">
                <tr style="background:#f4f6f9;">
                    <th>No</th>
                    <th>Nama</th>
                    <th>Username</th>
                    <th>No KWH</th>
                    <th>Daya</th>
                    <th>Aksi</th>
                </tr>

                <?php $no=1; while($p = mysqli_fetch_assoc($qPelanggan)) { ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= $p['nama_pelanggan']; ?></td>
                    <td><?= $p['username']; ?></td>
                    <td><?= $p['nomor_kwh']; ?></td>
                    <td><?= $p['daya']; ?> VA</td>
                    <td>
                        <a href="pelanggan_hapus.php?id=<?= $p['id_pelanggan']; ?>"
                           onclick="return confirm('Hapus pelanggan ini?')">
                           🗑 Hapus
                        </a>
                    </td>
                </tr>
                <?php } ?>
            </table>
        </div>

    </div>
</div>
