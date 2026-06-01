<?php
session_start();
$username = $_POST["username"];
$password = $_POST["password"];

$koneksi = mysqli_connect("localhost","","","library")or die ("dont connect");
$query = mysqli_query ($koneksi, "SELECT*FROM admin where username ='$Username'");

if (mysqli_num_rows($query)===1) {
    $data = mysqli_("");
}

