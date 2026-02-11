<?php
include '../nyambung.php';

header('Content-Type: application/json');

if (isset($_GET['no_ticket'])) {
    $no_ticket = mysqli_real_escape_string($koneksi, $_GET['no_ticket']);

    $query = "SELECT 
    t.no_ticket,
    t.judul,
    t.kategori,
    t.unit,
    tr.id AS id_track,
    tr.ticket_id,
    tr.deskripsi,
    tr.datetime,
    tr.status_from,
    tr.status_to,
    tr.user,
		p.nama
FROM itrsi_comit.history tr
JOIN itrsi_comit.tickets t ON tr.ticket_id = t.id_ticket
JOIN rssh_hcr.pegawai p ON tr.user = p.PEGAWAI_ID
WHERE t.no_ticket = '$no_ticket'
ORDER BY tr.datetime DESC;";

    $result = mysqli_query($koneksi, $query);
    $data_riwayat = [];

    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            if (empty($row['status_from'])) {
                $row['status_from'] = "-";
            }
            $data_riwayat[] = $row;
        }
        if (count($data_riwayat) > 0) {
            echo json_encode([
                'status' => 'success',
                'data' => $data_riwayat
            ]);
        } else {
            echo json_encode([
                'status' => 'error',
                'message' => 'Data riwayat tidak ditemukan'
            ]);
        }
    } else {
        echo json_encode([
            'status' => 'error',
            'message' => 'Kesalahan database: ' . mysqli_error($koneksi)
        ]);
    }
} else {
    echo json_encode([
        'status' => 'error',
        'message' => 'Parameter no_ticket tidak dikirim'
    ]);
}
