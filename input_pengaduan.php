<?php
include "koneksi.php";
if(isset($_POST['simpan'])){
    $nis=($_POST['nis']); 
    $kategori=($_POST['id_kategori']); 
    $lokasi=($_POST['lokasi']); 
    $ket=($_POST['ket']); 

    $query = "INSERT INTO input_aspirasi (id, nis, id kategori, lokasi, ket) VALUES ('', '$nis', '$kategori', '$lokasi', '$ket')";   
     $simpan=mysqli_query($koneksi, $query);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">    <title>From Pelaporan</title>
</head>
<body class="bg-light">

<div class="container mt-5">
  <div class="row">
    <div class="card">
    
    <h5 class="text-center mb-3">Form Pelaporan</h5>
    <div class="form-floating mb-3">

    <form method="post">
  
    <div class="form-floating mb-3">
  <input type="nis" class="form-control" id="floatingInput" name="nis" placeholder="">
  <label for="floatingInput">Nis</label>
</div>
<div class="form-floating mb-3">
  <input type="kategori" class="form-control" id="floatingPassword" name="kategori" placeholder="">
  <label for="floatingPassword">Kategori</label>
</div>
<div class="form-floating mb-3">
  <input type="lokasi" class="form-control" id="floatingPassword" name="lokasi" placeholder="">
  <label for="floatingPassword">Lokasi</label>
</div>
<div class="form-floating mb-3">
<textarea name="keterangan" class="form-control mb-3" id="floatingPassword" name="keterangan" placeholder="" required></textarea>
  <label for="floatingPassword">Keterangan</label>
</div>
<button name="kirim" class="btn btn-primary w-100 mb-2">Kirim</button>
<a href="index.php" class="btn btn-secondary w-100">⬅ Kembali</a>
</form>
</div>
</div>
    
</body>
</html>