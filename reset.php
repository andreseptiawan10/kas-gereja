<?php
include 'koneksi.php';

$data = mysqli_query($conn, "SELECT * FROM kas ORDER BY id ASC");

$saldo = 0;

while ($d = mysqli_fetch_array($data)) {
    $saldo = $saldo + $d['pemasukan'] - $d['pengeluaran'];

    mysqli_query($conn, "UPDATE kas SET saldo='$saldo' WHERE id='".$d['id']."'");
}

header("location:index.php");
?>