<?php
session_start();
include '../nyambung.php';

$pegawaiId = $_SESSION['pegawai_id'];
if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    $action = isset($_GET['action']) ? mysqli_real_escape_string($koneksi, $_GET['action']) : '';

    if ($action == 'get') {
        $id_ticket = mysqli_real_escape_string($koneksi, $_GET['id_ticket']);

        $query = "SELECT id_attachment, file_name FROM itrsi_comit.ticket_attachments 
                  WHERE id_ticket = '$id_ticket' 
                  ORDER BY uploaded_at DESC";

        $result = mysqli_query($koneksi, $query);
        $data = [];

        while ($row = mysqli_fetch_assoc($result)) {
            $data[] = $row;
        }
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }
}

$response = ['status' => 'error', 'message' => 'Invalid Request'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = isset($_POST['action']) ? mysqli_real_escape_string($koneksi, $_POST['action']) : '';

    // --- Add ---
    if ($action == 'add') {
        $id_ticket = mysqli_real_escape_string($koneksi, $_POST['id_ticket']);

        if (!empty($_FILES['file_gambar']['name'][0])) {
            $files = $_FILES['file_gambar'];
            $uploaded_physical_files = []; 
            $is_all_success = true;
            $error_message = "";

            mysqli_begin_transaction($koneksi);

            foreach ($files['name'] as $key => $name) {
                if ($files['error'][$key] !== 0) {
                    $is_all_success = false;
                    $error_message = "File '$name' ditolak server (Error: " . $files['error'][$key] . "). Cek limit upload server.";
                    break;
                }

                $tmp_name = $files['tmp_name'][$key];
                $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));

                $nama_file_baru = "TICKET_" . $id_ticket . "_" . uniqid() . "." . $ext;
                $folder_path = "../itcom/uploads/admin/";
                $full_path = $folder_path . $nama_file_baru;

                if (move_uploaded_file($tmp_name, $full_path)) {
                    $uploaded_physical_files[] = $full_path; 

                    $type = mysqli_real_escape_string($koneksi, $files['type'][$key]);
                    $safe_path = mysqli_real_escape_string($koneksi, $full_path);

                    $query = "INSERT INTO itrsi_comit.ticket_attachments 
                              (id_ticket, file_name, file_path, file_type, uploaded_by, uploaded_at) 
                              VALUES 
                              ('$id_ticket', '$nama_file_baru', '$safe_path', '$type', '$pegawaiId', NOW())";

                    if (!mysqli_query($koneksi, $query)) {
                        $is_all_success = false;
                        $error_message = "Gagal simpan database untuk file '$name'. Detail: " . mysqli_error($koneksi);
                        break;
                    }
                } else {
                    $is_all_success = false;
                    $error_message = "Gagal memindahkan file '$name' ke folder tujuan.";
                    break;
                }
            }

            if ($is_all_success) {
                mysqli_commit($koneksi);
                $response = [
                    'status' => 'success',
                    'message' => count($files['name']) . " file berhasil disimpan."
                ];
            } else {
                mysqli_rollback($koneksi); 

                foreach ($uploaded_physical_files as $f_path) {
                    if (file_exists($f_path)) {
                        unlink($f_path);
                    }
                }

                $response = [
                    'status' => 'error',
                    'message' => 'Upload dibatalkan!',
                    'details' => $error_message
                ];
            }
        } else {
            $response = ['status' => 'error', 'message' => 'Tidak ada file yang dipilih.'];
        }
    } else if ($action == 'delete') {
        $id_attachment = mysqli_real_escape_string($koneksi, $_POST['id']);
        $sql_file = "SELECT file_name FROM itrsi_comit.ticket_attachments WHERE id_attachment = '$id_attachment'";
        $res_file = mysqli_query($koneksi, $sql_file);
        $data_file = mysqli_fetch_assoc($res_file);

        if ($data_file) {
            $full_path = "../itcom/uploads/admin/" . $data_file['file_name'];
            if (mysqli_query($koneksi, "DELETE FROM itrsi_comit.ticket_attachments WHERE id_attachment = '$id_attachment'")) {
                if (file_exists($full_path)) unlink($full_path);
                $response = ['status' => 'success', 'message' => 'Berhasil menghapus file'];
            }
        }
    }
}

header('Content-Type: application/json');
echo json_encode($response);
