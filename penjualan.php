<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Transaksi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">
    <h3>Transaksi Penjualan</h3>

    <div class="card p-3 mb-3">
        <form method="POST">
            <input class="form-control mb-2" type="text" name="nama" placeholder="Nama Pembeli" required>

            <select class="form-control mb-2" name="motor">
                <?php
                $motor = mysqli_query($conn, "SELECT * FROM motor");
                while ($m = mysqli_fetch_array($motor)) {
                    echo "<option value='$m[id]'>$m[nama_motor]</option>";
                }
                ?>
            </select>

            <input class="form-control mb-2" type="number" name="jumlah" placeholder="Jumlah" required>

            <button class="btn btn-success" name="jual">Proses</button>
        </form>
    </div>

<?php
if (isset($_POST['jual'])) {
    $id_motor = $_POST['motor'];
    $jumlah = $_POST['jumlah'];

    $data = mysqli_fetch_array(mysqli_query($conn, "SELECT * FROM motor WHERE id='$id_motor'"));
    $total = $data['harga'] * $jumlah;

    mysqli_query($conn, "INSERT INTO penjualan VALUES('', NOW(), '$_POST[nama]', '$id_motor', '$jumlah', '$total')");
}
?>

<a href="dashboard.php" class="btn btn-secondary">Kembali</a>

</div>
</body>
</html>