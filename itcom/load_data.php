<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

include '../nyambung.php';

$page   = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$status = isset($_GET['status']) ? $_GET['status'] : '';
$start  = isset($_GET['tgl_start']) ? $_GET['tgl_start'] : '';
$end    = isset($_GET['tgl_end']) ? $_GET['tgl_end'] : '';

$limit  = 10;
$offset = ($page - 1) * $limit;

$where = "WHERE created_by = '$id_user'";

if ($status != '') {
    $where .= " AND status = '$status'";
}

if ($start != '' && $end != '') {
    $where .= " AND DATE(created_at) BETWEEN '$start' AND '$end'";
}

$sql = "
SELECT 
    no_ticket,
    judul,
    kategori,
    prioritas,
    status,
    unit,
    created_at
FROM itrsi_comit.tickets
$where
ORDER BY created_at DESC
LIMIT $limit OFFSET $offset
";

$q = mysqli_query($koneksi, $sql);
if (!$q) {
    die(mysqli_error($koneksi));
}

$data = [];
while ($r = mysqli_fetch_assoc($q)) {
    $data[] = [
        'no_ticket'  => $r['no_ticket'],
        'judul'      => $r['judul'],
        'kategori'   => $r['kategori'],
        'prioritas'  => $r['prioritas'],
        'status'     => $r['status'],
        'unit'       => $r['unit'],
        'created_at' => date('d-m-Y', strtotime($r['created_at']))
    ];
}
/* ================= PAGINATION ================= */
$sql_total = "SELECT COUNT(*) as total FROM itrsi_comit.tickets $where";
$q_total = mysqli_query($koneksi, $sql_total);
$row_total = mysqli_fetch_assoc($q_total);
$total = $row_total['total'];

$pages = ceil($total / $limit);
$pagination = '';

for ($i = 1; $i <= $pages; $i++) {
    $active = $i == $page ? 'active' : '';
    $pagination .= "
    <li class='page-item $active'>
        <a href='#' class='page-link' data-page='$i'>$i</a>
    </li>";
}

echo json_encode([
    'data'       => $data,
    'pagination' => $pagination,
    'info'       => "Showing ".($offset+1)." to ".($offset+count($data))." of $total entries",
    'start'      => $offset
]);