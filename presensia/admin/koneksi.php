<?php
$host="localhost";
$user="smansab2_presensi";
$password="Suks3sb3rs4m4";
$db="smansab2_presensi";

$kon = mysqli_connect($host,$user,$password,$db);
if (!$kon){
	  die("Koneksi gagal:".mysqli_connect_error());
}
?>