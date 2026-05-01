<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Data Motor</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">
    <h3>Data Motor</h3>

    <div class="card p-3 mb-3">
        <form method="POST">
            <input class="form-control mb-2" type="text" name="nama" placeholder="Nama Motor" required>
            <input class="form-control mb-2" type="text" name="merk" placeholder="Merk" required>
            <input class="form-control mb-2" type="number" name="harga" placeholder="Harga" required>
            <input class="form-control mb-2" type="number" name="stok" placeholder="Stok" required>
            <button class="btn btn-primary" name="simpan">Simpan</button>
        </form>
    </div>

<?php
if (isset($_POST['simpan'])) {
    mysqli_query($conn, "INSERT INTO motor VALUES('', '$_POST[nama]', '$_POST[merk]', '$_POST[harga]', '$_POST[stok]')");
}
?>

<table class="table table-bordered table-striped">
<tr>
    <th>Nama</th>
    <th>Merk</th>
    <th>Harga</th>
    <th>Stok</th>
</tr>

<?php
$data = mysqli_query($conn, "SELECT * FROM motor");
while ($d = mysqli_fetch_array($data)) {
?>
<tr>
    <td><?= $d['nama_motor'] ?></td>
    <td><?= $d['merk'] ?></td>
    <td><?= $d['harga'] ?></td>
    <td><?= $d['stok'] ?></td>
</tr>
<?php } ?>
</table>

<a href="dashboard.php" class="btn btn-secondary">Kembali</a>

</div>
</body>
</html>