<?php 
//$koneksi = mysqli_connect("192.168.10.182","ce-es","2hxce-es","itrsi_ce-es");
$koneksi = mysqli_connect("111.16.211.168","toor","toor123","rssh_billing");
//include 'https://rsishsda.online/nyambung1.php';

/*
$host = "rsishsda.online";
$username = "rsishsda_cakjoe";
$password = "@Duaitu2";
$database = "rsishsda_ce-es";

$koneksi = mysqli_connect($host, $username, $password, $database);
*/

// Check connection
if (mysqli_connect_errno()){
	echo "Koneksi database gagal : " . mysqli_connect_error();
}
$site 	= '/shicomit';
$username = $_SESSION['nama'];
$id_user = $_SESSION['id_user'];
?>
