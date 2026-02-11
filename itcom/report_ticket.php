<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("location: ../index.php");
}
$title = "Report Request IT";
include '../nyambung.php';

// default tanggal
$tgl_end_default   = date('Y-m-d');                 // hari ini
$tgl_start_default = date('Y-m-d', strtotime('-1 month')); // 1 bulan ke belakang

?>
<!DOCTYPE html>
<html lang="en">
<?php include '../pretel/head.php'; ?>

<body id="page-top">
<div id="wrapper">
<?php include '../pretel/sidebar.php'; ?>

<div id="content-wrapper" class="d-flex flex-column">
<div id="content">
<?php include '../pretel/topbar.php'; ?>

<div class="container-fluid">

<!-- JUDUL -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-primary"><?= $title ?></h1>
    <span class="text-muted">Laporan permintaan IT</span>
</div>

<!-- SUMMARY -->
<?php
$q = mysqli_query($koneksi,"
SELECT 
 SUM(status='Pending') pending,
 SUM(status='On Progress') progress,
 SUM(status='Resolved') resolved,
 SUM(status='Rejected') rejected
FROM itrsi_comit.tickets
WHERE created_by = '$id_user'
");
$s = mysqli_fetch_assoc($q);
?>
<div class="row">
<?php
$cards = [
 ['Pending',$s['pending'],'dark'],
 ['On Progress',$s['progress'],'warning'],
 ['Resolved',$s['resolved'],'success'],
 ['Rejected',$s['rejected'],'danger'],
];
foreach($cards as $c):
?>
<div class="col-xl-3 col-md-6 mb-4">
<div class="card border-left-<?= $c[2] ?> shadow h-100 py-2">
<div class="card-body">
<div class="text-xs font-weight-bold text-uppercase mb-1"><?= $c[0] ?></div>
<div class="h5 font-weight-bold"><?= $c[1] ?></div>
</div>
</div>
</div>
<?php endforeach ?>
</div>

<!-- FILTER -->
<div class="card mb-3">
<div class="card-header">
<b><i class="fas fa-filter"></i> Filter Report</b>
</div>
<div class="card-body">
<div class="row align-items-end">
<div class="col-md-3">
<label>Status</label>
<select id="status" class="form-control">
<option value="">ALL</option>
<option>Pending</option>
<option>On Progress</option>
<option>Resolved</option>
<option>Rejected</option>
</select>
</div>
<div class="col-md-3">
<label>Tgl Mulai</label>
<input type="date" id="tgl_start" class="form-control"  value="<?= $tgl_start_default ?>">
</div>
<div class="col-md-3">
<label>Tgl Akhir</label>
<input type="date" id="tgl_end" class="form-control"  value="<?= $tgl_end_default ?>">
</div>
<div class="col-md-3">
<button id="btnFilter" class="btn btn-primary">Tampilkan</button>
</div>
</div>
</div>
</div>

<!-- TABLE -->
<div class="card">
<div class="table-responsive">
<table class="table table-bordered table-hover">
<thead class="thead-dark">
<tr class="text-center">
<th>No</th>
<th>No Tiket</th>
<th>Judul</th>
<th>Kategori</th>
<th>Prioritas</th>
<th>Status</th>
<th>Lokasi</th>
<th>Tanggal</th>
</tr>
</thead>
<tbody id="load-data"></tbody>
</table>
</div>

<div class="card-body d-flex justify-content-between">
<div id="info" class="small text-muted"></div>
<ul class="pagination pagination-sm" id="pagination"></ul>
</div>
</div>

</div><!-- container -->
</div>
<?php include '../pretel/footer.php'; ?>
</div>
</div>

<?php include '../pretel/ndisor.php'; ?>

<script>
$(function(){
loadData(1);

$('#btnFilter').click(()=>loadData(1));

function loadData(page){
$.ajax({
url:'load_data.php',
data:{
page:page,
status:$('#status').val(),
tgl_start:$('#tgl_start').val(),
tgl_end:$('#tgl_end').val()
},
dataType:'json',
success:function(res){
let html='';
$.each(res.data,function(i,v){
html+=`
<tr>
<td>${res.start+i+1}</td>
<td><b>${v.no_ticket}</b></td>
<td>${v.judul}</td>
<td>${v.kategori}</td>
<td><span class="badge badge-info">${v.prioritas}</span></td>
<td>${v.status}</td>
<td>${v.unit}</td>
<td>${v.created_at}</td>
</tr>`;
});
$('#load-data').html(html);
$('#pagination').html(res.pagination);
$('#info').html(res.info);
}
});
}

$(document).on('click','.page-link',function(e){
e.preventDefault();
loadData($(this).data('page'));
});
});
</script>
</body>
</html>
