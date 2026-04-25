<?php
include 'koneksi.php';

$id = $_GET['id'];
mysqli_query($conn, "DELETE FROM kas WHERE id='$id'");

header("location:index.php");
?>