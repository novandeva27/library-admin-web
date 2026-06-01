<?php
include "koneksi.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
 <meta charset="UTF-8">
 <title>Data Peminjaman</title>
 <link rel="stylesheet" href="stylehome.css">

</head>
<body>
 <div class="navbar">
  <h3 class="admin">Data Peminjam</h3>
 </div>
 <div class="sidebar">
  <div class="nav"></div>
	<a href="home.php"><image src = "rumah2.png" width ="61px" style = "margin-left: 6px; margin-top: 20px;"></a><br>
    <a href="logout.php"><image src = "logouds.png" width ="63px" style = "margin-left: 2px; margin-top: 20px;"></a><br>
 </div>
 <div class="wrapper">
	<table align="center" width="80%" style="margin-left: 180px; margin-top: 30px;" border="0">
		<tr>
			<td>
			<a href="input_buku.php"><button type="submit" class="btn btn-primary btn-sm">Inputan Baru</button></a>
		</tr>
	</table>
	<table align="center" width="80%" style="margin-left: 180px; margin-top: 30px;" border="1">
		<tr align="center" height ="50px">
			<td>No.</td>
			<td>Nama</td>
			<td>Buku yang Dipinjam</td>
			<td>Tanggal Meminjam</td>
			<td>Tanggal Kembali</td>
			<td>Status Peminjaman</td>
		</tr>
		
		<?php
		$no=1;
		$data=mysqli_query($koneksi, "select * from datapeminjaman a inner join databuku b on a.id_databuku=b.id_databuku");
		while ($row=mysqli_fetch_array($data)) {
		
		if($row['tanggalkembalian']=="0000-00-00"){
			$status=$row['statuspeminjaman'] ."&nbsp;<a href='status.php?id=".$row['id_datapeminjaman']."'><button type='submit' class='btn btn-primary btn-xs'>Ubah</button></a>";
		}else{
			$status=$row['statuspeminjaman'];
		}
		?>
			<tr align="center"height ="50px">
				<td><?php echo $no++; ?></td>
				<td><?php echo $row['nama']; ?></td>
				<td><?php echo $row['judulbuku']; ?></td>
				<td><?php echo $row['tanggalmeminjam']; ?></td>
				<td><?php echo $row['tanggalkembalian']; ?></td></href>
				<td><?php echo $status; ?></td>
			</tr>
		<?php
		}
		
		?>
	 </table>

 </div>
</body>
</html>
