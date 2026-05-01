<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard SIA Motor</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-dark bg-dark">
  <div class="container-fluid">
    <span class="navbar-brand">SIA Penjualan Motor</span>
  </div>
</nav>

<div class="container mt-4">
    <h3>Dashboard</h3>
    <div class="row mt-3">

        <div class="col-md-4">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <h5>Data Motor</h5>
                    <a href="motor.php" class="btn btn-light">Masuk</a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <h5>Transaksi</h5>
                    <a href="penjualan.php" class="btn btn-light">Masuk</a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card bg-warning text-dark">
                <div class="card-body">
                    <h5>Laporan</h5>
                    <a href="laporan.php" class="btn btn-dark">Masuk</a>
                </div>
            </div>
        </div>

    </div>
</div>

</body>
</html>