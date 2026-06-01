<?php
session_start();

session_unset();

echo "<script>alert('Logout Berhasil! Silakan login kembali'); window.location ='login.php';</script>";


?>