<?php
include "koneksi.php"; 

$username = $_POST['username'];
$password = $_POST['password']; 

$query = mysqli_query($koneksi, "SELECT * FROM tbl_admin WHERE username='$username' AND password='$password'");

$cek = mysqli_num_rows($query);
echo $cek
?>