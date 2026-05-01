<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Laporan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">
    <h3>Laporan Penjualan</h3>

<table class="table table-bordered table-striped">
<tr>
    <th>Tanggal</th>
    <th>Pembeli</th>
    <th>Motor</th>
    <th>Jumlah</th>
    <th>Total</th>
</tr>

<?php
$data = mysqli_query($conn, "
    SELECT p.*, m.nama_motor 
    FROM penjualan p 
    JOIN motor m ON p.id_motor = m.id
");

while ($d = mysqli_fetch_array($data)) {
?>
<tr>
    <td><?= $d['tanggal'] ?></td>
    <td><?= $d['nama_pembeli'] ?></td>
    <td><?= $d['nama_motor'] ?></td>
    <td><?= $d['jumlah'] ?></td>
    <td><?= $d['total'] ?></td>
</tr>
<?php } ?>
</table>

<a href="dashboard.php" class="btn btn-secondary">Kembali</a>

</div>
</body>
</html>