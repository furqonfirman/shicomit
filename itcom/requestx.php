<?php 
session_start();
if( ! isset($_SESSION['username'])){ // Jika tidak ada session username berarti dia belum login
    header("location: ../index.php"); // Kita Redirect ke halaman index.php karena belum login
  }
$title  ="Request";
include '../nyambung.php';
?>
<!DOCTYPE html>
<html lang="en">
<?php include '../pretel/head.php'; ?>
<body id="page-top">
<div id="wrapper"><!-- Page Wrapper -->
<?php include '../pretel/sidebar.php'; ?>
<div id="content-wrapper" class="d-flex flex-column"> <!-- Content Wrapper -->
<div id="content"> <!-- Main Content -->
<?php include '../pretel/topbar.php'; ?>
<div class="container-fluid"><!-- Begin Page Content -->
<!-- Judul Halaman -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800"><?= $title ?></h1>
    <h6 class="m-0 font-weight-bold text-danger">Manage and track technical issues</h6>
</div>
<div class="row">  <!-- ISINE -->
<div class="col">    
    <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="index.php">Dashboard</a>
                    </li>
                    <li class="breadcrumb-item active">Tambah Komplain</li>
                </ol>
<?php

// generate nomor tiket
$no_ticket = "TCK-" . date("Ymd") . "-" . rand(1000,9999);
?>

<div class="card shadow  mb-3">
<div class="card-header font-weight-bold bg-primary text-white">
 <i class="fas fa-plus-circle"></i> Buat Tiket Request Baru
</div>

<div class="card-body">
<form method="POST" action="add_ticket_process.php">

    <div class="form-group row">
        <label class="col-sm-2 col-form-label font-weight-bold">No Tiket</label>
        <input type="text" class="form-control col-sm-10" name="no_ticket" value="<?= $no_ticket ?>" readonly>
    </div>

    <div class="form-group row">
        <label class="col-sm-2 col-form-label font-weight-bold">Judul</label>
        <input type="text" class="form-control col-sm-10" name="judul" placeholder="Contoh: Gagal bridging BPJS atau Printer Macet" required>
    </div>

    <div class="form-group row">
        <label class="col-sm-2 col-form-label font-weight-bold">Deskripsi Masalah</label>
        <textarea class="form-control col-sm-10" name="deskripsi" rows="4" required></textarea>
    </div>

    <div class="form-group row">
        <label class="col-sm-2 col-form-label font-weight-bold">Kategori</label>
        <select name="kategori" class="form-control col-sm-10" required>
            <option value="">-- Pilih Kategori --</option>
            <option>1. Hardware</option>
            <option>2. Software</option>
            <option>3. Jaringan</option>
            <option>4. Koreksi data</option>
            <option>5. Update aplikasi</option>
            <option>6. Pengajuan aplikasi baru</option>
            <option>7. Mapping data</option>
            <option>Lainnya</option>
        </select>
    </div>

    <div class="form-group row">
        <label class="col-sm-2 col-form-label font-weight-bold">Prioritas</label>
        <div class="col-sm-10">
            <div class="custom-control custom-radio custom-control-inline text-danger">
                <input type="radio" id="p1" name="prioritas" value="High" class="custom-control-input required" >
                <label class="custom-control-label" for="p1 font-weight-bold text-danger">High (Cito)</label>
            </div>
            <div class="custom-control custom-radio custom-control-inline text-warning">
                <input type="radio" id="p2" name="prioritas" value="Medium" class="custom-control-input">
                <label class="custom-control-label" for="p2">Medium</label>
            </div>
            <div class="custom-control custom-radio custom-control-inline text-success">
                <input type="radio" id="p3" name="prioritas" value="Low" class="custom-control-input">
                <label class="custom-control-label" for="p3">Low</label>
            </div>
        </div>
    </div>
    <div class="form-group row">
        <label class="col-sm-2 col-form-label font-weight-bold">Status</label>
        <select name="status" class="form-control col-sm-10" readonly>
            <option>Pending</option>
        </select>
    </div>

    <button type="submit" class="btn btn-primary">
        <i class="fas fa-paper-plane"></i> Kirim Request
    </button>

</form>
</div>
</div>



</div>
</div><!-- NUTUP-->
</div><!-- /.container-fluid end content-->
</div> <!-- End of Main Content -->
<?php include '../pretel/footer.php'; ?><!-- Footer -->

</div> <!-- End of Content Wrapper -->
</div> <!-- End of Page Wrapper -->
<!-- Scroll to Top Button dan Logout Modal-->
<?php include '../pretel/ndisor.php'; ?>
</body>
</html>

