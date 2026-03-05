<?php
$conn = mysqli_connect("localhost","root","","try_out_burury");

if(!$conn){
    die("Koneksi gagal : " . mysqli_connect_error());
}
?>