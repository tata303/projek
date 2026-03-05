<?php
include "koneksi.php";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Daftar Aduan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
  <div class="card p-4 shadow">
    <h5 class="text-center mb-4">Daftar Aduan</h5>

    <table class="table table-dark table-striped">
      <thead>
        <tr>
          <th>No</th>
          <th>NIS</th>
          <th>Kategori</th>
          <th>Lokasi</th>
          <th>Keterangan</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $no = 1;
        $data = mysqli_query($conn, "SELECT * FROM input_aspirasi");

        while ($d = mysqli_fetch_assoc($data)) {
        ?>
        <tr>
          <td><?= $no++ ?></td>
          <td><?= $d['nis'] ?></td>
          <td><?= $d['kategori'] ?></td>
          <td><?= $d['lokasi'] ?></td>
          <td><?= $d['keterangan'] ?></td>
        </tr>
        <?php } ?>
      </tbody>
    </table>

    <a href="index.php" class="btn btn-secondary w-100">⬅ Kembali</a>

  </div>
</div>

</body>
</html>
