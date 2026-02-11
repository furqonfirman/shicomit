
<!-- Sidebar -->
<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark text-white accordion" id="accordionSidebar">

    <!-- Sidebar - Brand -->
    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="<?php echo $site; ?>/index.php">
        <div class="sidebar-brand-icon rotate-n-15">
            <i class="fas fa-stethoscope"></i>
        </div>
        <div class="sidebar-brand-text mx-3">ShiComIT<sup>ver.1.02</sup></div>
    </a>

    <!-- Divider -->
    <hr class="sidebar-divider my-0">

    <!-- Nav Item - Dashboard -->
    <li class="nav-item active">
        <a class="nav-link" href="<?php echo $site; ?>/index.php">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Dashboard</span></a>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider">


    <!-- Heading -->
    <div class="sidebar-heading">
        IT Comunication
    </div>

    <li class="nav-item">
    <a class="nav-link" href="<?php echo $site; ?>/itcom/request.php">
        <i class="fas fa-fw fa-book"></i>
        <span>Add Request</span></a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="<?php echo $site; ?>/itcom/report_ticket.php">
            <i class="fas fa-fw fa-info"></i>
            <span>Report</span></a>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider d-none d-md-block">
<?php 
$idunit_pegawai = $_SESSION['unitId'];
//echo $idunit_pegawai;	
if (in_array($idunit_pegawai, ['13', '323'])) {
    # code...
?>
    <!-- Heading -->
    <div class="sidebar-heading">
        Admin IT
    </div>
    <li class="nav-item">
    <a class="nav-link" href="<?php echo $site; ?>/itcom/request_data.php">
        <i class="fas fa-fw fa-book"></i>
        <span>Request List</span></a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="<?php echo $site; ?>/itcom/tracking.php">
            <i class="fas fa-fw fa-info"></i>
            <span>Tracking</span></a>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider">
  <!-- Heading -->
    <div class="sidebar-heading">
        Setting
    </div>
    <li class="nav-item">
    <a class="nav-link" href="<?php echo $site; ?>/itcom/request2.php">
        <i class="fas fa-fw fa-book"></i>
        <span>Set-Up</span></a>
    </li>


    <!-- Divider -->
    <hr class="sidebar-divider">
<?php 
} else {
    # code...
}
?>

    <!-- Sidebar Toggler (Sidebar) -->
    <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>



</ul>
<!-- End of Sidebar -->