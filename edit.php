<?php
include 'koneksi.php';

$id = $_GET['id'];
$data = mysqli_fetch_array(mysqli_query($conn, "SELECT * FROM kas WHERE id='$id'"));
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Data</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="container mt-5">

<h3>Edit Data Kas</h3>

<form method="POST">

<input type="text" name="nama" value="<?= $data['nama']; ?>" class="form-control mb-2">

<input type="date" name="tanggal" value="<?= $data['tanggal']; ?>" class="form-control mb-2">

<input type="text" name="keterangan" value="<?= $data['keterangan']; ?>" class="form-control mb-2">

<input type="number" name="pemasukan" value="<?= $data['pemasukan']; ?>" class="form-control mb-2">

<input type="number" name="pengeluaran" value="<?= $data['pengeluaran']; ?>" class="form-control mb-2">

<button name="update" class="btn btn-success">Update</button>

</form>

<?php
if (isset($_POST['update'])) {

    $nama = $_POST['nama'];
    $tanggal = $_POST['tanggal'];
    $keterangan = $_POST['keterangan'];
    $pemasukan = $_POST['pemasukan'];
    $pengeluaran = $_POST['pengeluaran'];

    mysqli_query($conn, "
    UPDATE kas SET 
    nama='$nama',
    tanggal='$tanggal',
    keterangan='$keterangan',
    pemasukan='$pemasukan',
    pengeluaran='$pengeluaran'
    WHERE id='$id'
    ");

    echo "<script>
    alert('Data berhasil diupdate');
    window.location='index.php';
    </script>";
}
?>

</body>
</html>