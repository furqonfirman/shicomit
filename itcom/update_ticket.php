<?php
include '../nyambung.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Tangkap semua data sesuai dengan struktur AJAX success Anda
    $id_ticket   = mysqli_real_escape_string($koneksi, $_POST['id_ticket']);
    $judul       = mysqli_real_escape_string($koneksi, $_POST['judul']);
    $deskripsi   = mysqli_real_escape_string($koneksi, $_POST['deskripsi']);
    $kategori    = mysqli_real_escape_string($koneksi, $_POST['kategori']);
    $prioritas   = mysqli_real_escape_string($koneksi, $_POST['prioritas']);
    $status      = mysqli_real_escape_string($koneksi, $_POST['status']);
    
    // Data tambahan sesuai input modal
    $verifikator = mysqli_real_escape_string($koneksi, $_POST['verifikator']);
    $pic         = mysqli_real_escape_string($koneksi, $_POST['pic']);
    $solusi      = mysqli_real_escape_string($koneksi, $_POST['solusi']);
    $finish      = mysqli_real_escape_string($koneksi, $_POST['finish']);
    $aktif       = mysqli_real_escape_string($koneksi, $_POST['aktif']);

    // Query Update lengkap
    $query = "UPDATE itrsi_comit.tickets SET 
                judul = '$judul', 
                deskripsi = '$deskripsi', 
                kategori = '$kategori', 
                prioritas = '$prioritas', 
                status = '$status',
                verifikator = '$verifikator',
                pic = '$pic',
                solusi = '$solusi',
                finish = " . ($finish == "" ? "NULL" : "'$finish'") . ",
                aktif = '$aktif'
              WHERE id_ticket = '$id_ticket'";

    if (mysqli_query($koneksi, $query)) {
        echo json_encode(['status' => 'success']);
    } else {
        echo json_encode(['status' => 'error', 'message' => mysqli_error($koneksi)]);
    }
}
?>