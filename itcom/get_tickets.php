<?php
include '../nyambung.php';
header('Content-Type: application/json');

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
                        OR unit LIKE '%$search%' )";
}

if ($status == "ALL") {
} elseif ($status != "") {
    $where_clause .= " AND status = '$status'";
} else {
    $where_clause .= " AND status NOT IN ('Resolved', 'Rejected')";
}

if ($tgl_start != "" && $tgl_end != "") {
    $where_clause .= " AND DATE(created_at) BETWEEN '$tgl_start' AND '$tgl_end'";
} elseif ($tgl_start != "") {
    $where_clause .= " AND DATE(created_at) >= '$tgl_start'";
} elseif ($tgl_end != "") {
    $where_clause .= " AND DATE(created_at) <= '$tgl_end'";
}

//total data jumlah halaman
$sql_count = "SELECT COUNT(*) as total FROM itrsi_comit.tickets" . $where_clause;
$q_count = mysqli_query($koneksi, $sql_count);
$row_count = mysqli_fetch_assoc($q_count);
$total_data = (int)$row_count['total'];
$total_pages = ceil($total_data / $limit);

//LIMIT dan OFFSET
$sql = "SELECT * FROM itrsi_comit.tickets" . $where_clause;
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