<?php
session_start();


// Proteksi login (lebih aman)
if (!isset($_SESSION['status']) || $_SESSION['status'] != "login") {
    header("location:login.php");
    exit;
}

include 'koneksi.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Kas Gereja</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)),
            url('assets/background.jpeg');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
        }

        .header {
            background: rgba(0,0,0,0.6);
            color: white;
            padding: 20px;
            border-radius: 15px;
            position: relative;
        }

        .card {
            border-radius: 15px;
            background: rgba(255,255,255,0.95);
        }
    </style>
</head>

<body>

<div class="container mt-4">

<!-- HEADER -->
<div class="header text-center mb-4">
    <h2>💒 Sistem Kas Gereja</h2>

    <!-- Logout -->
    <a href="logout.php" class="btn btn-danger btn-sm position-absolute top-0 end-0 m-3">
        Logout
    </a>
</div>

<div class="row">

<!-- FORM -->
<div class="col-md-4">
<div class="card p-3 shadow">
<h5>Tambah Data</h5>

<form method="POST">
    <input type="text" name="nama" class="form-control mb-2" placeholder="Nama Pemberi" required>

<select name="kategori_id" class="form-control mb-2" required>
    <option value="">-- Pilih Jenis Kas --</option>
    <?php
    $kategori = mysqli_query($conn, "SELECT * FROM kategori");
    while ($k = mysqli_fetch_array($kategori)) {
        echo "<option value='$k[id]'>$k[nama_kategori]</option>";
    }
    ?>
</select>

    <input type="date" name="tanggal" class="form-control mb-2" required>
    <input type="text" name="keterangan" class="form-control mb-2" placeholder="Keterangan" required>
    <input type="number" name="pemasukan" class="form-control mb-2" placeholder="Pemasukan">
    <input type="number" name="pengeluaran" class="form-control mb-2" placeholder="Pengeluaran">

    <button name="simpan" class="btn btn-primary w-100">Simpan</button>
</form>

