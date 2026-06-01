<?php
session_start();

$db = mysqli_connect("localhost","root","","perpustakaan");

if(mysqli_connect_errno()){
	echo mysqli_connect_error();
}

$username = trim(mysqli_real_escape_string($db,$_POST['username']));
$password = trim(mysqli_real_escape_string($db,$_POST['password']));

$sql_login = mysqli_query($db,"select * from admin where username = '$username' and password = '$password'") or die (mysqli_error($db));

//$row = mysqli_fetch_array($sql_login);
if (mysqli_num_rows($sql_login)>0){
	echo "<script>alert('Login berhasil! Selamat Datang!'); window.location ='home.php';</script>";
}
else {
	echo "<script>alert('Login gagal! Silakan login kembali'); window.location ='login.php';</script>";
}


?>