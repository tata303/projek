<?php
include "koneksi.php";
if (isset($_POST ['login'])) {
    $user=$_POST(['username']);
    $pass=$_POST(['password']);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">    <title>From Pelaporan</title>
    <title>Login</title>
</head>
<body class="bg-light">

<div class="container mt-5">
  <div class="row">
    <div class="card">
    
    <h5 class="text-center mb-3">Login Admin</h5>
    <div class="form-floating mb-3">

  
    <div class="form-floating mb-3">
  <input type="username" class="form-control" id="floatingInput" placeholder="">
  <label for="floatingInput">Username</label>
</div>
<div class="form-floating mb-3">
  <input type="password" class="form-control" id="floatingPassword" placeholder="">
  <label for="floatingPassword">Password</label>
</div>
<button name="login" class="btn btn-primary w-100 mb-2">Login</button>
<a href="index.php" class="btn btn-secondary w-100">⬅ Kembali</a>
</form>
</div>
</div>
    
</body>
</html>