<?php 
session_start();
if( ! isset($_SESSION['username'])){ // Jika tidak ada session username berarti dia belum login
    header("location: ../index.php"); // Kita Redirect ke halaman index.php karena belum login
  }
$title  ="Kosong";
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
</div>
<div class="row">  <!-- ISINE -->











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

