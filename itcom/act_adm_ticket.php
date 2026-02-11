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
//     if (!isset($_GET['id_ticket'])) {
//         echo json_encode(['status' => 'error', 'message' => 'ID Ticket tidak ditemukan']);
//         exit;
//     }

//     $id_ticket = mysqli_real_escape_string($koneksi, $_GET['id_ticket']);

//     mysqli_begin_transaction($koneksi);

//     try {
//         $query_history = "DELETE FROM itrsi_comit.history WHERE ticket_id = '$id_ticket'";
//         mysqli_query($koneksi, $query_history);

//         $query_attachments = "DELETE FROM itrsi_comit.ticket_attachments WHERE id_ticket = '$id_ticket'";
//         mysqli_query($koneksi, $query_attachments);

//         $query_ticket = "DELETE FROM itrsi_comit.tickets WHERE id_ticket = '$id_ticket'";

//         if (mysqli_query($koneksi, $query_ticket)) {
//             mysqli_commit($koneksi);
//             echo json_encode(['status' => 'success', 'message' => 'Ticket dan data terkait berhasil dihapus']);
//         } else {
//             throw new Exception(mysqli_error($koneksi));
//         }
//     } catch (Exception $e) {
//         mysqli_rollback($koneksi);
//         echo json_encode(['status' => 'error', 'message' => 'Gagal menghapus: ' . $e->getMessage()]);
//     }
// }

//delete
if ($_SERVER['REQUEST_METHOD'] == 'DELETE') {
    if (!isset($_GET['id_ticket'])) {
        echo json_encode(['status' => 'error', 'message' => 'ID Ticket tidak ditemukan']);
        exit;
    }

    $id_ticket = mysqli_real_escape_string($koneksi, $_GET['id_ticket']);

    mysqli_begin_transaction($koneksi);

    try {

        // select ticket_attachments
        $sql_admin_files = "SELECT file_name FROM itrsi_comit.ticket_attachments WHERE id_ticket = '$id_ticket'";
        $res_admin_files = mysqli_query($koneksi, $sql_admin_files);
        $files_admin = [];
        while ($row = mysqli_fetch_assoc($res_admin_files)) {
            $files_admin[] = $row['file_name'];
        }

        // select ticket
        $sql_ticket_files = "SELECT lampiran FROM itrsi_comit.tickets WHERE id_ticket = '$id_ticket'";
        $res_ticket_files = mysqli_query($koneksi, $sql_ticket_files);
        $data_ticket = mysqli_fetch_assoc($res_ticket_files);
        
        $files_ticket = [];
        if (!empty($data_ticket['lampiran'])) {
            $files_ticket = explode(',', $data_ticket['lampiran']);
        }

        // --- delete db row ---

        $query_history = "DELETE FROM itrsi_comit.history WHERE ticket_id = '$id_ticket'";
        mysqli_query($koneksi, $query_history);

        $query_attachments = "DELETE FROM itrsi_comit.ticket_attachments WHERE id_ticket = '$id_ticket'";
        mysqli_query($koneksi, $query_attachments);

        $query_ticket = "DELETE FROM itrsi_comit.tickets WHERE id_ticket = '$id_ticket'";

        if (mysqli_query($koneksi, $query_ticket)) {
            
            // --- delete directory files ---

            // delete uploads/admin/
            foreach ($files_admin as $f_admin) {
                $path_admin = "../itcom/uploads/admin/" . trim($f_admin);
                if (file_exists($path_admin) && !empty($f_admin)) {
                    unlink($path_admin);
                }
            }

            // delete uploads/ticket/
            foreach ($files_ticket as $f_ticket) {
                $path_ticket = "../itcom/uploads/ticket/" . trim($f_ticket);
                if (file_exists($path_ticket) && !empty($f_ticket)) {
                    unlink($path_ticket);
                }
            }

            mysqli_commit($koneksi);
            echo json_encode(['status' => 'success', 'message' => 'Ticket, History, dan semua File berhasil dihapus']);
        } else {
            throw new Exception(mysqli_error($koneksi));
        }
    } catch (Exception $e) {
        mysqli_rollback($koneksi);
        echo json_encode(['status' => 'error', 'message' => 'Gagal menghapus: ' . $e->getMessage()]);
    }
}