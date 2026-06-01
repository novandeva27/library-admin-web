<?php
session_start();

$db = mysqli_connect("localhost","root","","perpustakaan");

if(mysqli_connect_errno()){
	echo mysqli_connect_error();
}

$idp=$_GET['id'];

	$query=mysqli_query($db,"UPDATE datapeminjaman set tanggalkembalian='".date('Y-m-d')."', statuspeminjaman='Sudah Dikembalikan'
	where id_datapeminjaman=".$idp."");

echo "<script>alert('Simpan berhasil'); window.location ='data_peminjaman.php';</script>";

?>
