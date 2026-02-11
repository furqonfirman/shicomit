<?php
session_start();
if (! isset($_SESSION['username'])) { // Jika tidak ada session username berarti dia belum login
    header("location: ../index.php"); // Kita Redirect ke halaman index.php karena belum login
}
$title  = "Report History";
include '../nyambung.php';
?>
<!DOCTYPE html>
<html lang="en">
<?php include '../pretel/head.php'; ?>
<style>
    .timeline-wrapper {
        display: flex;
        justify-content: center;
        padding: 20px 0;
    }

    .timeline-container {
        position: relative;
        width: 100%;
        max-width: 600px;
        margin: 0 auto;
    }

    .timeline {
        position: relative;
        list-style: none;
        padding-left: 50px;
        margin: 0;
    }

    .timeline:before {
        content: '';
        position: absolute;
        top: 0;
        bottom: 0;
        left: 20px;
        width: 4px;
        background: #e3e6f0;
        border-radius: 2px;
    }

    .timeline-item {
        position: relative;
        margin-bottom: 40px;
    }

    .timeline-item:before {
        content: '';
        position: absolute;
        left: -40px;
        top: 0;
        width: 22px;
        height: 22px;
        border-radius: 50%;
        background: #fff;
        border: 4px solid #4e73df;
        z-index: 1;
    }

    .timeline-item.latest:before {
        background: #4e73df;
        box-shadow: 0 0 0 5px rgba(78, 115, 223, 0.2);
    }

    .timeline-date {
        font-size: 0.85rem;
        font-weight: bold;
        color: #858796;
        margin-bottom: 8px;
        display: block;
    }

    .timeline-title {
        font-weight: 800;
        color: #4e73df;
        font-size: 1.1rem;
        margin-bottom: 8px;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .timeline-body {
        background: #ffffff;
        padding: 15px;
        border-radius: 12px;
        box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.1);
        border-left: 5px solid #4e73df;
        color: #5a5c69;
    }

    .timeline-footer {
        font-size: 0.8rem;
        color: #b7b9cc;
        margin-top: 8px;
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
                    <div class="row"> <!-- ISINE -->

                        <div class="container-fluid">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item">
                                    <a href="<?php echo $site; ?>/index.php">Dashboard</a>
                                </li>
                                <li class="breadcrumb-item active">Report</li>
                            </ol>

                            <div class="card mb-4">
                                <div class="card-header border-bottom-0">
                                    <h6 class="m-0 font-weight-bold text-primary">
                                        <i class="fas fa-search mr-2"></i> History
                                    </h6>
                                </div>

                                <div class="card-body">
                                    <div class="row align-items-end">
                                        <div class="col-md-4">
                                            <div class="form-group mb-0">
                                                <input type="text" class="form-control" id="history-tickets" placeholder="Input no-ticket">
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <button id="btnShowH" class="btn btn-primary btn-block">
                                                <i class="fas fa-search mr-1"></i> Show
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div id="result-history" style="display:none;" class="card mb-2">
                                <div class="card shadow mb-4">
                                    <div class="card-header py-3">
                                        <h6 class="m-0 font-weight-bold text-primary">History: <span id="display-no-ticket" class="text-danger"></span></h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="timeline-container">
                                            <div id="list-history-timeline" class="timeline">
                                            </div>
                                        </div>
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
    <!-- Scroll to Top Button dan Logout Modal-->
    <?php include '../pretel/ndisor.php'; ?>
    <script>
        $(document).ready(function() {
            $('#btnShowH').click(function() {
                var noTicket = $('#history-tickets').val().trim();

                if (noTicket == "") {
                    alert("No Ticket masih kosong!");
                    $('#history-tickets').focus();
                    return false;
                }

                $.ajax({
                    url: 'get_tracking.php',
                    type: 'GET',
                    data: {
                        no_ticket: noTicket
                    },
                    dataType: 'json',
                    success: function(response) {
                        var html = '';
                        if (response.status === 'success' && response.data.length > 0) {
                            var verifikatorSudahMuncul = false;
                            var picSudahMuncul = false;
                            var pathBase = "uploads/";

                            $.each(response.data, function(key, val) {
                                var isLatest = (key === response.data.length - 1) ? 'latest' : '';
                                var statusLower = val.status_to.toLowerCase();
                                var htmlKontenUtama = "";

                                if (key === 0 || (val.deskripsi_permintaan && val.deskripsi_permintaan !== "")) {
                                    var pathTicket = pathBase + "ticket/";
                                    var imgPermintaan = "";

                                    if (val.foto_permintaan) {
                                        imgPermintaan = `
                                <div class="mt-2">
                                    <a href="${pathTicket}${val.foto_permintaan}" target="_blank">
                                        <img src="${pathTicket}${val.foto_permintaan}" class="img-thumbnail" 
                                             style="height:80px; width:80px; object-fit:cover; border-color:#ffc107;">
                                    </a>
                                </div>`;
                                    }

                                    htmlKontenUtama = `
                            <div class="p-2 border-left border-warning bg-light mb-2">
                                <small class="text-warning font-weight-bold"><i class="fas fa-bullhorn"></i> Request Description:</small><br>
                                <span class="text-dark">${val.deskripsi_permintaan || '-'}</span>
                                ${imgPermintaan}
                            </div>`;
                                } else {
                                    var pathAdmin = pathBase + "admin/";
                                    var imgPerbaikan = "";

                                    if (val.foto_perbaikan) {
                                        var files = val.foto_perbaikan.split(',');
                                        imgPerbaikan = '<div class="mt-2 d-flex flex-wrap">';
                                        $.each(files, function(i, file) {
                                            imgPerbaikan += `
                                    <a href="${pathAdmin}${file.trim()}" target="_blank" class="mr-1 mb-1">
                                        <img src="${pathAdmin}${file.trim()}" class="img-thumbnail" 
                                             style="height:80px; width:80px; object-fit:cover; border-color:#007bff;">
                                    </a>`;
                                        });
                                        imgPerbaikan += '</div>';
                                    }

                                    htmlKontenUtama = `
                            <div class="p-2 border-left border-primary bg-white mb-2 shadow-sm">
                                <small class="text-primary font-weight-bold"><i class="fas fa-tools"></i> Revision Update:</small><br>
                                <span class="text-dark">${val.deskripsi_history || '-'}</span>
                                ${imgPerbaikan}
                            </div>`;
                                }

                                var labelUser = "";
                                var iconUser = "fa-user-circle";
                                var badgeClass = "badge-primary";

                                if (key === 0 || statusLower === 'pending') {
                                    labelUser = "Created: " + val.nama;
                                    iconUser = "fa-user-plus text-success";
                                    badgeClass = "badge-warning text-dark";
                                } else if (statusLower === 'resolved' || statusLower === 'rejected') {
                                    labelUser = "Processed: " + val.nama;
                                    iconUser = "fa-check-double text-success";
                                    badgeClass = (statusLower === 'resolved') ? "badge-success" : "badge-danger";
                                } else {
                                    labelUser = "Updated: " + val.nama;
                                    iconUser = "fa-history text-info";
                                }

                                var infoTambahan = "";
                                var contentVerif = "";
                                if (val.nama_verifikator && !verifikatorSudahMuncul && statusLower === 'on progress') {
                                    contentVerif = `
                            <div class="col-6 border-right">
                                <small class="text-muted d-block font-weight-bold">Verified:</small>
                                <span class="small text-dark"><i class="fas fa-user-check text-info"></i> ${val.nama_verifikator}</span>
                            </div>`;
                                    verifikatorSudahMuncul = true;
                                }

                                var contentPIC = "";
                                if (val.nama_pic && !picSudahMuncul && (statusLower === 'on progress' || statusLower === 'resolved')) {
                                    contentPIC = `
                            <div class="col-6 pl-2">
                                <small class="text-muted d-block font-weight-bold">PIC:</small>
                                <span class="small text-dark"><i class="fas fa-user-cog text-primary"></i> ${val.nama_pic}</span>
                            </div>`;
                                    picSudahMuncul = true;
                                }

                                if (contentVerif !== "" || contentPIC !== "") {
                                    infoTambahan = `
                            <div class="row no-gutters mt-2 p-2 border rounded bg-light">
                                ${contentVerif || '<div class="col-6 border-right"></div>'}
                                ${contentPIC || '<div class="col-6"></div>'}
                            </div>`;
                                }

                                html += `
                        <div class="timeline-item ${isLatest}">
                            <div class="timeline-date"><i class="far fa-clock mr-1"></i> ${val.datetime}</div>
                            <div class="timeline-title text-uppercase font-weight-bold">${val.status_to}</div>
                            <div class="timeline-body shadow-sm">
                                ${htmlKontenUtama}
                                <div class="mt-2 d-flex align-items-center">
                                    <span class="badge badge-light border text-muted small">from: ${val.status_from || '-'}</span>
                                    <i class="fas fa-long-arrow-alt-right mx-2 text-primary small"></i>
                                    <span class="badge ${badgeClass} small">to :${val.status_to}</span>
                                </div>
                                ${infoTambahan}
                            </div>
                            <div class="timeline-footer mt-1">
                                <small class="text-muted"><i class="fas ${iconUser} mr-1"></i> ${labelUser}</small>
                            </div>
                        </div>`;
                            });

                            $('#display-no-ticket').text(noTicket);
                            $('#list-history-timeline').html(html);
                            $('#result-history').fadeIn();

                            $('html, body').animate({
                                scrollTop: $("#result-history").offset().top - 100
                            }, 500);

                        } else {
                            alert("Data tidak ditemukan!");
                            $('#result-history').hide();
                        }
                    },
                    error: function() {
                        alert("Gagal mengambil data riwayat.");
                    }
                });
            });
        });
    </script>
</body>

</html>