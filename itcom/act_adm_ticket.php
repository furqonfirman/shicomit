<?php
session_start();
include '../nyambung.php';
$pegawaiId = $_SESSION['pegawai_id'];
//UPDATE
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_ticket   = mysqli_real_escape_string($koneksi, $_POST['id_ticket']);
    $judul       = mysqli_real_escape_string($koneksi, $_POST['judul']);
    $deskripsi   = mysqli_real_escape_string($koneksi, $_POST['deskripsi']);
    $kategori    = mysqli_real_escape_string($koneksi, $_POST['kategori']);
    $prioritas   = mysqli_real_escape_string($koneksi, $_POST['prioritas']);
    $status      = mysqli_real_escape_string($koneksi, $_POST['status']);
    $verifikator = mysqli_real_escape_string($koneksi, $_POST['verifikator']);
    $pic         = mysqli_real_escape_string($koneksi, $_POST['pic']);
    $solusi      = mysqli_real_escape_string($koneksi, $_POST['solusi']);
    $finish      = mysqli_real_escape_string($koneksi, $_POST['finish']);
    $aktif       = mysqli_real_escape_string($koneksi, $_POST['aktif']);

    $sql_get_old = "SELECT status FROM itrsi_comit.tickets WHERE id_ticket = '$id_ticket'";
    $res_old     = mysqli_query($koneksi, $sql_get_old);
    $data_old    = mysqli_fetch_assoc($res_old);
    $status_from = $data_old['status'];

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

        $track_query = "INSERT INTO itrsi_comit.history (ticket_id, deskripsi, datetime, status_from, status_to, user) 
                        VALUES (
                            '$id_ticket', 
                            '$solusi', 
                            NOW(), 
                            '$status_from', 
                            '$status', 
                            '$pegawaiId'
                        )";

        mysqli_query($koneksi, $track_query);

        echo json_encode(['status' => 'success']);
    } else {
        echo json_encode(['status' => 'error', 'message' => mysqli_error($koneksi)]);
    }
}

// if ($_SERVER['REQUEST_METHOD'] == 'DELETE') {
//     $id_ticket = mysqli_real_escape_string($koneksi, $_GET['id_ticket']);

//     $query = "DELETE FROM itrsi_comit.tickets WHERE id_ticket = '$id_ticket'";

//     if (mysqli_query($koneksi, $query)) {
//         echo json_encode(['status' => 'success']);
//     } else {
//         echo json_encode(['status' => 'error', 'message' => mysqli_error($koneksi)]);
//     }
// }
if ($_SERVER['REQUEST_METHOD'] == 'DELETE') {
    if (!isset($_GET['id_ticket'])) {
        echo json_encode(['status' => 'error', 'message' => 'ID Ticket tidak ditemukan']);
        exit;
    }

    $id_ticket = mysqli_real_escape_string($koneksi, $_GET['id_ticket']);

    mysqli_begin_transaction($koneksi);

    try {
        $query_history = "DELETE FROM itrsi_comit.history WHERE ticket_id = '$id_ticket'";
        mysqli_query($koneksi, $query_history);

        $query_attachments = "DELETE FROM itrsi_comit.ticket_attachments WHERE id_ticket = '$id_ticket'";
        mysqli_query($koneksi, $query_attachments);

        $query_ticket = "DELETE FROM itrsi_comit.tickets WHERE id_ticket = '$id_ticket'";

        if (mysqli_query($koneksi, $query_ticket)) {
            mysqli_commit($koneksi);
            echo json_encode(['status' => 'success', 'message' => 'Ticket dan data terkait berhasil dihapus']);
        } else {
            throw new Exception(mysqli_error($koneksi));
        }
    } catch (Exception $e) {
        mysqli_rollback($koneksi);
        echo json_encode(['status' => 'error', 'message' => 'Gagal menghapus: ' . $e->getMessage()]);
    }
}
