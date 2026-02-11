<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);
if (session_status() == PHP_SESSION_NONE) session_start();
if (! isset($_SESSION['username'])) {
    header("location: ../index.php");
}

include '../nyambung.php';
//$act = $_POST['act'];

$act = isset($_POST['act']) ? $_POST['act'] : null;

// ===============================
// ADD REQUEST
// ===============================
if ($act == 'add') {
    header('Content-Type: application/json');

    try {
        // Ambil Data Form
        $no_ticket  = mysqli_real_escape_string($koneksi, $_POST['no_ticket']);
        $judul      = mysqli_real_escape_string($koneksi, $_POST['judul']);
        $unit       = mysqli_real_escape_string($koneksi, $_POST['unit']);
        $kategori   = mysqli_real_escape_string($koneksi, $_POST['kategori']);
        $prioritas  = mysqli_real_escape_string($koneksi, $_POST['prioritas']);
        $deskripsi  = mysqli_real_escape_string($koneksi, $_POST['deskripsi']);
        $status     = mysqli_real_escape_string($koneksi, $_POST['status']);
        $created_by = $_SESSION['id_user'];

        // Folder tujuan
        $upload_dir = "uploads/ticket/";
        if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);

        $uploaded_files = [];

        // Dimulai Transaksi Database
        mysqli_begin_transaction($koneksi);

        if (!empty($_FILES['lampiran']['name'][0])) {
            foreach ($_FILES['lampiran']['name'] as $key => $name) {
                $tmp_name = $_FILES['lampiran']['tmp_name'][$key];
                $size     = $_FILES['lampiran']['size'][$key];
                $ext      = strtolower(pathinfo($name, PATHINFO_EXTENSION));
                
                // Gunakan nama asli sebelum ekstensi agar tetap bisa dikenali, tapi di-sanitize
                $safe_name = preg_replace("/[^a-zA-Z0-9]/", "_", pathinfo($name, PATHINFO_FILENAME));
                $new_name = 'ticket_' . uniqid() . '_' . $key . '.' . $ext;
                $target   = $upload_dir . $new_name;

                // Validasi Ekstensi (Keamanan Server Lapisan Kedua)
                $allowed = ['jpg', 'jpeg', 'png', 'pdf', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx'];
                if (!in_array($ext, $allowed)) {
                    throw new Exception("Format file $name tidak diizinkan.");
                }

                // Cek Ukuran (Limit 15MB)
                if ($size > 15 * 1024 * 1024) {
                    throw new Exception("File $name terlalu besar.");
                }

                // Langsung move_uploaded_file (karena kompresi sudah dilakukan di browser)
                if (move_uploaded_file($tmp_name, $target)) {
                    $uploaded_files[] = $new_name;
                } else {
                    throw new Exception("Gagal menyimpan file $name di server.");
                }
            }
        }

        // Gabungkan nama file
        $file_names_string = !empty($uploaded_files) ? implode(',', $uploaded_files) : NULL;

        // Insert ke Database
        $query = "INSERT INTO itrsi_comit.tickets 
                  (no_ticket, judul, unit, kategori, prioritas, deskripsi, status, lampiran, created_by, created_at)
                  VALUES 
                  ('$no_ticket','$judul','$unit','$kategori','$prioritas','$deskripsi','$status','$file_names_string','$created_by', NOW())";

        if (!mysqli_query($koneksi, $query)) {
            throw new Exception("Database Error: " . mysqli_error($koneksi));
        }

        // Commit (Simpan Permanen)
        mysqli_commit($koneksi);

        // Kirim Respon Sukses ke AJAX
        echo json_encode([
            'status' => 'success',
            'message' => 'Tiket berhasil dibuat.',
        ]);

    } catch (Exception $e) {
        // Rollback Database
        mysqli_rollback($koneksi);

        // Hapus file yang sempat terupload jika gagal
        foreach ($uploaded_files as $f) {
            if (file_exists($upload_dir . $f)) unlink($upload_dir . $f);
        }

        // Kirim Respon Gagal ke AJAX tanpa refresh halaman
        http_response_code(400); // Set status error agar masuk ke fungsi error: di AJAX
        echo json_encode([
            'status' => 'error',
            'message' => $e->getMessage()
        ]);
    }
    exit;
}

// ===============================
// UPDATE REQUEST
// ===============================
elseif ($act == 'update') {

    $id_ticket = $_POST['id_ticket'];
    $status    = $_POST['status'];
    $solusi    = $_POST['solusi'];
    $kategori   = $_POST['kategori'];
    $prioritas = $_POST['prioritas'];
    $deskripsi = $_POST['deskripsi'];


    $sql = "UPDATE itrsi_comit.tickets SET 
            status='$status',
            kategori='$kategori',
            solusi='$solusi',
            prioritas='$prioritas',
            deskripsi='$deskripsi',
            finish=NOW()
            WHERE id_ticket='$id_ticket'";

    mysqli_query($koneksi, $sql);
    echo $sql;
    header("Location: request_detail.php?id=$id_ticket&msg=update_success");
    exit;
}

// ===============================
// DELETE REQUEST
// ===============================
elseif ($act == 'delete') {

    $id_ticket = $_POST['id_ticket'];

    $sql = "DELETE FROM itrsi_comit.tickets WHERE id_ticket='$id_ticket'";

    mysqli_query($koneksi, $sql);
    header("Location: request_tes.php?msg=delete_success");
    exit;
}

// ===============================
// AKSES TIDAK VALID
// ===============================
else {
    die('Aksi tidak valid');
}
