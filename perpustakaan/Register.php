<?php
   include "koneksi.php";
   error_reporting(0);
   $username = $_POST[username];
   $pass = $_POST[password];
   $sql = "SELECT * FROM register WHERE username = '$username'";
   $query = $db->query($sql);
   if($query->num_rows != 0) {
     echo "<div align='center'>Username Sudah Terdaftar! </div>";
   } else {
     if(!$username || !$pass) {
       echo "<div align='center'>Masih ada data yang kosong! </div>";
     } else {
       $data = "INSERT INTO register (username,password,repassword,email) VALUES ('$_POST[username]','$_POST[password]','$_POST[repassword]','$_POST[email]')";
       $simpan = $db->query($data);
       if($simpan) {
         echo "<div align='center'>Pendaftaran Sukses, Silahkan <a href='login2.html'>Login</a></div>";
       } else {
         echo "<div align='center'>Proses Gagal!</div>";
       }
     }
   }
?>



<!doctypeHTML>
<head>
	<meta charset="UTF-8">

  <title>Perpustakaan Alternative|Register</title>

  <link rel='stylesheet' href='http://codepen.io/assets/libs/fullpage/jquery-ui.css'>

    <link rel="stylesheet" href="css/style.css" media="screen" type="text/css" />
	</head>
<body>
	<div class="login-card">
	<center>
        <table>
          <form method="post">
		  <p>
			<h2>Page Register<h2>
		  </p>
		  <p>
			<h3>Silakan Register Untuk Masuk Ke Dalam Perpustakaan</h3>
		  </p>
		 <tr>
			<td><a href="login.php">Index</a>
		</tr>
		<tr>
			<td>	<label>Username :	</label></td>
			<td>	<input type="text" name="username" required /></td>
		</tr>
		
		<tr>
			<td>	<label>Password :	</label></td>
			<td>		<input type="password" name="password" required /></td>
					
		</tr>
		
		<tr>
			<td>	<label>RePassword:	</label></td>
			<td>	<input type="password" name="repassword" required /></td>
		</tr>
		
		<tr>
			<td>	<label>Email:		</label></td>
			<td>	<input type="text" name="email"  /></td>
		</tr>
		
		<tr>
			<td>	<input type="submit" name="simpan" value="Submit"/></td>
		</tr>	
		 </div>
		<script src='http://codepen.io/assets/libs/fullpage/jquery_and_jqueryui.js'></script>
</center>
</table>
</body>