<?php 
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
include 'nyambung.php';
 
function mysql41_hash($password) {
    return '*' . strtoupper(sha1(sha1($password, true)));
}


$user		= nl2br($_REQUEST['username']);
$password	= nl2br($_REQUEST['password']);
//$password 	= $_REQUEST['password'];
$pass = mysql41_hash($password);
echo $pass;

$query = "
SELECT *
FROM rssh_billing.b_ms_pegawai
WHERE username = '$user'
AND PWD = '$pass'
";
		
//$query = "select * from rssh_billing.pegawai where user = '$user' and password= '$password' ";

$login = mysqli_query($koneksi,$query);

$cek = mysqli_num_rows($login);
 if($cek > 0){
	$_SESSION['username'] = $user;
	$_SESSION['status'] = "login";
	while ($rw = mysqli_fetch_array($login)) 
	{
		$_SESSION['user_id']		= $rw['id'];
		$_SESSION['username']		= $rw['username'];
		$_SESSION['id_user'] 		= $rw['id'];
		$_SESSION['userid'] 		= $rw['username'];
	//	$_SESSION['idPegPhoto']		= $username;
		$_SESSION['pegawai_id'] 	= $rw['id'];   
		$_SESSION['nama']			= $rw['nama'];
	//	$_SESSION['nama_lengkapnya']= $rw['user_nama'];
	//	$_SESSION['Snama']			= $rw['NAMA'];
		$id = $_SESSION['user_id'];
		$_SESSION["time"] = date("F j, Y, H:i:s");
		$_SESSION['pegawai_nik'] 	= $rw['ktp'];
		//session dr billing
		$_SESSION['userId']			= $rw['id'];
		$_SESSION['sesi_userId']	= $rw['id'];
		$_SESSION['userName']		= $rw['username'];
		$_SESSION['unitId']			= $rw['idunit_pegawai'];
		$_SESSION['sesi_kelasId']		= $rw['idkelas_pegawai'];
		/*$_SESSION['spesialis']		= $rw['spesialisasi_id'];
		$_SESSION['user_id_inacbg']	= $rw['user_id_inacbg'];*/
		$_SESSION['spesialis']		= "";
		$_SESSION['user_id_inacbg']	= "";

		$_SESSION['nogaji'] = $rw['nogaji'];
	}

	echo $query;
	echo "bener";
	header("location:index.php");
}else{
	echo $query;
	echo "salah";
	header("location:login.php");	
	
}
 
?>