<!DOCTYPE html>
<html lang="en">
<head>
 <meta charset="UTF-8">
 <title>Input Peminjaman</title>
 <link rel="stylesheet" href="stylehome.css">

</head>
<body>
 <div class="navbar">
  <h3 class="admin">Masukkan Peminjaman</h3>
 </div>
 <div class="sidebar">
  <div class="nav"></div>
  	<a href="home.php"><image src = "rumah2.png" width ="61px" style = "margin-left: 6px; margin-top: 20px;"></a><br>
    <a href="logout.php"><image src = "logouds.png" width ="63px" style = "margin-left: 2px; margin-top: 20px;"></a><br>
 </div>
 <div class="wrapper">
	
	<form method="POST" action="input_buku_save.php">
		<table align="center" width="60%" style="margin-left: 400px; margin-top: 30px;" border="0">
		<tr height="30px">
			<td width="25%" valign="top">Nama </td>
			<td width="5%" valign="top">:</td>
			<td width="70%" valign="top"><input type="text" name="nama" value="" placeholder="Nama Lengkap"></td>
		</tr>
		<tr height="30px">
			<td width="25%" valign="top">Tanggal Peminjaman</td>
			<td width="5%" valign="top">:</td>
			<td width="70%" valign="top"><input type="date" name="tanggalmeminjam" value="" placeholder="Tanggal Meminjam"></td>
		</tr>
		<tr height="30px">
		<td width="25%" valign="top">Judul Buku </td>
		<td width="5%" valign="top">:</td>

			<td><select name="judulbuku">
			
			<option value="1">1.Laskar Pelangi : Nidji version</option>
			<option value="2">2.Panduan Cara Memasak Nasi Goreng Tanpa Nasi(limited edition)</option>
			<option value="3">3.Atlas dunia : Kata kata penjuru dunia</option>
			<option value="4">4.Gombalan maut anak SMA (bisa ditulis tapi tak bisa di ucap)</option>
			<option value="5">5.Dilan: Dia Adalah Dilanku tahun 1991</option>
			</select></td>
		</tr>

        <tr height="50px">
			<td colspan="2" align="right"><br><input type="reset" name="reset" value="RESET" >&nbsp;&nbsp;</td>
			<td><br><input type="submit" name="submit" value="KIRIM"></td>
		</tr>
        
		</table>
      </form>
	 
 </div>
</body>
</html>
