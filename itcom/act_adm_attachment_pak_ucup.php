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

// --- Add ---
$response = ['status' => 'error', 'message' => 'Invalid Request'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = isset($_POST['action']) ? mysqli_real_escape_string($koneksi, $_POST['action']) : '';

    if ($action == 'add') {
        $id_ticket = mysqli_real_escape_string($koneksi, $_POST['id_ticket']);
        if (!empty($_FILES['file_gambar']['name'][0])) {
            $files = $_FILES['file_gambar'];
            $success_count = 0;
            $errors = [];

            foreach ($files['name'] as $key => $name) {
                if ($files['error'][$key] == 0) {
                    $tmp_name = $files['tmp_name'][$key];
                    $ext = pathinfo($name, PATHINFO_EXTENSION);
                    $nama_file_baru = "IMG_" . $id_ticket . "_" . uniqid() . "." . $ext;
                    $folder_path = "../itcom/uploads/admin/";
                    $full_path = $folder_path . $nama_file_baru;

                    if (move_uploaded_file($tmp_name, $full_path)) {
                        $type = $files['type'][$key];
                        $query = "INSERT INTO itrsi_comit.ticket_attachments 
                                  (id_ticket, file_name, file_path, file_type, uploaded_by, uploaded_at) 
                                  VALUES 
                                  ('$id_ticket', '$nama_file_baru', '$full_path', '$type', '$pegawaiId', NOW())";

                        if (mysqli_query($koneksi, $query)) $success_count++;
                        else $errors[] = "Gagal DB: $name";
                    }
                }
            }
            $response = $success_count > 0 ? 
                ['status' => 'success', 'message' => "$success_count gambar diupload."] : 
                ['status' => 'error', 'message' => 'Gagal upload.', 'details' => $errors];
        }
    } 
    else if ($action == 'delete') {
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