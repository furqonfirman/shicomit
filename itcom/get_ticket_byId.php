<?php
include '../nyambung.php';

if(isset($_GET['id'])) {
    $id = mysqli_real_escape_string($koneksi, $_GET['id']);
    
    $sql = "SELECT 
                t.*, 
                p1.NAMA AS nama_pegawai,
                p2.NAMA AS nama_verifikator,
                p3.NAMA AS nama_pic
            FROM itrsi_comit.tickets t
            LEFT JOIN rssh_hcr.pegawai p1 ON t.created_by = p1.PEGAWAI_ID
            LEFT JOIN rssh_hcr.pegawai p2 ON t.verifikator = p2.PEGAWAI_ID
            LEFT JOIN rssh_hcr.pegawai p3 ON t.pic = p3.PEGAWAI_ID
            WHERE t.id_ticket = '$id'";
            
    $query = mysqli_query($koneksi, $sql);
    $data = mysqli_fetch_assoc($query);
    
    echo json_encode($data);
}
?>