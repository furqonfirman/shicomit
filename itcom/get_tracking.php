<?php
include '../nyambung.php';

header('Content-Type: application/json');

if (isset($_GET['no_ticket'])) {
    $no_ticket = mysqli_real_escape_string($koneksi, $_GET['no_ticket']);

    $query = "
SELECT 
    t.no_ticket, t.judul, t.kategori, t.unit,
    0 AS id_track, t.id_ticket AS ticket_id, 
    t.deskripsi AS deskripsi_permintaan, 
    '' AS deskripsi_history,              
    t.created_at AS datetime,
    'Pending' AS status_from, 'Pending' AS status_to,
    t.created_by AS user,
    p.nama AS nama,
    '' AS nama_verifikator,
    '' AS nama_pic,
    t.lampiran AS foto_permintaan, 
    '' AS foto_perbaikan           
FROM itrsi_comit.tickets t
LEFT JOIN rssh_hcr.pegawai p ON t.created_by = p.PEGAWAI_ID
WHERE t.no_ticket = '$no_ticket'

UNION ALL

SELECT 
    t.no_ticket, t.judul, t.kategori, t.unit,
    tr.id AS id_track, tr.ticket_id, 
    '' AS deskripsi_permintaan,           
    tr.deskripsi AS deskripsi_history,   
    tr.datetime,
    tr.status_from, tr.status_to,
    tr.user,
    p.nama AS nama,
    pv.nama AS nama_verifikator,
    p_pic.nama AS nama_pic,
    '' AS foto_permintaan,
    (SELECT GROUP_CONCAT(file_name) 
     FROM itrsi_comit.ticket_attachments 
     WHERE id_ticket = t.id_ticket AND uploaded_by = tr.user) AS foto_perbaikan
FROM itrsi_comit.history tr
JOIN itrsi_comit.tickets t ON tr.ticket_id = t.id_ticket
JOIN rssh_hcr.pegawai p ON tr.user = p.PEGAWAI_ID
LEFT JOIN rssh_hcr.pegawai pv ON t.verifikator = pv.PEGAWAI_ID
LEFT JOIN rssh_hcr.pegawai p_pic ON t.pic = p_pic.PEGAWAI_ID 
WHERE t.no_ticket = '$no_ticket'

ORDER BY datetime ASC;";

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
