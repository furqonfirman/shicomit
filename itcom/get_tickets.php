<?php
include '../nyambung.php';
header('Content-Type: application/json');

$kategori = $_GET['kategori'];
$status = $_GET['status'];
$tgl_start = $_GET['tgl_start'];
$tgl_end = $_GET['tgl_end'];
$search = $_GET['search'];
// ---Paging ---
$limit = $_GET['limit'];
$page = $_GET['page'];
$offset = ($page - 1) * $limit;
// -----------------------

$where_clause = " WHERE 1=1";

if ($search != "") {
    $where_clause .= " AND (no_ticket LIKE '%$search%' 
                        OR judul LIKE '%$search%' 
                        OR deskripsi LIKE '%$search%' 
                        OR unit LIKE '%$search%' 
                        OR p.NAMA LIKE '%$search%' )";
}

if ($kategori != "") {
    $where_clause .= " AND kategori = '$kategori'";
}

if ($status == "ALL") {
    $date_column = "created_at"; 
} 
elseif ($status == "Resolved") {
    $where_clause .= " AND status = 'Resolved'";
    $date_column = "finish"; 
} 
elseif ($status != "") {
    $where_clause .= " AND status = '$status'";
    $date_column = "created_at";
} 
else {
    $where_clause .= " AND status NOT IN ('Resolved', 'Rejected')";
    $date_column = "created_at";
}

if ($tgl_start != "" && $tgl_end != "") {
    $where_clause .= " AND DATE($date_column) BETWEEN '$tgl_start' AND '$tgl_end'";
} elseif ($tgl_start != "") {
    $where_clause .= " AND DATE($date_column) >= '$tgl_start'";
} elseif ($tgl_end != "") {
    $where_clause .= " AND DATE($date_column) <= '$tgl_end'";
}

//total data
$sql_count = "SELECT COUNT(*) as total 
              FROM itrsi_comit.tickets t
              LEFT JOIN rssh_hcr.pegawai p ON t.created_by = p.PEGAWAI_ID" . $where_clause;
$q_count = mysqli_query($koneksi, $sql_count);
$row_count = mysqli_fetch_assoc($q_count);
$total_data = (int)$row_count['total'];
$total_pages = ceil($total_data / $limit);

//LIMIT dan OFFSET
$sql = "SELECT t.*, p.NAMA 
        FROM itrsi_comit.tickets t
        LEFT JOIN rssh_hcr.pegawai p ON t.created_by = p.PEGAWAI_ID" . $where_clause;
$sql .= " ORDER BY created_at DESC LIMIT $limit OFFSET $offset";

$qdata = mysqli_query($koneksi, $sql);

if (!$qdata) {
    echo json_encode(["error" => mysqli_error($koneksi)]);
    exit;
}

$data = [];
while ($row = mysqli_fetch_assoc($qdata)) {
    $data[] = $row;
}

echo json_encode([
    "data" => $data,
    "total_pages" => $total_pages,
    "current_page" => $page,
    "total_data" => $total_data
]);