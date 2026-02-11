<?php
session_start();
if (! isset($_SESSION['username'])) { // Jika tidak ada session username berarti dia belum login
    header("location: ../index.php"); // Kita Redirect ke halaman index.php karena belum login
}
$title  = "Tracking";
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
        overflow: visible;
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

    .d-none {
        display: none !important;
    }

    .btn-readmore {
        color: #4e73df;
        cursor: pointer;
        text-decoration: none;
    }

    .btn-readmore:hover {
        text-decoration: underline;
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
                            </ol>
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
            // 1. Perbaikan Fungsi Klik: Menggunakan toggleClass agar lebih akurat
            $(document).on('click', '.btn-readmore', function(e) {
                e.preventDefault();
                var parent = $(this).closest('.desc-text');
                var shortSpan = parent.find('.text-short');
                var fullSpan = parent.find('.text-full');

                if (fullSpan.hasClass('d-none')) {
                    // Munculkan teks utuh (Gambar 2)
                    shortSpan.addClass('d-none');
                    fullSpan.removeClass('d-none');
                    $(this).text('Read Less');
                } else {
                    // Kembalikan ke teks pendek
                    shortSpan.removeClass('d-none');
                    fullSpan.addClass('d-none');
                    $(this).text('Read More');
                }
            });

            function fetchTracking(noTicket) {
                if (noTicket == "") return;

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
                            var pathBase = "uploads/";

                            $.each(response.data, function(key, val) {
                                var isLatest = (key === response.data.length - 1) ? 'latest' : '';
                                var statusLower = val.status_to.toLowerCase();

                                var rawText = (key === 0 || (val.deskripsi_permintaan && val.deskripsi_permintaan !== "")) ?
                                    (val.deskripsi_permintaan || '-') :
                                    (val.deskripsi_history || '-');

                                var finalDisplay = "";
                                var readMoreBtn = "";

                                // Jika lebih dari 200 karakter
                                if (rawText.length > 200) {
                                    var shortPart = rawText.substring(0, 200);
                                    finalDisplay = `
                                    <span class="text-short">${shortPart}...</span>
                                    <span class="text-full d-none">${rawText}</span>
                                `;
                                    readMoreBtn = `<a href="javascript:void(0);" class="btn-readmore small font-weight-bold ml-1">Read More</a>`;
                                } else {
                                    finalDisplay = `<span>${rawText}</span>`;
                                }

                                var isRequest = (key === 0 || (val.deskripsi_permintaan && val.deskripsi_permintaan !== ""));
                                var boxColor = isRequest ? 'warning' : 'primary';
                                var icon = isRequest ? 'fa-bullhorn' : 'fa-tools';
                                var label = isRequest ? 'Request Description' : 'Revision Update';
                                var bgBox = isRequest ? 'bg-light' : 'bg-white';

                                // Media/Gambar
                                var mediaHtml = "";
                                var rawFiles = isRequest ? val.foto_permintaan : val.foto_perbaikan;
                                var folder = isRequest ? "ticket" : "admin";
                                var accentColor = isRequest ? "#ffc107" : "#007bff";

                                if (rawFiles) {
                                    var files = rawFiles.split(',');
                                    mediaHtml = '<div class="mt-2 d-flex flex-wrap">';

                                    $.each(files, function(i, f) {
                                        var file = f.trim();
                                        if (file === "") return;

                                        var path = `${pathBase}${folder}/${file}`;
                                        var ext = file.split('.').pop().toLowerCase();

                                        var iconClass = "fa-file-alt text-secondary";
                                        var isImage = ['jpg', 'jpeg', 'png', 'gif'].includes(ext);

                                        if (ext === 'pdf') iconClass = "fa-file-pdf text-danger";
                                        else if (['doc', 'docx'].includes(ext)) iconClass = "fa-file-word text-primary";
                                        else if (['xls', 'xlsx'].includes(ext)) iconClass = "fa-file-excel text-success";
                                        else if (['ppt', 'pptx'].includes(ext)) iconClass = "fa-file-powerpoint text-warning";

                                        mediaHtml += `
                                        <div class="mr-2 mb-2">
                                            <a href="${path}" target="_blank" class="text-decoration-none">
                                                <div class="card shadow-sm border" style="width: 80px; height: 80px; overflow: hidden; border-color: ${accentColor} !important;">
                                                    <div class="card-body p-0 d-flex align-items-center justify-content-center bg-light" style="height: 100%;">
                                                        ${isImage ? 
                                                            `<img src="${path}" style="width:100%; height:100%; object-fit:cover;">` : 
                                                            `<div class="text-center">
                                                                <i class="fas ${iconClass} fa-2x"></i>
                                                                <div style="font-size: 10px;" class="text-uppercase font-weight-bold text-dark mt-1">${ext}</div>
                                                            </div>`
                                                        }
                                                    </div>
                                                </div>
                                            </a>
                                        </div>`;
                                    });

                                    mediaHtml += '</div>';
                                }

                                html += `
                            <div class="timeline-item ${isLatest}">
                                <div class="timeline-date"><i class="far fa-clock mr-1"></i> ${val.datetime}</div>
                                <div class="timeline-title">${val.status_to}</div>
                                <div class="timeline-body shadow-sm">
                                    <div class="p-2 border-left border-${boxColor} ${bgBox} mb-2">
                                        <small class="text-${boxColor} font-weight-bold"><i class="fas ${icon}"></i> ${label}:</small><br>
                                        <div class="text-dark desc-text" style="word-break: break-word; white-space: pre-line;">${finalDisplay} ${readMoreBtn}</div>
                                        ${mediaHtml}
                                    </div>
                                    <div class="mt-2 d-flex align-items-center">
                                        <span class="badge badge-light border text-muted small">from: ${val.status_from || '-'}</span>
                                        <i class="fas fa-long-arrow-alt-right mx-2 text-primary small"></i>
                                        <span class="badge ${statusLower === 'resolved' ? 'badge-success' : 'badge-primary'} small">to :${val.status_to}</span>
                                    </div>
                                </div>
                                <div class="timeline-footer mt-1">
                                    <small class="text-muted"><i class="fas fa-history mr-1"></i> ${ (key === 0 || statusLower === 'pending') ? "Created: " : "Updated: " } ${val.nama}</small>
                                </div>
                            </div>`;
                            });

                            $('#display-no-ticket').text(noTicket);
                            $('#list-history-timeline').html(html);
                            $('#result-history').fadeIn();
                        } else {
                            alert("Data tidak ditemukan!");
                        }
                    },
                    error: function() {
                        alert("Gagal mengambil data.");
                    }
                });
            }

            const urlParams = new URLSearchParams(window.location.search);
            const ticketFromUrl = urlParams.get('no_ticket');
            if (ticketFromUrl) fetchTracking(ticketFromUrl);

            $('#btnShowH').click(function() {
                fetchTracking($('#history-tickets').val().trim());
            });
        });
    </script>
</body>

</html>