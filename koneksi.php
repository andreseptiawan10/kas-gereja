<?php
$conn = mysqli_connect("localhost", "root", "", "kas_gereja");

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>