<?php
include "koneksi.php";

// Hitung jumlah aduan
$total = mysqli_query($conn, "SELECT COUNT(*) as jumlah FROM input_pelaporan");
$data = mysqli_fetch_assoc($total);
$jumlah_aduan = $data['jumlah'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-dark bg-primary">
    <div class="container-fluid">
        <span class="navbar-brand mb-0 h1">Dashboard Pelaporan</span>
        <a href="daftar_aduan.php" class="btn btn-light btn-sm">Daftar Aduan</a>
    </div>
</nav>

<!-- Content -->
<div class="container mt-5">
    <div class="row justify-content-center">

        <div class="col-md-4">
            <div class="card text-center shadow">
                <div class="card-body">
                    <h5 class="card-title">Total Aduan</h5>
                    <h2 class="text-primary"><?= $jumlah_aduan ?></h2>
                </div>
            </div>
        </div>

    </div>
</div>

</body>
</html>
