<?php
include "../config/koneksi.php";

$daya = $_POST['daya'];
$tarif = $_POST['tarifperkwh'];

mysqli_begin_transaction($conn);

try {
    mysqli_query($conn,
        "INSERT INTO tarif (daya, tarifperkwh)
         VALUES ('$daya', '$tarif')"
    );

    mysqli_commit($conn);
    header("Location: tarif.php?status=sukses");
} catch (Exception $e) {
    mysqli_rollback($conn);
    echo "Gagal menyimpan tarif";
}
