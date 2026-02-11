<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
if (session_status() == PHP_SESSION_NONE) session_start();
if( ! isset($_SESSION['username'])){ // Jika tidak ada session username berarti dia belum login
    header("location: ../index.php"); // Kita Redirect ke halaman index.php karena belum login
  }

include '../nyambung.php';
//$act = $_POST['act'];

$act = isset($_POST['act']) ? $_POST['act'] : null;

// ===============================
// ADD REQUEST
// ===============================
/*
if ($act == 'add') {

    $no_ticket  = $_POST['no_ticket'];
    $judul      = $_POST['judul'];
    $deskripsi  = $_POST['deskripsi'];
    $kategori   = $_POST['kategori'];
    $prioritas  = $_POST['prioritas'];
    $status     = 'Pending';
    $unit       = $_SESSION['unit'];
    $created_by = $_SESSION['id_user'];

    $sql = "INSERT INTO itrsi_comit.tickets 
        (no_ticket, judul, deskripsi, kategori, prioritas, status, unit, created_by)
        VALUES
        ('$no_ticket','$judul','$deskripsi','$kategori','$prioritas','$status','$unit','$created_by')";

    mysqli_query($koneksi, $sql);
    //header("Location: request_detail.php?msg=add_success");
    exit;
}
*/
if ($_POST['act'] == 'add') {

    $no_ticket  = $_POST['no_ticket'];
    $judul      = $_POST['judul'];
    $unit       = $_POST['unit'];
    $kategori   = $_POST['kategori'];
    $prioritas  = $_POST['prioritas'];
    $deskripsi  = $_POST['deskripsi'];
    $status     = $_POST['status'];
    $created_by = $_SESSION['id_user'];

    // =============================
    // UPLOAD FILE
    // =============================
    $lampiran = NULL;

    if (!empty($_FILES['lampiran']['name'])) {

        $ext_allowed = ['jpg','jpeg','png'];
        $file_name   = $_FILES['lampiran']['name'];
        $file_tmp    = $_FILES['lampiran']['tmp_name'];
        $file_size   = $_FILES['lampiran']['size'];
        $ext         = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

        if (!in_array($ext, $ext_allowed)) {
            die("Format file tidak diizinkan");
        }

        if ($file_size > 2 * 1024 * 1024) {
            die("Ukuran file maksimal 2MB");
        }

        $lampiran = uniqid('ticket_') . '.' . $ext;
        move_uploaded_file($file_tmp, "uploads/ticket/".$lampiran);
    }

    // =============================
    // INSERT DATABASE
    // =============================
    mysqli_query($koneksi, "
        INSERT INTO itrsi_comit.tickets 
        (no_ticket, judul, unit, kategori, prioritas, deskripsi, status, lampiran, created_by, created_at)
        VALUES
        ('$no_ticket','$judul','$unit','$kategori','$prioritas','$deskripsi','$status','$lampiran','$created_by',NOW())
    ");

    header("Location: request.php?msg=success");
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
    header("Location: request.php?msg=delete_success");
    exit;
}

// ===============================
// AKSES TIDAK VALID
// ===============================
else {
    die('Aksi tidak valid');
}

