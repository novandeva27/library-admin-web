<?php
   
   if(isset($_GET['delete-akun'])) {
      $id_akun	=	$_GET['delete-akun'];
      mysqli_query($koneksi, "DELETE FROM akun WHERE id = '$id_akun'");
      header("location: input_buku.php");
   }

?>
