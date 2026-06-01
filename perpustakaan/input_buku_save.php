<?php
session_start();

$db = mysqli_connect("localhost","root","","perpustakaan");

if(mysqli_connect_errno()){
	echo mysqli_connect_error();
}

$nama = trim(mysqli_real_escape_string($db,$_POST['nama']));
$tanggalmeminjam = trim(mysqli_real_escape_string($db,$_POST['tanggalmeminjam']));
$tanggalmakskembalian = date  ('Y-m-d',strtotime ('+6 days', strtotime ($tanggalmeminjam)));
$judulbuku        = $_POST['judulbuku'];

			$query=mysqli_query($db,"INSERT INTO datapeminjaman (id_databuku, nama, tanggalmeminjam,bataskembalian, statuspeminjaman)
			VALUES ('".$judulbuku."','".$nama."','".$tanggalmeminjam."','".$tanggalmakskembalian."','Belum Dikembalikan')");
			

	echo "<script>alert('Simpan berhasil'); window.location ='data_peminjaman.php';</script>";

?>
