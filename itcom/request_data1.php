<?php
session_start();
if (! isset($_SESSION['username'])) {
    header("location: ../index.php");
}
$title  = "Request IT";
include '../nyambung.php';
?>
<!DOCTYPE html>
<html lang="en">
<?php include '../pretel/head.php'; ?>
<style>
    #pagination-list {
        display: flex;
        justify-content: flex-end;
        flex-wrap: nowrap;
    }

    .page-link {
        padding: 0.5rem 0.75rem;
        font-size: 0.85rem;
    }

    td div {
        max-width: 300px;
        white-space: normal;
    }
</style>

<body id="page-top">
    <div id="wrapper"><!-- Page Wrapper -->
        <?php include '../pretel/sidebar.php'; ?>
        <div id="content-wrapper" class="d-flex flex-column"> <!-- Content Wrapper -->
            <div id="content"> <!-- Main Content -->
                <?php include '../pretel/topbar.php'; ?>
                <div class="container-fluid"><!-- Begin Page Content -->
                    <!-- Judul Halaman -->
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h3 mb-0 text-primary"><?= $title ?></h1>
                        <h6 class="m-0 font-weight-bold text-danger">Manage and track technical issues</h6>
                    </div>
                    <div class="row">
                        <?php
                        $sql_summary = "SELECT 
                                        COUNT(*) AS total,
                                        SUM(CASE WHEN status = 'Pending' THEN 1 ELSE 0 END) AS jml_pending,
                                        SUM(CASE WHEN status = 'On Progress' THEN 1 ELSE 0 END) AS jml_progress,
                                        SUM(CASE WHEN status = 'Resolved' THEN 1 ELSE 0 END) AS jml_resolved,
                                        SUM(CASE WHEN status = 'Rejected' THEN 1 ELSE 0 END) AS jml_rejected
                                    FROM itrsi_comit.tickets";

                        $res_summary = mysqli_query($koneksi, $sql_summary);
                        $summary = mysqli_fetch_assoc($res_summary);
                        ?>
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-primary shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                                Permintaan Pending</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $summary['jml_pending']; ?></div>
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
                                                Permintaan On Progress</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $summary['jml_progress']; ?></div>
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
                                                Permintaan Resolved</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $summary['jml_resolved']; ?></div>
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
                                                Permintaan Rejected</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $summary['jml_rejected']; ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-calendar fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row"> <!-- ISINE -->

                        <div class="container-fluid">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item">
                                    <a href="<?php echo $site; ?>/index.php">Dashboard</a>
                                </li>
                                <li class="breadcrumb-item active">Tambah Request</li>
                            </ol>
                            <div class="card mb-4">
                                <div class="card-header border-bottom-0">
                                    <h6 class="m-0 font-weight-bold text-primary">
                                        <i class="fas fa-filter mr-2"></i> Filter Data
                                    </h6>
                                </div>

                                <div class="card-body">
                                    <div class="row align-items-end">

                                        <div class="col-md-3">
                                            <div class="form-group mb-0">
                                                <label>Status</label>
                                                <select id="filterStatus" class="form-control">
                                                    <option value="">Default (Pending & Progress)</option>
                                                    <option value="ALL">ALL</option>
                                                    <option value="Pending">Pending</option>
                                                    <option value="On Progress">On Progress</option>
                                                    <option value="Resolved">Resolved</option>
                                                    <option value="Rejected">Rejected</option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-md-2">
                                            <div class="form-group mb-0">
                                                <label>Tgl Mulai</label>
                                                <input type="date" id="filterTglStart" class="form-control" value="<?php echo date('Y-m-01'); ?>">
                                            </div>
                                        </div>

                                        <div class="col-md-2">
                                            <div class="form-group mb-0">
                                                <label>Tgl Selesai</label>
                                                <input type="date" id="filterTglEnd" class="form-control" value="<?php echo date('Y-m-d'); ?>">
                                            </div>
                                        </div>

                                        <div class="col-md-5">
                                            <div class="btn-group">
                                                <button id="btnFilter" class="btn btn-primary">
                                                    Show
                                                </button>
                                                <button id="btnReset" class="btn btn-secondary">
                                                    <i class="fas fa-undo"></i> Reset
                                                </button>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <div class="form-group mb-0 d-flex align-items-center">
                                        <label class="small font-weight-bold mr-2 mb-0">Show</label>
                                        <select id="limit" class="form-control form-control-sm" style="width: auto;">
                                            <option value="10">10</option>
                                            <option value="25">25</option>
                                            <option value="50">50</option>
                                            <option value="100">100</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-6 d-flex justify-content-end align-items-center">
                                    <div class="input-group input-group-sm" style="width: 250px;">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text bg-primary text-white border-primary">
                                                <i class="fas fa-search"></i>
                                            </span>
                                        </div>
                                        <input type="text" id="filterSearch" class="form-control" placeholder="Cari data tiket...">
                                    </div>
                                </div>
                            </div>
                            <div class="card mb-3">
                                <div class="table-responsive">
                                    <table class="table table-bordered table-hover" id="tableTicket">
                                        <thead class="thead-dark">
                                            <tr class="text-center">
                                                <th>no</th>
                                                <th>Tiket</th>
                                                <th width="150">Judul Permintaan</th>
                                                <th width="190">Deskripsi</th>
                                                <th>Kategori</th>
                                                <th>Prioritas</th>
                                                <th>Unit</th>
                                                <th width="150">Tgl</th>
                                                <th>Status</th>
                                                <th>Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody id="load-data-ticket">
                                        </tbody>
                                    </table>
                                </div>

                                <div class="card-body">
                                    <div id="pagination-container" class="d-flex flex-column flex-sm-row justify-content-between align-items-center">
                                        <div id="table-info" class="mb-2 mb-sm-0 small text-muted">
                                        </div>
                                        <nav>
                                            <ul class="pagination pagination-sm mb-0" id="pagination-list">
                                            </ul>
                                        </nav>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div><!-- NUTUP-->
                </div><!-- /.container-fluid end content-->
            </div> <!-- End of Main Content -->
            <?php include '../pretel/footer.php'; ?><!-- Footer -->

        </div> <!-- End of Content Wrapper -->
    </div> <!-- End of Page Wrapper -->
    <!-- modal edit -->
    <div class="modal fade" id="modalEdit" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-header bg-info text-white">
                    <h5 class="modal-title">Edit Request Tiket</h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="formEditTicket">
                        <input type="hidden" name="id_ticket" id="edit_id">

                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>No. Tiket</label>
                                    <input type="text" class="form-control" id="edit_no_ticket" readonly>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Lokasi</label>
                                    <input type="text" name="unit" class="form-control" id="edit_unit" readonly>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Dibuat Oleh</label>
                                    <input type="text" class="form-control" id="edit_created_by_name" readonly>
                                    <input type="hidden" name="created_by" id="edit_created_by_id">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Tgl Dibuat</label>
                                    <input type="text" class="form-control" id="edit_created_at" readonly>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Judul</label>
                                    <input type="text" name="judul" class="form-control" id="edit_judul" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Kategori</label>
                                    <select name="kategori" class="form-control" id="edit_kategori">
                                        <option value="Hardware">Hardware</option>
                                        <option value="Software">Software</option>
                                        <option value="Jaringan">Jaringan</option>
                                        <option value="Koreksi Data">Koreksi Data</option>
                                        <option value="Update Aplikasi">Update Aplikasi</option>
                                        <option value="Pengajuan Aplikasi Baru">Pengajuan Aplikasi Baru</option>
                                        <option value="Mapping Data">Mapping Data</option>
                                        <option value="Lainnya">Lainnya</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Deskripsi Masalah</label>
                            <textarea name="deskripsi" class="form-control" id="edit_deskripsi" rows="3"></textarea>
                        </div>

                        <hr>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Prioritas</label>
                                    <select name="prioritas" class="form-control" id="edit_prioritas">
                                        <option value="Low">Low</option>
                                        <option value="Medium">Medium</option>
                                        <option value="High">High</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Verifikator</label>
                                    <select name="verifikator" class="form-control custom-select" id="edit_verifikator">
                                        <option value="">-- Pilih Verifikator --</option>
                                        <?php
                                        $res_v = mysqli_query($koneksi, "SELECT PEGAWAI_ID, NAMA FROM rssh_hcr.pegawai WHERE idunit IN (13, 323) ORDER BY NAMA ASC");
                                        while ($v = mysqli_fetch_assoc($res_v)) {
                                            echo "<option value='" . $v['PEGAWAI_ID'] . "'>" . $v['NAMA'] . "</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>PIC (IT)</label>
                                    <select name="pic" class="form-control custom-select" id="edit_pic">
                                        <option value="">-- Pilih PIC --</option>
                                        <?php
                                        $res_p = mysqli_query($koneksi, "SELECT PEGAWAI_ID, NAMA FROM rssh_hcr.pegawai WHERE idunit IN (13, 323) ORDER BY NAMA ASC");
                                        while ($p = mysqli_fetch_assoc($res_p)) {
                                            echo "<option value='" . $p['PEGAWAI_ID'] . "'>" . $p['NAMA'] . "</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Solusi / Tindakan</label>
                            <textarea name="solusi" class="form-control" id="edit_solusi" rows="3"></textarea>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Status</label>
                                    <select name="status" class="form-control" id="edit_status">
                                        <option value="Pending">Pending</option>
                                        <option value="On Progress">On Progress</option>
                                        <option value="Resolved">Resolved</option>
                                        <option value="Rejected">Rejected</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Tgl Selesai</label>
                                    <input type="datetime-local" name="finish" class="form-control" id="edit_finish" step="1">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Aktif</label>
                                    <select name="aktif" class="form-control" id="edit_aktif">
                                        <option value="1">Aktif</option>
                                        <option value="0">Non-Aktif</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-info">UPDATE</button>
                </div>
                </form>
            </div>
        </div>
    </div>
    <!-- end modal edit -->
    <!-- modal show -->
    <div class="modal fade" id="modalShow" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title"><i class="fas fa-eye"></i> Detail Request Tiket</h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-3">
                            <label class="font-weight-bold">No. Tiket:</label>
                            <p id="show_no_ticket" class="form-control-static"></p>
                        </div>
                        <div class="col-md-3">
                            <label class="font-weight-bold">Lokasi:</label>
                            <p id="show_unit" class="form-control-static"></p>
                        </div>
                        <div class="col-md-3">
                            <label class="font-weight-bold">Dibuat Oleh:</label>
                            <p id="show_created_by" class="form-control-static"></p>
                        </div>
                        <div class="col-md-3">
                            <label class="font-weight-bold">Tgl Dibuat:</label>
                            <p id="show_created_at" class="form-control-static"></p>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-md-6">
                            <label class="font-weight-bold">Judul:</label>
                            <p id="show_judul"></p>
                        </div>
                        <div class="col-md-6">
                            <label class="font-weight-bold">Kategori:</label>
                            <p id="show_kategori"></p>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="font-weight-bold">Deskripsi Masalah:</label>
                        <div id="show_deskripsi" class="p-2 border bg-light" style="min-height: 50px; border-radius: 5px;"></div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-md-4">
                            <label class="font-weight-bold">Prioritas:</label>
                            <p><span id="show_prioritas" class="badge"></span></p>
                        </div>
                        <div class="col-md-4">
                            <label class="font-weight-bold">Verifikator:</label>
                            <p id="show_verifikator"></p>
                        </div>
                        <div class="col-md-4">
                            <label class="font-weight-bold">PIC (IT):</label>
                            <p id="show_pic"></p>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="font-weight-bold">Solusi / Tindakan:</label>
                        <div id="show_solusi" class="p-2 border bg-light" style="min-height: 50px; border-radius: 5px;"></div>
                    </div>
                    <div class="row">
                        <div class="col-md-4">
                            <label class="font-weight-bold">Status:</label>
                            <p><span id="show_status" class="badge"></span></p>
                        </div>
                        <div class="col-md-4">
                            <label class="font-weight-bold">Tgl Selesai:</label>
                            <p id="show_finish"></p>
                        </div>
                        <div class="col-md-4">
                            <label class="font-weight-bold">Aktif:</label>
                            <p id="show_aktif"></p>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-md-12">
                            <label class="font-weight-bold">Lampiran</label>
                            <div id="show_lampiran" class="text-center p-3 border" style="border-radius: 5px; background-color: #f8f9fc;">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>
    <!-- end show -->
    <!-- Scroll to Top Button dan Logout Modal-->
    <?php include '../pretel/ndisor.php'; ?>
    <script>
        $(document).ready(function() {
            let currentPage = 1;
            loadTicketData(1);

            $('#btnFilter').click(function() {
                loadTicketData(1);
            });

            $('#btnReset').click(function() {
                $('#filterStatus').val('');
                $('#filterTglStart').val('');
                $('#filterTglEnd').val('');
                $('#filterSearch').val('');
                loadTicketData(1);
            });
            $(document).on('click', '.page-link-nav', function(e) {
                e.preventDefault();
                let page = $(this).data('page');
                if (page) {
                    loadTicketData(page);
                }
            });

            // --- LOAD DATA TICKET ---
            function loadTicketData(page) {
                currentPage = page;
                let limit = parseInt($('#limit').val());
                let search = $('#filterSearch').val();
                $.ajax({
                    url: "get_tickets.php",
                    type: "GET",
                    data: {
                        page: page,
                        limit: limit,
                        search: search,
                        status: $('#filterStatus').val(),
                        tgl_start: $('#filterTglStart').val(),
                        tgl_end: $('#filterTglEnd').val()
                    },
                    dataType: "JSON",
                    beforeSend: function() {
                        $('#load-data-ticket').html('<tr><td colspan="9" class="text-center">Memuat data...</td></tr>');
                        $('#pagination-list').html('');
                    },
                    success: function(response) {
                        var html = '';
                        if (response.data && response.data.length > 0) {
                            let startNumber = (page - 1) * limit;
                            $.each(response.data, function(key, val) {

                                let p_class = "badge-secondary";
                                if (val.prioritas === 'High') p_class = "badge-danger";
                                else if (val.prioritas === 'Medium') p_class = "badge-warning";
                                else if (val.prioritas === 'Low') p_class = "badge-info";

                                let s_class = "badge-secondary";
                                if (val.status === 'On Progress') s_class = "badge-warning";
                                else if (val.status === 'Resolved') s_class = "badge-success";
                                else if (val.status === 'Pending') s_class = "badge-dark";
                                else if (val.status === 'Rejected') s_class = "badge-danger";

                                html += `<tr>
                                <td class="text-center">${startNumber + (key + 1)}</td> 
                                <td class="text-center"><strong>${val.no_ticket}</strong></td>
                                <td>${val.judul}</td>
                                <td><div style="max-height:60px; overflow-y:auto; font-size:0.85rem;">${val.deskripsi}</div></td>
                                <td>${val.kategori}</td>
                                <td class="text-center"><span class="badge ${p_class}">${val.prioritas}</span></td>
                                <td>${val.unit}</td>
                                <td class="text-center">${val.created_at}</td>
                                <td class="text-center"><span class="badge ${s_class}">${val.status}</span></td>
                                <td class="text-center">
                                    <div class="btn-group">
                                        <button class="btn btn-primary btn-sm btn-show" data-id="${val.id_ticket}"><i class="fas fa-eye"></i></button>
                                        <button class="btn btn-info btn-sm btn-edit" data-id="${val.id_ticket}"><i class="fas fa-pencil-alt"></i></button>
                                        <button class="btn btn-danger btn-sm btn-delete" data-id="${val.id_ticket}" data-no="${val.no_ticket}"><i class="fas fa-trash"></i></button>
                                    </div>
                                </td>
                            </tr>`;
                            });

                            renderPagination(response.total_pages, page);
                            let startRecord = startNumber + 1;
                            let endRecord = Math.min(startNumber + limit, response.total_data);
                            $('#table-info').html(`Showing ${startRecord} to ${endRecord} of ${response.total_data} entries`);

                        } else {
                            html = '<tr><td colspan="10" class="text-center">Data tidak ditemukan.</td></tr>';
                            $('#table-info').html('');
                        }
                        $('#load-data-ticket').html(html);
                    },
                    error: function() {
                        $('#load-data-ticket').html('<tr><td colspan="9" class="text-center text-danger">Gagal.</td></tr>');
                    }
                });
            }

            function renderPagination(totalPages, currentPage) {
                let paginationHtml = '';

                if (totalPages <= 1) {
                    $('#pagination-list').html('');
                    return;
                }

                // Previous
                paginationHtml += `
                <li class="page-item ${currentPage === 1 ? 'disabled' : ''}">
                    <a class="page-link page-link-nav" href="#" data-page="${currentPage - 1}">Previous</a>
                </li>`;

                let adjacents = 2;

                if (totalPages < 7 + (adjacents * 2)) {
                    for (let i = 1; i <= totalPages; i++) {
                        paginationHtml += `<li class="page-item ${i === currentPage ? 'active' : ''}">
                            <a class="page-link page-link-nav" href="#" data-page="${i}">${i}</a>
                            </li>`;
                    }
                } else {

                    // FIRST
                    if (currentPage < 1 + (adjacents * 2)) {
                        for (let i = 1; i < 4 + (adjacents * 2); i++) {
                            paginationHtml += `<li class="page-item ${i === currentPage ? 'active' : ''}">
                                                <a class="page-link page-link-nav" href="#" data-page="${i}">${i}</a>
                                                </li>`;
                        }
                        paginationHtml += `<li class="page-item disabled"><span class="page-link">...</span></li>`;
                        paginationHtml += `<li class="page-item"><a class="page-link page-link-nav" href="#" data-page="${totalPages}">${totalPages}</a></li>`;
                    }

                    //MIDDLE
                    else if (totalPages - (adjacents * 2) > currentPage && currentPage > (adjacents * 2)) {
                        paginationHtml += `<li class="page-item"><a class="page-link page-link-nav" href="#" data-page="1">1</a></li>`;
                        paginationHtml += `<li class="page-item disabled"><span class="page-link">...</span></li>`;
                        for (let i = currentPage - adjacents; i <= currentPage + adjacents; i++) {
                            paginationHtml += `<li class="page-item ${i === currentPage ? 'active' : ''}">
                                <a class="page-link page-link-nav" href="#" data-page="${i}">${i}</a>
                            </li>`;
                        }
                        paginationHtml += `<li class="page-item disabled"><span class="page-link">...</span></li>`;
                        paginationHtml += `<li class="page-item"><a class="page-link page-link-nav" href="#" data-page="${totalPages}">${totalPages}</a></li>`;
                    }

                    // LAST
                    else {
                        paginationHtml += `<li class="page-item"><a class="page-link page-link-nav" href="#" data-page="1">1</a></li>`;
                        paginationHtml += `<li class="page-item disabled"><span class="page-link">...</span></li>`;
                        for (let i = totalPages - (2 + (adjacents * 2)); i <= totalPages; i++) {
                            paginationHtml += `<li class="page-item ${i === currentPage ? 'active' : ''}">
                                <a class="page-link page-link-nav" href="#" data-page="${i}">${i}</a>
                            </li>`;
                        }
                    }
                }

                // Next
                paginationHtml += `
                    <li class="page-item ${currentPage === totalPages ? 'disabled' : ''}">
                        <a class="page-link page-link-nav" href="#" data-page="${currentPage + 1}">Next</a>
                    </li>`;

                $('#pagination-list').html(paginationHtml);
            }

            $('#limit').change(function() {
                loadTicketData(1);
            });

            // ---EDIT ---
            $(document).on('click', '.btn-edit', function() {
                let id = $(this).data('id');

                $.ajax({
                    url: "get_ticket_byId.php",
                    type: "GET",
                    data: {
                        id: id
                    },
                    dataType: "JSON",
                    success: function(data) {
                        $('#edit_id').val(data.id_ticket);
                        $('#edit_no_ticket').val(data.no_ticket);
                        $('#edit_judul').val(data.judul);
                        $('#edit_deskripsi').val(data.deskripsi);
                        $('#edit_kategori').val(data.kategori);
                        $('#edit_prioritas').val(data.prioritas);
                        $('#edit_status').val(data.status);
                        $('#edit_unit').val(data.unit);
                        $('#edit_created_by_name').val(data.nama_pegawai);
                        $('#edit_created_by_id').val(data.created_by);
                        $('#edit_created_at').val(data.created_at);
                        $('#edit_verifikator').val(data.verifikator);
                        $('#edit_pic').val(data.pic);
                        $('#edit_solusi').val(data.solusi);
                        $('#edit_finish').val(data.finish);
                        $('#edit_aktif').val(data.aktif);
                        $('#modalEdit').modal('show');
                    },
                    error: function() {
                        alert("Gagal memuat data edit");
                    }
                });
            });

            // --- SUBMIT UPDATE ---
            $('#formEditTicket').on('submit', function(e) {
                e.preventDefault();
                let formData = $(this).serialize();
                formData += "&action=update";

                $.ajax({
                    url: "act_adm_ticket.php",
                    type: "POST",
                    data: $(this).serialize(),
                    dataType: "JSON",
                    success: function(response) {
                        if (response.status === 'success') {
                            $('#modalEdit').modal('hide');
                            loadTicketData(currentPage);
                            alert("Data berhasil diupdate");
                        } else {
                            alert("Gagal: " + response.message);
                        }
                    },
                    error: function() {
                        alert("Terjadi kesalahan saat menyimpan data");
                    }
                });
            });

            $(document).on('click', '.btn-delete', function() {
                let id = $(this).data('id');

                if (confirm("Delete ta?")) {
                    $.ajax({
                        url: "act_adm_ticket.php?id_ticket=" + id,
                        type: "DELETE",
                        dataType: "JSON",
                        success: function(response) {
                            if (response.status === 'success') {
                                loadTicketData(currentPage);
                                alert("Data berhasil dihapus");
                            } else {
                                alert("Gagal menghapus: " + response.message);
                            }
                        },
                        error: function() {
                            alert("Terjadi kesalahan sistem.");
                        }
                    });
                }
            });

            $(document).on('click', '.btn-show', function() {
                let id = $(this).data('id');

                $.ajax({
                    url: "get_ticket_byId.php",
                    type: "GET",
                    data: {
                        id: id
                    },
                    dataType: "JSON",
                    success: function(data) {
                        $('#show_no_ticket').text(data.no_ticket);
                        $('#show_unit').text(data.unit);
                        $('#show_created_by').text(data.nama_pegawai || '-');
                        $('#show_created_at').text(data.created_at);
                        $('#show_judul').text(data.judul);
                        $('#show_kategori').text(data.kategori);
                        $('#show_deskripsi').text(data.deskripsi);
                        $('#show_verifikator').text(data.nama_verifikator || '-');
                        $('#show_pic').text(data.nama_pic || '-');
                        $('#show_solusi').text(data.solusi || '-');
                        $('#show_finish').text(data.finish || '-');

                        let statusClass = 'badge-secondary';
                        if (data.status == 'Selesai') statusClass = 'badge-success';
                        if (data.status == 'On Progress') statusClass = 'badge-warning';
                        $('#show_status').text(data.status).attr('class', 'badge ' + statusClass);

                        let prioClass = 'badge-info';
                        if (data.prioritas == 'High') prioClass = 'badge-danger';
                        $('#show_prioritas').text(data.prioritas).attr('class', 'badge ' + prioClass);

                        $('#show_aktif').html(data.aktif == '1' ? '<span class="text-success">Aktif</span>' : '<span class="text-danger">Non-Aktif</span>');
                        if (data.lampiran && data.lampiran !== "") {
                            let pathFile = "../itcom/uploads/ticket/" + data.lampiran;
                            let ext = data.lampiran.split('.').pop().toLowerCase();

                            if (['jpg', 'jpeg', 'png', 'gif'].includes(ext)) {
                                $('#show_lampiran').html(
                                    '<a href="' + pathFile + '" target="_blank">' +
                                    '<img src="' + pathFile + '" class="img-fluid rounded shadow-sm" style="max-height: 300px;">' +
                                    '</a><br><small class="text-muted mt-2 d-block">Klik gambar untuk memperbesar</small>'
                                );
                            } else {
                                $('#show_lampiran').html('<a href="' + pathFile + '" class="btn btn-outline-primary" target="_blank"><i class="fas fa-download"></i> Unduh Lampiran (' + ext.toUpperCase() + ')</a>');
                            }
                        } else {
                            $('#show_lampiran').html('<span class="text-muted italic">Tidak ada lampiran foto</span>');
                        }
                        $('#modalShow').modal('show');
                    },
                    error: function() {
                        alert("Gagal memuat");
                    }
                });
            });
            let timeout = null;
            $('#filterSearch').on('keyup input', function() {
                clearTimeout(timeout);
                timeout = setTimeout(function() {
                    loadTicketData(1);
                }, 500);
            });
        });
    </script>
</body>

</html>