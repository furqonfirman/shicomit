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

    .img-thumbnail-wrapper {
        width: 100%;
        height: 150px;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        background-color: #ffffff;
        border-radius: 4px;
        padding: 5px;
    }

    .img-custom-full {
        max-width: 100%;
        max-height: 100%;
        object-fit: contain;
        transition: transform 0.2s;
    }

    .img-custom-full:hover {
        transform: scale(1.05);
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
                                                    <option value="ALL">-- ALL --</option>
                                                    <option value="Pending">Pending</option>
                                                    <option value="On Progress">On Progress</option>
                                                    <option value="Resolved">Resolved</option>
                                                    <option value="Rejected">Rejected</option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-md-3">
                                            <div class="form-group mb-0">
                                                <label>Kategori</label>
                                                <select name="kategori" class="form-control" id="filterKategori">
                                                    <option value="">-- ALL --</option>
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

                                        <div class="col-md-3">
                                            <div class="form-group mb-0">
                                                <label>Tgl Mulai</label>
                                                <input type="date" id="filterTglStart" class="form-control" value="<?php echo date('Y-m-d', strtotime('-30 days')); ?>">
                                            </div>
                                        </div>

                                        <div class="col-md-3">
                                            <div class="form-group mb-0">
                                                <label>Tgl Selesai</label>
                                                <input type="date" id="filterTglEnd" class="form-control" value="<?php echo date('Y-m-d'); ?>">
                                            </div>
                                        </div>

                                        <div class="col-12 mt-2">
                                            <div class="d-flex">
                                                <button id="btnFilter" class="btn btn-primary px-4">
                                                    <i class="fas fa-search mr-1"></i> Show
                                                </button>
                                                <button id="btnReset" class="btn btn-secondary ml-2 px-4">
                                                    <i class="fas fa-undo mr-1"></i> Reset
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
                                    <div class="input-group input-group-sm" style="width: 450px;">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text bg-primary text-white border-primary">
                                                <i class="fas fa-search"></i>
                                            </span>
                                        </div>
                                        <input type="text" id="filterSearch" class="form-control" placeholder="Search ticket by no Ticket, Title, Lokasi, Description, Created by">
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
                                                <th>Lokasi</th>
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

                        <div class="text-right">
                            <button type="submit" class="btn btn-info">UPDATE</button>
                        </div>
                    </form>

                    <div class="mt-4 p-3 border rounded bg-light">
                        <h6 class="font-weight-bold text-secondary"><i class="fas fa-camera mr-2"></i>Attachment</h6>
                        <form id="formUploadFile" enctype="multipart/form-data">
                            <input type="hidden" name="id_ticket" id="edit_id_gambar_hidden">

                            <div class="form-group row">
                                <div class="col-sm-12">
                                    <div class="upload-area p-4 border-primary text-center bg-white" id="dropzone" style="border: 2px dashed #4e73df; cursor: pointer; border-radius: 10px;">
                                        <i class="fas fa-cloud-upload-alt fa-3x text-primary mb-2"></i>
                                        <p class="mb-0 font-weight-bold">Choose Files, Drop Files, or **Paste Print Screen Image** here</p>
                                        <small class="text-muted d-block">** allow multiple files ** Image (max 2MB), Document PDF/Word/Excel/PPT (max 2MB)</small>

                                        <input type="file" name="file_gambar[]" id="input_file_gambar" multiple class="d-none" accept="image/*,.pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx">
                                    </div>

                                    <div class="preview-container mt-2" id="previewContainer"></div>

                                    <button type="submit" class="btn btn-success btn-block mt-3 shadow-sm">
                                        <i class="fas fa-upload mr-1"></i> UPLOAD
                                    </button>
                                </div>
                            </div>
                        </form>

                        <div id="list-gambar-tiket" class="mt-3 row">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                </div>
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
                            <label class="font-weight-bold"><i class="fas fa-paperclip"></i> User Request:</label>
                            <div id="show_lampiran" class="row p-2 border mx-0" style="border-radius: 5px; background-color: #f1f3f5; min-height: 50px;">
                            </div>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-md-12">
                            <label class="font-weight-bold text-primary"><i class="fas fa-images"></i> Attachments:</label>
                            <div id="show_multi_attachment" class="row p-2 border bg-light mx-0" style="border-radius: 5px; min-height: 50px;">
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
        let container = new DataTransfer();

        function renderAttachmentCard(fileName, filePath) {
            let ext = fileName.split('.').pop().toLowerCase();
            let isImage = ['jpg', 'jpeg', 'png', 'gif', 'webp'].includes(ext);

            let icon = 'fa-file-alt text-secondary';
            if (ext === 'pdf') icon = 'fa-file-pdf text-danger';
            else if (['doc', 'docx'].includes(ext)) icon = 'fa-file-word text-primary';
            else if (['xls', 'xlsx'].includes(ext)) icon = 'fa-file-excel text-success';
            else if (['ppt', 'pptx'].includes(ext)) icon = 'fa-file-powerpoint text-warning';

            // Konten tengah: Gambar atau Icon
            let content = isImage ?
                `<img src="${filePath}" class="img-custom-full">` :
                `<div class="text-center">
                <i class="fas ${icon} fa-3x"></i>
                <div class="small font-weight-bold mt-2 text-uppercase text-muted" style="font-size: 10px;">${ext}</div>
                    </div>`;

            return `
                <div class="col-md-3 col-sm-4 col-6 mb-3">
                    <div class="card shadow-sm h-100" style="border: 1px solid #dee2e6;">
                        <div class="img-thumbnail-wrapper">
                            <a href="${filePath}" target="_blank" class="w-100 h-100 d-flex align-items-center justify-content-center">
                                ${content}
                            </a>
                        </div>
                        <div class="card-footer text-center p-1 bg-white border-top-0">
                            <div class="small text-truncate px-1" title="${fileName}" style="font-size: 10px; color: #666;">
                                ${fileName}
                            </div>
                        </div>
                    </div>
                </div>`;
        }

        $(document).ready(function() {
            let currentPage = 1;

            loadTicketData(1);


            $('#btnFilter').click(function() {
                loadTicketData(1);
            });

            $('#btnReset').click(function() {
                $('#filterKategori, #filterStatus, #filterTglStart, #filterTglEnd, #filterSearch').val('');
                loadTicketData(1);
            });

            $('#limit').change(function() {
                loadTicketData(1);
            });

            $(document).on('click', '.page-link-nav', function(e) {
                e.preventDefault();
                let page = $(this).data('page');
                if (page) loadTicketData(page);
            });

            // Live Search
            let timeout = null;
            $('#filterSearch').on('keyup input', function() {
                clearTimeout(timeout);
                timeout = setTimeout(function() {
                    loadTicketData(1);
                }, 500);
            });

            // --- FUNGSI UTAMA: LOAD DATA TICKET ---
            function loadTicketData(page) {
                currentPage = page;
                let limit = parseInt($('#limit').val()) || 10;
                let search = $('#filterSearch').val();

                $.ajax({
                    url: "get_tickets.php",
                    type: "GET",
                    data: {
                        page: page,
                        limit: limit,
                        search: search,
                        kategori: $('#filterKategori').val(),
                        status: $('#filterStatus').val(),
                        tgl_start: $('#filterTglStart').val(),
                        tgl_end: $('#filterTglEnd').val()
                    },
                    dataType: "JSON",
                    beforeSend: function() {
                        $('#load-data-ticket').html('<tr><td colspan="11" class="text-center"><i class="fas fa-spinner fa-spin"></i> Memuat data...</td></tr>');
                        $('#pagination-list').empty();
                    },
                    success: function(response) {
                        let html = '';
                        if (response.data && response.data.length > 0) {
                            let startNumber = (page - 1) * limit;

                            $.each(response.data, function(key, val) {
                                //Badge Prioritas
                                let p_class = "badge-secondary";
                                if (val.prioritas === 'High') p_class = "badge-danger";
                                else if (val.prioritas === 'Medium') p_class = "badge-warning";
                                else if (val.prioritas === 'Low') p_class = "badge-info";

                                //Badge Status
                                let s_class = "badge-secondary";
                                if (val.status === 'On Progress') s_class = "badge-warning";
                                else if (val.status === 'Resolved') s_class = "badge-success";
                                else if (val.status === 'Pending') s_class = "badge-dark";
                                else if (val.status === 'Rejected') s_class = "badge-danger";

                                html += `<tr>
                            <td class="text-center">${startNumber + (key + 1)}</td> 
                            <td>
                                <a href="user_tracking.php?no_ticket=${val.no_ticket}" target="_blank" rel="noopener noreferrer" class="font-weight-bold text-primary">
                                    ${val.no_ticket}
                                </a>
                                <div class="mt-1" style="line-height: 1.2;">
                                    <div class="d-flex align-items-center mt-1">
                                        <span class="font-weight-bold text-info" style="font-size: 0.85rem;">
                                            <i class="fas fa-user-circle mr-1"></i> ${val.NAMA}
                                        </span>
                                    </div>
                                </div>
                            </td>
                            <td>${val.judul}</td>
                            <td><div style="max-height:60px; overflow-y:auto; font-size:0.85rem;">${val.deskripsi}</div></td>
                            <td>${val.kategori}</td>
                            <td class="text-center"><span class="badge ${p_class}">${val.prioritas}</span></td>
                            <td>${val.unit}</td>
                            <td class="text-center">${val.created_at}</td>
                            <td class="text-center"><span class="badge ${s_class}">${val.status}</span></td>
                            <td class="text-center">
                                <div class="btn-group">
                                    <button class="btn btn-primary btn-sm btn-show" data-id="${val.id_ticket}" title="Detail"><i class="fas fa-eye"></i></button>
                                    <button class="btn btn-info btn-sm btn-edit" data-id="${val.id_ticket}" title="Edit"><i class="fas fa-pencil-alt"></i></button>
                                    <button class="btn btn-danger btn-sm btn-delete" data-id="${val.id_ticket}" data-no="${val.no_ticket}" title="DELETE"><i class="fas fa-trash"></i></button>
                                </div>
                            </td>
                        </tr>`;
                            });

                            renderPagination(response.total_pages, page);
                            let startRecord = startNumber + 1;
                            let endRecord = Math.min(startNumber + limit, response.total_data);
                            $('#table-info').html(`Showing ${startRecord} to ${endRecord} of ${response.total_data} entries`);
                        } else {
                            html = '<tr><td colspan="11" class="text-center">EMPTY.</td></tr>';
                            $('#table-info').empty();
                        }
                        $('#load-data-ticket').html(html);
                    },
                    error: function() {
                        $('#load-data-ticket').html('<tr><td colspan="11" class="text-center text-danger">Gagal memuat data dari server.</td></tr>');
                    }
                });
            }

            // --- LOAD GAMBAR ATTACHMENT ---
            function loadGambarTicket(id_ticket) {
                $.ajax({
                    url: "act_adm_attachment.php",
                    type: "GET",
                    data: {
                        action: 'get',
                        id_ticket: id_ticket
                    },
                    dataType: "JSON",
                    success: function(response) {
                        let html = '';
                        if (response && response.length > 0) {
                            $.each(response, function(i, val) {
                                let file = val.file_name;
                                let ext = file.split('.').pop().toLowerCase();
                                let path = "../itcom/uploads/admin/" + file;
                                let isImage = ['jpg', 'jpeg', 'png', 'gif', 'webp'].includes(ext);

                                let icon = 'fa-file-alt text-secondary';
                                if (ext === 'pdf') icon = 'fa-file-pdf text-danger';
                                else if (['doc', 'docx'].includes(ext)) icon = 'fa-file-word text-primary';
                                else if (['xls', 'xlsx'].includes(ext)) icon = 'fa-file-excel text-success';
                                else if (['ppt', 'pptx'].includes(ext)) icon = 'fa-file-powerpoint text-warning';

                                html += `
                                    <div class="col-md-3 mb-2 text-center">
                                        <div class="border p-1 rounded bg-light d-flex flex-column" style="height: 170px;">
                                            <div style="height:100px; width:100%; display:flex; align-items:center; justify-content:center; background:#f8f9fa;">
                                                <a href="${path}" target="_blank" class="w-100 h-100 d-flex align-items-center justify-content-center" style="cursor:pointer;">
                                                    ${
                                                        isImage 
                                                        ? `<img src="${path}" 
                                                                class="img-fluid" 
                                                                style="max-height:100%; max-width:100%; object-fit:contain;">` 
                                                        : `<div class="text-center">
                                                            <i class="fas ${icon} fa-3x"></i>
                                                            <div class="small font-weight-bold text-uppercase mt-1">${ext}</div>
                                                        </div>`
                                                    }
                                                </a>
                                            </div>
                                            <div class="small text-truncate px-1 mt-1" title="${file}">
                                                ${file}
                                            </div>
                                            <button type="button" class="btn btn-danger btn-xs btn-block mt-auto btn-hapus-gambar" data-id="${val.id_attachment}">
                                                <i class="fa fa-trash"></i> DELETE
                                            </button>
                                        </div>
                                    </div>
                                    `;
                            });
                        } else {
                            html = '<div class="col-12 text-center text-muted small">EMPTY.</div>';
                        }
                        $('#list-gambar-tiket').html(html);
                    }
                });
            }

            // --- FORM UPLOAD GAMBAR ---
            $('#formUploadFile').on('submit', async function(e) {
                e.preventDefault();
                let fileInput = $('#input_file_gambar')[0];
                let files = fileInput.files;

                if (files.length === 0) {
                    alert("Silahkan pilih file terlebih dahulu!");
                    return false;
                }

                let btnSubmit = $(this).find('button[type="submit"]');
                let id_ticket = $('#edit_id_gambar_hidden').val();
                let formData = new FormData();
                formData.append('action', 'add');
                formData.append('id_ticket', id_ticket);

                btnSubmit.prop('disabled', true).text('Processing & Uploading...');

                let allowedExtensions = /(\.jpg|\.jpeg|\.png|\.pdf|\.doc|\.docx|\.xls|\.xlsx|\.ppt|\.pptx)$/i;

                for (let i = 0; i < files.length; i++) {
                    let file = files[i];
                    let fileName = file.name;
                    let ext = fileName.split('.').pop().toLowerCase();

                    // 1. Validasi Ekstensi
                    if (!allowedExtensions.exec(fileName)) {
                        alert(`File '${fileName}' tidak diizinkan!`);
                        btnSubmit.prop('disabled', false).html('<i class="fas fa-upload mr-1"></i> UPLOAD');
                        return false;
                    }

                    let isImage = ['jpg', 'jpeg', 'png'].includes(ext);

                    // 2. Validasi Ukuran (Img 2MB, Doc 5MB)
                    if (isImage) {
                        if (file.size > 2 * 1024 * 1024) {
                            try {
                                // Kompres jika gambar > 2MB
                                const compressedFile = await compressImage(file);
                                formData.append('file_gambar[]', compressedFile, fileName);
                            } catch (error) {
                                formData.append('file_gambar[]', file);
                            }
                        } else {
                            formData.append('file_gambar[]', file);
                        }
                    } else {
                        // Cek Dokumen Max 2MB
                        if (file.size > 2 * 1024 * 1024) {
                            alert(`File '${fileName}' terlalu besar! Maksimal dokumen 5MB.`);
                            btnSubmit.prop('disabled', false).html('<i class="fas fa-upload mr-1"></i> UPLOAD');
                            return false;
                        }
                        formData.append('file_gambar[]', file);
                    }
                }

                $.ajax({
                    url: "act_adm_attachment.php",
                    type: "POST",
                    data: formData,
                    contentType: false,
                    processData: false,
                    dataType: "JSON",
                    success: function(response) {
                        btnSubmit.prop('disabled', false).html('<i class="fas fa-upload mr-1"></i> UPLOAD');
                        if (response.status === 'success') {
                            alert(response.message);
                            $('#input_file_gambar').val('');
                            loadGambarTicket(id_ticket);
                        } else {
                            let detailErr = "";
                            if (response.details) {
                                detailErr = "\nDetail: " + (Array.isArray(response.details) ? response.details.join(', ') : response.details);
                            }
                            alert("Gagal: " + response.message + detailErr);

                            btnSubmit.prop('disabled', false).html('<i class="fas fa-upload mr-1"></i> UPLOAD');
                        }
                    },
                    error: function() {
                        btnSubmit.prop('disabled', false).html('<i class="fas fa-upload mr-1"></i> UPLOAD');
                        alert("gagal");
                    }
                });
            });

            function compressImage(file) {
                return new Promise((resolve, reject) => {
                    const reader = new FileReader();
                    reader.readAsDataURL(file);
                    reader.onload = (event) => {
                        const img = new Image();
                        img.src = event.target.result;
                        img.onload = () => {
                            const canvas = document.createElement('canvas');
                            let width = img.width;
                            let height = img.height;

                            const max_size = 1280;
                            if (width > height) {
                                if (width > max_size) {
                                    height *= max_size / width;
                                    width = max_size;
                                }
                            } else {
                                if (height > max_size) {
                                    width *= max_size / height;
                                    height = max_size;
                                }
                            }

                            canvas.width = width;
                            canvas.height = height;
                            const ctx = canvas.getContext('2d');
                            ctx.drawImage(img, 0, 0, width, height);

                            // (70%)
                            canvas.toBlob((blob) => {
                                resolve(blob);
                            }, 'image/jpeg', 0.7);
                        };
                        img.onerror = (err) => reject(err);
                    };
                    reader.onerror = (err) => reject(err);
                });
            }

            // --- ACTION HAPUS GAMBAR ---
            $(document).on('click', '.btn-hapus-gambar', function() {
                if (confirm('Hapus foto ini?')) {
                    let id_gambar = $(this).data('id');
                    let id_ticket = $('#edit_id_gambar_hidden').val();
                    $.post("act_adm_attachment.php", {
                        action: 'delete',
                        id: id_gambar
                    }, function(res) {
                        loadGambarTicket(id_ticket);
                    }, "JSON");
                }
            });

            // --- MODAL EDIT & SHOW ---
            $(document).on('click', '.btn-edit', function() {
                let id = $(this).data('id');
                $('#formEditTicket')[0].reset();
                $('#formUploadFile')[0].reset();

                $.ajax({
                    url: "get_ticket_byId.php",
                    type: "GET",
                    data: {
                        id: id
                    },
                    dataType: "JSON",
                    success: function(data) {
                        $('#edit_id, #edit_id_gambar_hidden').val(data.id_ticket);
                        $('#edit_no_ticket').val(data.no_ticket);
                        $('#edit_judul').val(data.judul);
                        $('#edit_deskripsi').val(data.deskripsi);
                        $('#edit_kategori').val(data.kategori);
                        $('#edit_prioritas').val(data.prioritas);
                        $('#edit_status').val(data.status);
                        $('#edit_unit').val(data.unit);
                        $('#edit_created_by_name').val(data.nama_pegawai);
                        $('#edit_created_at').val(data.created_at);
                        $('#edit_verifikator').val(data.verifikator);
                        $('#edit_pic').val(data.pic);
                        $('#edit_solusi').val(data.solusi);
                        $('#edit_finish').val(data.finish);
                        $('#edit_aktif').val(data.aktif);

                        loadGambarTicket(data.id_ticket);
                        $('#modalEdit').modal('show');
                    }
                });
            });

            $('#formEditTicket').on('submit', function(e) {
                e.preventDefault();
                let formData = $(this).serialize() + "&action=update";

                $.ajax({
                    url: "act_adm_ticket.php",
                    type: "POST",
                    data: formData,
                    dataType: "JSON",
                    success: function(response) {
                        if (response.status === 'success') {
                            $('#modalEdit').modal('hide');
                            loadTicketData(currentPage);
                            alert("Data berhasil diupdate");
                        } else {
                            alert("Gagal: " + response.message);
                        }
                    }
                });
            });
            //show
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

                        let sClass = data.status == 'Selesai' || data.status == 'Resolved' ? 'badge-success' : (data.status == 'On Progress' ? 'badge-warning' : 'badge-secondary');
                        $('#show_status').text(data.status).attr('class', 'badge ' + sClass);

                        let pClass = data.prioritas == 'High' ? 'badge-danger' : 'badge-info';
                        $('#show_prioritas').text(data.prioritas).attr('class', 'badge ' + pClass);

                        $('#show_aktif').html(
                            (data.aktif === null || data.aktif === undefined || data.aktif === '') ?
                            '-' :
                            (String(data.aktif) === '1' ?
                                '<span class="text-success">Aktif</span>' :
                                '<span class="text-danger">Non-Aktif</span>'
                            )
                        );
                        //show lampiran
                        if (data.lampiran) {
                            let files = data.lampiran.split(',');
                            let html = '';

                            files.forEach(file => {
                                file = file.trim();
                                if (!file) return;

                                let pathFile = "../itcom/uploads/ticket/" + file;
                                html += renderAttachmentCard(file, pathFile);
                            });

                            html += '</div>';
                            $('#show_lampiran').html(html);
                        } else {
                            $('#show_lampiran').html('<div class="text-muted small">EMPTY.</div>');
                        }

                        //show attachments
                        loadGambarShow(id);
                        $('#modalShow').modal('show');
                    }
                });
            });
            //show attachments
            function loadGambarShow(id_ticket) {
                $.ajax({
                    url: "act_adm_attachment.php",
                    type: "GET",
                    data: {
                        action: 'get',
                        id_ticket: id_ticket
                    },
                    dataType: "JSON",
                    success: function(response) {
                        let html = '';

                        if (response && response.length > 0) {
                            response.forEach(val => {
                                let path = "../itcom/uploads/admin/" + val.file_name;
                                html += renderAttachmentCard(val.file_name, path);
                            });
                        } else {
                            html += '<div class="col-12 text-center text-muted small">EMPTY.</div>';
                        }

                        $('#show_multi_attachment').html(html);
                    }
                });
            }


            $(document).on('click', '.btn-delete', function() {
                let id = $(this).data('id');
                if (confirm("Apakah Anda yakin ingin menghapus data ini?Ticket, History, dan semua File akan dihapus")) {
                    $.ajax({
                        url: "act_adm_ticket.php?id_ticket=" + id,
                        type: "DELETE",
                        dataType: "JSON",
                        success: function(response) {
                            if (response.status === 'success') {
                                loadTicketData(currentPage);
                                alert(response.message);
                            } else {
                                alert("Gagal: " + response.message);
                            }
                        }
                    });
                }
            });

            // --- PAGINATION ---
            function renderPagination(totalPages, currentPage) {
                if (totalPages <= 1) {
                    $('#pagination-list').empty();
                    return;
                }

                let html = `<li class="page-item ${currentPage === 1 ? 'disabled' : ''}">
                             <a class="page-link page-link-nav" href="#" data-page="${currentPage - 1}">Previous</a>
                            </li>`;

                let adjacents = 2;
                if (totalPages < 7 + (adjacents * 2)) {
                    for (let i = 1; i <= totalPages; i++) {
                        html += `<li class="page-item ${i === currentPage ? 'active' : ''}"><a class="page-link page-link-nav" href="#" data-page="${i}">${i}</a></li>`;
                    }
                } else {
                    if (currentPage < 1 + (adjacents * 2)) {
                        for (let i = 1; i < 4 + (adjacents * 2); i++) {
                            html += `<li class="page-item ${i === currentPage ? 'active' : ''}"><a class="page-link page-link-nav" href="#" data-page="${i}">${i}</a></li>`;
                        }
                        html += `<li class="page-item disabled"><span class="page-link">...</span></li>
                         <li class="page-item"><a class="page-link page-link-nav" href="#" data-page="${totalPages}">${totalPages}</a></li>`;
                    } else if (totalPages - (adjacents * 2) > currentPage && currentPage > (adjacents * 2)) {
                        html += `<li class="page-item"><a class="page-link page-link-nav" href="#" data-page="1">1</a></li>
                         <li class="page-item disabled"><span class="page-link">...</span></li>`;
                        for (let i = currentPage - adjacents; i <= currentPage + adjacents; i++) {
                            html += `<li class="page-item ${i === currentPage ? 'active' : ''}"><a class="page-link page-link-nav" href="#" data-page="${i}">${i}</a></li>`;
                        }
                        html += `<li class="page-item disabled"><span class="page-link">...</span></li>
                         <li class="page-item"><a class="page-link page-link-nav" href="#" data-page="${totalPages}">${totalPages}</a></li>`;
                    } else {
                        html += `<li class="page-item"><a class="page-link page-link-nav" href="#" data-page="1">1</a></li>
                         <li class="page-item disabled"><span class="page-link">...</span></li>`;
                        for (let i = totalPages - (2 + (adjacents * 2)); i <= totalPages; i++) {
                            html += `<li class="page-item ${i === currentPage ? 'active' : ''}"><a class="page-link page-link-nav" href="#" data-page="${i}">${i}</a></li>`;
                        }
                    }
                }

                html += `<li class="page-item ${currentPage === totalPages ? 'disabled' : ''}">
                            <a class="page-link page-link-nav" href="#" data-page="${currentPage + 1}">Next</a>
                        </li>`;

                $('#pagination-list').html(html);
            }

            const fileInput = document.getElementById('input_file_gambar');
            const previewContainer = document.getElementById('previewContainer');
            const dropzone = document.getElementById('dropzone');

            dropzone.addEventListener('click', () => fileInput.click());

            dropzone.addEventListener('dragover', (e) => {
                e.preventDefault();
                dropzone.classList.add('bg-light', 'border-primary');
            });

            dropzone.addEventListener('dragleave', () => {
                dropzone.classList.remove('bg-light', 'border-primary');
            });

            dropzone.addEventListener('drop', (e) => {
                e.preventDefault();
                dropzone.classList.remove('bg-light', 'border-primary');
                handleFiles(e.dataTransfer.files);
            });

            fileInput.addEventListener('change', function() {
                handleFiles(this.files);
            });

            //paste print screen or clipboard
            document.addEventListener('paste', function(e) {
                const items = (e.clipboardData || e.originalEvent.clipboardData).items;
                let pasteFiles = [];

                for (let i = 0; i < items.length; i++) {
                    if (items[i].kind === 'file' && items[i].type.indexOf('image/') !== -1) {
                        const blob = items[i].getAsFile();

                        const fileName = `clipboard_${new Date().getTime()}.png`;
                        const file = new File([blob], fileName, {
                            type: items[i].type
                        });

                        pasteFiles.push(file);
                    }
                }

                if (pasteFiles.length > 0) {
                    handleFiles(pasteFiles);
                }
            });

            function handleFiles(newFiles) {
                const allowedExtensions = ['jpg', 'jpeg', 'png', 'pdf', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx'];
                const imgExtensions = ['jpg', 'jpeg', 'png'];

                Array.from(newFiles).forEach(file => {
                    const ext = file.name.split('.').pop().toLowerCase();

                    if (!allowedExtensions.includes(ext)) {
                        alert(`File "${file.name}" tidak diizinkan!`);
                        return;
                    }
                    if (!imgExtensions.includes(ext)) {
                        if (file.size > 2 * 1024 * 1024) {
                            alert(`Gagal! File dokumen "${file.name}" terlalu besar.`);
                            return;
                        }
                    } else {
                        if (file.size > 5 * 1024 * 1024) {
                            alert(`Gagal! File gambar "${file.name}" terlalu besar.`);
                            return;
                        }
                    }
                    const isDuplicate = Array.from(container.files).some(f => f.name === file.name && f.size === file.size);
                    if (!isDuplicate) {
                        container.items.add(file);
                    }
                });
                updateInputAndPreview();
            }

            window.updateInputAndPreview = function() {
                fileInput.files = container.files;
                previewContainer.innerHTML = '';

                Array.from(container.files).forEach((file, index) => {
                    const ext = file.name.split('.').pop().toLowerCase();
                    let icon = 'fa-file-alt text-secondary';
                    if (['jpg', 'jpeg', 'png'].includes(ext)) icon = 'fa-file-image text-success';
                    else if (ext === 'pdf') icon = 'fa-file-pdf text-danger';
                    else if (['doc', 'docx'].includes(ext)) icon = 'fa-file-word text-primary';
                    else if (['xls', 'xlsx'].includes(ext)) icon = 'fa-file-excel text-success';

                    const html = `
                                <div class="alert alert-white border d-flex justify-content-between align-items-center mb-2 p-2 shadow-sm animate__animated animate__fadeInUp" style="background: #fff; border-radius: 8px;">
                                    <div class="text-truncate mr-2" style="max-width: 85%;">
                                        <i class="fas ${icon} mr-2"></i> 
                                        <span class="small font-weight-bold text-dark">${file.name}</span> 
                                        <small class="text-muted d-block" style="margin-left: 25px;">(${(file.size / 1024).toFixed(1)} KB)</small>
                                    </div>
                                    <button type="button" class="btn btn-sm btn-outline-danger border-0" onclick="removeFile(${index})">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </div>`;
                    previewContainer.insertAdjacentHTML('beforeend', html);
                });
            }

            window.removeFile = function(index) {
                const newContainer = new DataTransfer();
                Array.from(container.files).forEach((file, i) => {
                    if (i !== index) newContainer.items.add(file);
                });
                container = newContainer;
                updateInputAndPreview();
            }
        });
    </script>
</body>

</html>