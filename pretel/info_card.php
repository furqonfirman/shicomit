<?php 
error_reporting(E_ALL);
ini_set('display_errors', 1);
/*
 $id_user = $_SESSION['id_user'];
$idunit_pegawai = $_SESSION['unitId'];

//echo $idunit_pegawai;	
if ($idunit_pegawai=='13') {
    # code...
    $filter = "";
}
else {
    $filter = " WHERE created_by=$id_user";
}
     $query = mysqli_query($koneksi,"
        SELECT  
            SUM(status='Pending') AS pending,
            SUM(status='On Progress') AS onprogress,
            SUM(status='Resolved') AS resolved,
            SUM(status='Rejected') AS rejected 
        FROM itrsi_comit.tickets 
        $filter
        ORDER BY created_at DESC ");
       // echo $query;
    $data = mysqli_fetch_assoc($q);
  */ 
?>

<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$id_user = $_SESSION['id_user'];
$idunit_pegawai = $_SESSION['unitId'];

if (in_array($idunit_pegawai, ['13', '323'])) {
    $filter = "";
} else {
    $filter = "WHERE created_by = '$id_user'";
}

$query = mysqli_query($koneksi, "
    SELECT  
        SUM(status = 'Pending')     AS pending,
        SUM(status = 'On Progress') AS onprogress,
        SUM(status = 'Resolved')    AS resolved,
        SUM(status = 'Rejected')    AS rejected
    FROM itrsi_comit.tickets
    $filter
");

$data = mysqli_fetch_assoc($query);
?>


    <div class="row">
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-primary shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                    Permintaan belum</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800"><h4><?= $data['pending'] ?></h4></div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-calendar fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-primary shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                    Permintaan on progress</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800"><h4><?= $data['onprogress'] ?></h4></div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-calendar fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-primary shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                    Permintaan Selesai</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800"><h4><?= $data['resolved'] ?></h4></div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-calendar fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-primary shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                    Permintaan Ditolak</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800"><h4><?= $data['rejected'] ?></h4></div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-calendar fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
<?php

?>