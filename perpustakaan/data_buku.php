<?php
include "koneksi.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
 <meta charset="UTF-8">
 <title>Data Buku</title>
 <link rel="stylesheet" href="stylehome.css">

</head>
<body>
 <div class="navbar">
  <h3 class="admin">Data Buku</h3>
 </div>
 <div class="sidebar">
  <div class="nav"></div>
		<a href="home.php"><image src = "rumah2.png" width ="61px" style = "margin-left: 6px; margin-top: 20px;"></a><br>
		<a href="logout.php"><image src = "logouds.png" width ="63px" style = "margin-left: 2px; margin-top: 20px;"></a><br>
 </div>
 <div class="wrapper">
	<table align="center" width="80%" style="margin-left: 180px; margin-top: 30px;" border="1">
		<tr align="center" bgcolor = "yellow">
			<td>No.</td>
			<td>Judul Buku</td>
			<td>Penerbit</td>
			<td>Tahun Terbit</td>
		</tr>
		<?php
		$no=1;
		$data=mysqli_query($koneksi, "select * from databuku");
		while ($row=mysqli_fetch_array($data)) {
		?>
			<tr align="center">
				<td><?php echo $no++; ?></td>
				<td><?php echo $row['judulbuku']; ?></td>
				<td><?php echo $row['penerbit']; ?></td>
				<td><?php echo $row['tahunterbit']; ?></td>
			</tr>
		<?php
		}
		
		?>
	 </table>
 </div>
</body>
</html>
