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
                                        <div class="table-responsive">
                                            <table class="table table-bordered" width="100%" cellspacing="0">
                                                <thead class="bg-primary text-white">
                                                    <tr>
                                                        <th>Tgl</th>
                                                        <th>User</th>
                                                        <th>Deskripsi</th>
                                                        <th>From</th>
                                                        <th>To</th>
                                                    </tr>
                                                </thead>
                                                <tbody id="table-body-history">
                                                </tbody>
                                            </table>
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
                    url: 'get_history.php',
                    type: 'GET',
                    data: {
                        no_ticket: noTicket
                    },
                    dataType: 'json',
                    success: function(response) {
                        var html = '';
                        if (response.status === 'success' && response.data.length > 0) {
                            $.each(response.data, function(key, val) {
                                html += '<tr>' +
                                    '<td>' + val.datetime + '</td>' +
                                    '<td>' + val.nama + '</td>' +
                                    '<td>' + val.deskripsi + '</td>' +
                                    '<td><span class="badge badge-secondary">' + (val.status_from || '-') + '</span></td>' +
                                    '<td><span class="badge badge-success">' + val.status_to + '</span></td>' +
                                    '</tr>';
                            });

                            $('#display-no-ticket').text(noTicket);
                            $('#table-body-history').html(html);
                            $('#result-history').fadeIn();
                        } else {
                            alert("Nomor Ticket tidak ditemukan/Tidak ada history!");
                            $('#result-history').hide();
                        }
                    },
                    error: function() {
                        alert("Gagal");
                    }
                });
            });
        });
    </script>
</body>

</html>