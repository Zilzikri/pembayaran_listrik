<?php
include "../config/koneksi.php";

$id = $_GET['id'];

mysqli_begin_transaction($conn);

try {
    mysqli_query($conn,
        "DELETE FROM pelanggan WHERE id_pelanggan='$id'");

    // SESUAI KETENTUAN SOAL → ROLLBACK
    mysqli_rollback($conn);

    header("Location: pelanggan.php?status=rollback");
} catch (Exception $e) {
    mysqli_rollback($conn);
    echo "Terjadi kesalahan";
}
