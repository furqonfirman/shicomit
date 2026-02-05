<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
include '../nyambung.php';
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

$no_ticket  = $_POST['no_ticket'];
$judul      = $_POST['judul'];
$deskripsi  = $_POST['deskripsi'];
$kategori   = $_POST['kategori'];
$prioritas  = $_POST['prioritas'];
$status     = "Pending";
$unit       = $_POST['unit'];
$created_by = $_SESSION['id_user'];

$sql = "INSERT INTO itrsi_comit.tickets 
(no_ticket, judul, deskripsi, kategori, prioritas, status, unit, created_by)
VALUES 
('$no_ticket','$judul','$deskripsi','$kategori','$prioritas','$status','$unit','$created_by')";

if(mysqli_query($koneksi,$sql)){
    header("location:request.php?success=1");
}else{
    echo "Gagal menyimpan data";
}