<?php
if (isset($_POST['simpan'])) {

    $tanggal = $_POST['tanggal'];
    $keterangan = $_POST['keterangan'];
    $nama = $_POST['nama'];
    $kategori_id = $_POST['kategori_id'];
    $pemasukan = $_POST['pemasukan'] ?: 0;
    $pengeluaran = $_POST['pengeluaran'] ?: 0;

    // Ambil saldo terakhir
    $last = mysqli_query($conn, "
    SELECT saldo FROM kas 
    WHERE kategori_id='$kategori_id'
    ORDER BY id DESC LIMIT 1
    ");
    $data_last = mysqli_fetch_array($last);
    $saldo_sebelumnya = $data_last ? $data_last['saldo'] : 0;

    // Hitung saldo baru
    $saldo_baru = $saldo_sebelumnya + $pemasukan - $pengeluaran;

    mysqli_query($conn, "INSERT INTO kas 
    (tanggal,keterangan,pemasukan,pengeluaran,saldo,nama,kategori_id)
    VALUES 
    ('$tanggal','$keterangan','$pemasukan','$pengeluaran','$saldo_baru','$nama','$kategori_id')");

    echo "<div class='alert alert-success mt-2'>Data tersimpan</div>";
}
?>

<a href="reset.php" class="btn btn-warning mt-2 w-100">
    🔄 Hitung Ulang Saldo
</a>

</div>
</div>

<!-- TABEL -->
<div class="col-md-8">
<div class="card p-3 shadow">
<h5>Data Kas</h5>

<?php
$where_total = "WHERE 1=1";

if (isset($_GET['kategori'])) {
    $id = intval($_GET['kategori']);
    $where_total .= " AND kategori_id='$id'";
}

if (isset($_GET['cari']) && $_GET['cari'] != '') {
    $cari = mysqli_real_escape_string($conn, $_GET['cari']);
    $where_total .= " AND nama LIKE '%$cari%'";
}

$q = mysqli_query($conn, "
SELECT 
SUM(pemasukan) as masuk,
SUM(pengeluaran) as keluar,
SUM(pemasukan - pengeluaran) as saldo
FROM kas
$where_total
");

$r = mysqli_fetch_array($q);
?>

<div class="alert alert-info">
    💰 Total Saldo: <b>Rp <?= number_format($r['saldo'] ?? 0,0,',','.'); ?></b> |
    🟢 Pemasukan: Rp <?= number_format($r['masuk'],0,',','.'); ?> |
    🔴 Pengeluaran: Rp <?= number_format($r['keluar'],0,',','.'); ?>
</div>


<!-- ✅ MENU KATEGORI -->
<div class="mb-3">
    
    <form method="GET" class="mb-3">

    <?php if (isset($_GET['kategori'])) { ?>
        <input type="hidden" name="kategori" value="<?= $_GET['kategori']; ?>">
    <?php } ?>

    <input type="text" name="cari" class="form-control"
        placeholder="Cari nama..."
        value="<?= $_GET['cari'] ?? '' ?>">
    </form>
    <a href="index.php" class="btn btn-secondary btn-sm">Semua</a>

    <?php
    $kategori = mysqli_query($conn, "SELECT * FROM kategori");
    while ($k = mysqli_fetch_array($kategori)) {
        echo "<a href='?kategori=".$k['id']."' class='btn btn-primary btn-sm'>".$k['nama_kategori']."</a> ";
    }
    ?>
</div>

<!-- ✅ JUDUL DINAMIS (BONUS) -->
<?php
if (isset($_GET['kategori'])) {
    $id = $_GET['kategori'];
    $k = mysqli_fetch_array(mysqli_query($conn, "SELECT * FROM kategori WHERE id='$id'"));
    echo "<h6>Menampilkan: <b>".$k['nama_kategori']."</b></h6>";
} else {
    echo "<h6>Menampilkan: <b>Semua Data</b></h6>";
}
?>

<table class="table table-striped">
<thead class="table-dark">
<tr>
    <th>Nama</th>
    <th>Kategori</th>
    <th>Tanggal</th>
    <th>Keterangan</th>
    <th>Masuk</th>
    <th>Keluar</th>
    <th>Saldo</th>
    <th>Aksi</th>
</tr>
</thead>

<tbody>
<?php
$where = "WHERE 1=1";

if (isset($_GET['kategori'])) {
    $id = intval($_GET['kategori']);
    $where .= " AND kas.kategori_id = '$id'";
}

if (isset($_GET['cari']) && $_GET['cari'] != '') {
    $cari = mysqli_real_escape_string($conn, $_GET['cari']);
    $where .= " AND kas.nama LIKE '%$cari%'";
}

$data = mysqli_query($conn, "
SELECT kas.*, kategori.nama_kategori 
FROM kas 
LEFT JOIN kategori ON kas.kategori_id = kategori.id
$where
ORDER BY kas.id DESC
");

while ($d = mysqli_fetch_array($data)) {
?>
<tr>
    <td><span class="badge bg-success"><?= $d['nama'] ? $d['nama'] : '-'; ?></span></td>

    <td>
        <span class="badge bg-primary">
            <?= $d['nama_kategori'] ? $d['nama_kategori'] : '-'; ?>
        </span>
    </td>

    <td><?= $d['tanggal']; ?></td>
    <td><?= $d['keterangan']; ?></td>
    <td class="text-success">Rp <?= number_format($d['pemasukan']); ?></td>
    <td class="text-danger">Rp <?= number_format($d['pengeluaran']); ?></td>
    <td><b>Rp <?= number_format($d['saldo']); ?></b></td>
    <td>
        <a href="edit.php?id=<?= $d['id']; ?>" class="btn btn-warning btn-sm">
            Edit
        </a>
        <a href="hapus.php?id=<?= $d['id']; ?>" class="btn btn-danger btn-sm">
            Hapus
        </a>
    </td>
</tr>
<?php } ?>
</tbody>
</table>

</div>
</div>

</div>
</div>

</body>
</html>